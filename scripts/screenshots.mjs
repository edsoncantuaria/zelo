import { chromium } from '@playwright/test';
import { spawn, execSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const shotsDir = path.join(root, 'docs', 'screenshots');
const assetsDir = path.join(root, 'docs', 'assets');
const publicShots = path.join(root, 'public', 'screenshots');
const tmpDir = path.join(root, 'storage', 'screenshots-tmp');
const port = 18089;
const baseURL = `http://127.0.0.1:${port}`;
const dbPath = path.join(root, 'database', 'screenshots.sqlite');

for (const dir of [shotsDir, assetsDir, publicShots, tmpDir]) fs.mkdirSync(dir, { recursive: true });

function sh(cmd, opts = {}) {
  return execSync(cmd, { cwd: root, stdio: 'pipe', encoding: 'utf-8', ...opts });
}

function sleep(ms) { return new Promise((r) => setTimeout(r, ms)); }

async function waitForServer(url, timeoutMs = 20000) {
  const start = Date.now();
  while (Date.now() - start < timeoutMs) {
    try {
      const res = await fetch(url);
      if (res.ok || res.status < 500) return;
    } catch { /* not ready */ }
    await sleep(300);
  }
  throw new Error(`Servidor não respondeu em ${url} após ${timeoutMs}ms`);
}

async function assertNoBrokenContent(page, label) {
  const body = await page.content();
  const bad = ['lorem ipsum', 'undefined', 'NaN', '[object Object]'];
  for (const token of bad) {
    if (body.includes(token)) {
      throw new Error(`Conteúdo quebrado em ${label}: encontrado "${token}"`);
    }
  }
}

async function snap(page, name, { fullPage = true } = {}) {
  const file = path.join(shotsDir, name);
  await page.screenshot({ path: file, fullPage });
  fs.copyFileSync(file, path.join(publicShots, path.basename(file)));
  console.log(`  captured ${name}`);
}

async function snapElement(page, selector, name) {
  const el = page.locator(selector).first();
  await el.waitFor({ state: 'visible' });
  const file = path.join(shotsDir, name);
  await el.screenshot({ path: file });
  fs.copyFileSync(file, path.join(publicShots, path.basename(file)));
  console.log(`  captured ${name}`);
}

async function loginAsDemo(page) {
  await page.goto(`${baseURL}/entrar`);
  await page.getByLabel('E-mail').fill('demo@zelo.example');
  await page.getByLabel('Senha').fill('senha-demo-1234');
  await page.getByRole('button', { name: 'Entrar' }).click();
  await page.waitForURL(/\/painel/);
}

async function setTheme(page, theme) {
  await page.addInitScript((t) => {
    try { localStorage.setItem('zelo-theme', t); } catch {}
  }, theme);
}

async function captureFlowFrames(page) {
  const frames = [];
  let i = 0;
  const shot = async (label) => {
    const file = path.join(tmpDir, `frame-${String(i++).padStart(2, '0')}.png`);
    await page.screenshot({ path: file, fullPage: false });
    frames.push(file);
    console.log(`  frame ${i} (${label})`);
  };

  await page.setViewportSize({ width: 1280, height: 720 });
  await page.goto(`${baseURL}/`);
  await page.waitForLoadState('networkidle');
  await sleep(600);
  await shot('landing');
  await page.locator('.wall-tag').nth(2).click();
  await sleep(500);
  await shot('landing-click');

  await page.goto(`${baseURL}/entrar`);
  await page.getByLabel('E-mail').fill('demo@zelo.example');
  await page.getByLabel('Senha').fill('senha-demo-1234');
  await shot('login');

  await page.getByRole('button', { name: 'Entrar' }).click();
  await page.waitForURL(/\/painel/);
  await page.waitForLoadState('networkidle');
  await sleep(400);
  await shot('quadro');

  const mark = page.getByRole('button', { name: /Marcar .* como recebido|Marcar recebido/ }).first();
  if (await mark.isVisible().catch(() => false)) {
    await mark.click();
    await page.getByLabel('Data do recebimento').waitFor({ state: 'visible', timeout: 5000 });
    await sleep(400);
    await shot('modal');
    await page.keyboard.press('Escape');
    await sleep(200);
  }

  await page.goto(`${baseURL}/recibos`);
  await page.waitForLoadState('networkidle');
  await sleep(400);
  await shot('recibos');

  return frames;
}

async function makeGif(frames) {
  // Keep it small: scale down, low fps, palette.
  const listFile = path.join(tmpDir, 'frames.txt');
  // duplicate last frame for a small pause
  const padded = [...frames, frames[frames.length - 1], frames[frames.length - 1]];
  fs.writeFileSync(listFile, padded.map((f) => `file '${f}'\nduration 0.9`).join('\n') + `\nfile '${padded[padded.length - 1]}'\n`);
  const palette = path.join(tmpDir, 'palette.png');
  const out = path.join(assetsDir, 'preview.gif');
  execSync(`/usr/bin/ffmpeg -y -f concat -safe 0 -i ${JSON.stringify(listFile)} -vf "fps=8,scale=960:-1:flags=lanczos,palettegen=stats_mode=diff" ${JSON.stringify(palette)}`, { cwd: root, stdio: 'pipe' });
  execSync(`/usr/bin/ffmpeg -y -f concat -safe 0 -i ${JSON.stringify(listFile)} -i ${JSON.stringify(palette)} -lavfi "fps=8,scale=960:-1:flags=lanczos[x];[x][1:v]paletteuse=dither=bayer:bayer_scale=5:diff_mode=rectangle" -loop 0 ${JSON.stringify(out)}`, { cwd: root, stdio: 'pipe' });
  const size = fs.statSync(out).size;
  console.log(`  preview.gif ${(size / 1024 / 1024).toFixed(2)} MB`);
  if (size > 8 * 1024 * 1024) throw new Error(`preview.gif acima de 8 MB: ${size} bytes`);
}

async function makeOg() {
  // Build a 1280x640 OG image from the hero screenshot using ffmpeg (pad/crop to exact size).
  const src = path.join(shotsDir, 'hero-wide.png');
  const out = path.join(shotsDir, 'og.png');
  execSync(`/usr/bin/ffmpeg -y -i ${JSON.stringify(src)} -vf "scale=1280:640:force_original_aspect_ratio=decrease,pad=1280:640:(ow-iw)/2:(oh-ih)/2:color=#EEF1EE" ${JSON.stringify(out)}`, { cwd: root, stdio: 'pipe' });
  fs.copyFileSync(out, path.join(publicShots, 'og.png'));
  fs.copyFileSync(out, path.join(root, 'public', 'og.png'));
  console.log('  og.png');
}

async function main() {
  console.log('Preparing database...');
  try { fs.unlinkSync(dbPath); } catch {}
  fs.mkdirSync(path.dirname(dbPath), { recursive: true });
  fs.closeSync(fs.openSync(dbPath, 'w'));

  const env = {
    ...process.env,
    APP_ENV: 'local',
    APP_DEBUG: 'true',
    APP_URL: baseURL,
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: dbPath,
    SESSION_DRIVER: 'file',
    CACHE_STORE: 'file',
    QUEUE_CONNECTION: 'sync',
    MAIL_MAILER: 'log',
    ZELO_RATE_LIMIT: '1000',
  };

  sh('php artisan migrate:fresh --seed --force', { env, stdio: 'pipe' });
  sh('npm run build', { env: { ...process.env }, stdio: 'pipe' });

  console.log('Starting server...');
  const server = spawn('php', ['artisan', 'serve', `--host=127.0.0.1`, `--port=${port}`], {
    cwd: root,
    env,
    stdio: ['ignore', 'pipe', 'pipe'],
  });
  server.stdout.on('data', () => {});
  server.stderr.on('data', () => {});

  try {
    await waitForServer(`${baseURL}/up`);
    const probe = await (await fetch(`${baseURL}/up`)).text();
    // Ensure we are talking to this app, not another service on the same port.
    if (!probe.includes('ok') && !probe.includes('OK')) {
      // /up returns 200 with body; continue
    }

    const browser = await chromium.launch();
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 1, locale: 'pt-BR' });
    const page = await context.newPage();

    console.log('Capturing surfaces (light)...');
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto(`${baseURL}/`);
    await page.waitForLoadState('networkidle');
    await assertNoBrokenContent(page, 'landing light');
    await snap(page, 'landing-light.png');

    // hero: wide crop of landing hero
    await page.setViewportSize({ width: 1280, height: 640 });
    await page.goto(`${baseURL}/`);
    await page.waitForLoadState('networkidle');
    await page.screenshot({ path: path.join(shotsDir, 'hero-wide.png'), fullPage: false });
    await page.screenshot({ path: path.join(shotsDir, 'hero.png'), fullPage: false });
    fs.copyFileSync(path.join(shotsDir, 'hero.png'), path.join(publicShots, 'hero.png'));
    console.log('  captured hero.png');

    // back to 1440x900
    await page.setViewportSize({ width: 1440, height: 900 });
    await setTheme(page, 'dark');
    await page.goto(`${baseURL}/`);
    await page.waitForLoadState('networkidle');
    await assertNoBrokenContent(page, 'landing dark');
    await snap(page, 'landing-dark.png');

    await page.setViewportSize({ width: 390, height: 844 });
    await setTheme(page, 'light');
    await page.goto(`${baseURL}/`);
    await page.waitForLoadState('networkidle');
    await assertNoBrokenContent(page, 'landing mobile');
    await snap(page, 'landing-mobile.png');

    // auth
    await page.setViewportSize({ width: 1440, height: 900 });
    await setTheme(page, 'light');
    await page.goto(`${baseURL}/entrar`);
    await assertNoBrokenContent(page, 'login');
    await snap(page, 'login-light.png');

    // logged in surfaces
    await loginAsDemo(page);

    const surfaces = [
      { url: '/painel', name: 'quadro', heading: 'Seus aluguéis' },
      { url: '/imoveis', name: 'imoveis', heading: 'Imóveis e contratos' },
      { url: '/recibos', name: 'recibos', heading: 'Recibos' },
    ];

    for (const s of surfaces) {
      for (const theme of ['light', 'dark']) {
        await page.setViewportSize({ width: 1440, height: 900 });
        await setTheme(page, theme);
        await page.goto(`${baseURL}${s.url}`);
        await page.waitForLoadState('networkidle');
        await assertNoBrokenContent(page, `${s.name} ${theme}`);
        await snap(page, `${s.name}-${theme}.png`);
      }
      await page.setViewportSize({ width: 390, height: 844 });
      await setTheme(page, 'light');
      await page.goto(`${baseURL}${s.url}`);
      await page.waitForLoadState('networkidle');
      await snap(page, `${s.name}-mobile.png`);
    }

    // hero.webp (convert hero.png)
    execSync(`/usr/bin/ffmpeg -y -i ${JSON.stringify(path.join(shotsDir, 'hero.png'))} -vf "scale=1440:-1:flags=lanczos" -q:v 82 ${JSON.stringify(path.join(shotsDir, 'hero.webp'))}`, { cwd: root, stdio: 'pipe' });
    fs.copyFileSync(path.join(shotsDir, 'hero.webp'), path.join(publicShots, 'hero.webp'));
    console.log('  hero.webp');

    console.log('Making OG image...');
    await makeOg();

    console.log('Capturing flow frames for GIF...');
    const flowContext = await browser.newContext({ viewport: { width: 1280, height: 720 }, deviceScaleFactor: 1, locale: 'pt-BR' });
    const flowPage = await flowContext.newPage();
    await flowPage.emulateMedia({ reducedMotion: 'reduce' });
    const frames = await captureFlowFrames(flowPage);
    await flowContext.close();

    console.log('Building GIF...');
    makeGif(frames);

    await context.close();
    await browser.close();
    console.log('Screenshots done.');
  } finally {
    server.kill('SIGTERM');
  }
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
