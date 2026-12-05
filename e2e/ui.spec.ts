import { test, expect } from '@playwright/test';
import path from 'path';
import { fileURLToPath } from 'url';
import { assertInteractiveContrast, assertNoHorizontalOverflow, loginAsDemo, runAxe, setTheme, viewports } from './helpers';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const shots = path.resolve(__dirname, '../docs/screenshots');

test('landing responsiva, acessível e com metadados', async ({ page }) => {
  for (const theme of ['light', 'dark'] as const) {
    for (const vp of viewports) {
      await page.setViewportSize({ width: vp.width, height: vp.height });
      await setTheme(page, theme);
      await page.goto('/');
      await expect(page.getByRole('heading', { name: 'Cada aluguel no seu lugar.' })).toBeVisible();
      await page.waitForTimeout(900); // let entrance animations settle before contrast/axe checks
      await assertNoHorizontalOverflow(page);
      await runAxe(page, `landing ${theme} ${vp.name}`);
      await assertInteractiveContrast(page, `landing ${theme} ${vp.name}`);
    }
  }

  await page.setViewportSize({ width: 1440, height: 900 });
  await setTheme(page, 'light');
  await page.goto('/');

  // SEO/meta
  const description = page.locator('meta[name="description"]');
  await expect(description).toHaveAttribute('content', /.+/);
  await expect(page.locator('meta[property="og:title"]')).toHaveAttribute('content', /.+/);
  await expect(page.locator('meta[property="og:description"]')).toHaveAttribute('content', /.+/);
  await expect(page.locator('meta[property="og:image"]')).toHaveAttribute('content', /og\.png/);
  await expect(page.locator('link[rel="canonical"]')).toHaveAttribute('href', /http:\/\/127\.0\.0\.1:18030\/?$/);

  // Links and CTAs resolve
  const hrefs = await page.evaluate(() => {
    return Array.from(document.querySelectorAll('a[href]'))
      .map((a) => (a as HTMLAnchorElement).href)
      .filter((href) => href.startsWith('http://127.0.0.1:18030'));
  });
  const unique = [...new Set(hrefs)];
  for (const href of unique) {
    const res = await page.request.get(href);
    expect(res.status(), `link quebrado: ${href}`).toBeLessThan(400);
  }

  await page.screenshot({ path: path.join(shots, 'landing-light.png'), fullPage: true });
  await setTheme(page, 'dark');
  await page.goto('/');
  await page.screenshot({ path: path.join(shots, 'landing-dark.png'), fullPage: true });
  await page.setViewportSize({ width: 360, height: 800 });
  await page.screenshot({ path: path.join(shots, 'landing-mobile.png'), fullPage: true });
});

test('landing: assinatura anima sem reduced-motion e não anima com reduced-motion', async ({ browser }) => {
  // reduced motion: nothing animates
  const reducedContext = await browser.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
  await reducedContext.addInitScript(() => { try { localStorage.setItem('zelo-theme', 'light'); } catch {} });
  const reducedPage = await reducedContext.newPage();
  await reducedPage.goto('/');
  await reducedPage.waitForLoadState('networkidle');
  const wall = reducedPage.locator('[data-swing-wall]');
  await expect(wall).toBeVisible();
  // With reduced motion, JS does not add swing-in and marks as swing-done (no animation)
  const reducedState = await reducedPage.evaluate(() => {
    const wall = document.querySelector('[data-swing-wall]');
    const tags = Array.from(document.querySelectorAll('[data-swing-wall] .wall-tag'));
    return {
      swung: wall?.getAttribute('data-swung'),
      anySwingIn: tags.some((t) => t.classList.contains('swing-in')),
      allSwingDone: tags.length > 0 && tags.every((t) => t.classList.contains('swing-done')),
      animations: tags.map((t) => getComputedStyle(t).animationName),
    };
  });
  expect(reducedState.swung).not.toBe('true');
  expect(reducedState.anySwingIn).toBe(false);
  expect(reducedState.allSwingDone).toBe(true);
  // counters should be the final number immediately
  const counterValue = await reducedPage.locator('[data-counter]').first().textContent();
  expect(counterValue?.trim()).toBe('60');
  await reducedContext.close();

  // no reduced motion: signature animates
  const motionContext = await browser.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'no-preference' });
  await motionContext.addInitScript(() => { try { localStorage.setItem('zelo-theme', 'light'); } catch {} });
  const motionPage = await motionContext.newPage();
  await motionPage.goto('/');
  await motionPage.waitForLoadState('networkidle');
  await motionPage.waitForTimeout(800);
  const motionState = await motionPage.evaluate(() => {
    const wall = document.querySelector('[data-swing-wall]');
    const tags = Array.from(document.querySelectorAll('[data-swing-wall] .wall-tag'));
    return {
      swung: wall?.getAttribute('data-swung'),
      anySwingIn: tags.some((t) => t.classList.contains('swing-in')),
    };
  });
  expect(motionState.swung).toBe('true');
  expect(motionState.anySwingIn).toBe(true);
  await motionContext.close();
});

test('auth pages responsivas', async ({ page }) => {
  const pages = [
    { url: '/entrar', heading: 'Entrar' },
    { url: '/registro', heading: 'Criar conta' },
    { url: '/esqueci-senha', heading: 'Esqueci minha senha' },
  ];

  for (const p of pages) {
    for (const theme of ['light', 'dark'] as const) {
      for (const vp of viewports) {
        await page.setViewportSize({ width: vp.width, height: vp.height });
        await setTheme(page, theme);
        await page.goto(p.url);
        await expect(page.getByRole('heading', { name: p.heading })).toBeVisible();
        await assertNoHorizontalOverflow(page);
        await runAxe(page, `${p.url} ${theme} ${vp.name}`);
      }
    }
  }

  await page.setViewportSize({ width: 1440, height: 900 });
  await setTheme(page, 'light');
  await page.goto('/entrar');
  await page.screenshot({ path: path.join(shots, 'login-light.png'), fullPage: true });
});

test('quadro, imóveis e recibos responsivos com sessão', async ({ page }) => {
  await setTheme(page, 'light');
  await loginAsDemo(page);

  const targets = [
    { url: '/painel', heading: 'Seus aluguéis', name: 'quadro' },
    { url: '/imoveis', heading: 'Imóveis e contratos', name: 'imoveis' },
    { url: '/recibos', heading: 'Recibos', name: 'recibos' },
  ];

  for (const target of targets) {
    for (const theme of ['light', 'dark'] as const) {
      for (const vp of viewports) {
        await page.setViewportSize({ width: vp.width, height: vp.height });
        await setTheme(page, theme);
        await page.goto(target.url);
        await expect(page.getByRole('heading', { name: target.heading })).toBeVisible();
        await assertNoHorizontalOverflow(page);
        await runAxe(page, `${target.name} ${theme} ${vp.name}`);
      }
    }
  }

  await page.setViewportSize({ width: 1440, height: 900 });
  await setTheme(page, 'light');
  await page.goto('/painel');
  await page.screenshot({ path: path.join(shots, 'quadro-light.png'), fullPage: true });
  await setTheme(page, 'dark');
  await page.goto('/painel');
  await page.screenshot({ path: path.join(shots, 'quadro-dark.png'), fullPage: true });
  await page.setViewportSize({ width: 360, height: 800 });
  await setTheme(page, 'light');
  await page.goto('/painel');
  await page.screenshot({ path: path.join(shots, 'quadro-mobile.png'), fullPage: true });

  await page.setViewportSize({ width: 1440, height: 900 });
  await page.goto('/imoveis');
  await page.screenshot({ path: path.join(shots, 'imoveis-light.png'), fullPage: true });
  await page.goto('/recibos');
  await page.screenshot({ path: path.join(shots, 'recibos-light.png'), fullPage: true });
});

test('modal de recebimento é acessível', async ({ page }) => {
  await setTheme(page, 'light');
  await page.setViewportSize({ width: 1280, height: 900 });
  await loginAsDemo(page);
  await page.goto('/painel');

  const mark = page.getByRole('button', { name: /Marcar .* como recebido|Marcar recebido/ }).first();
  await mark.click();
  const dialog = page.locator('dialog[open]');
  await expect(dialog.getByLabel('Data do recebimento')).toBeVisible();
  await expect(dialog.getByLabel('Data do recebimento')).toBeFocused();
  await runAxe(page, 'modal recebimento');
  await page.keyboard.press('Escape');
  await expect(dialog).not.toBeVisible();
});
