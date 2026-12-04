import { test, expect } from '@playwright/test';
import path from 'path';
import { fileURLToPath } from 'url';
import { assertNoHorizontalOverflow, loginAsDemo, runAxe, setTheme, viewports } from './helpers';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const shots = path.resolve(__dirname, '../docs/screenshots');

test('landing responsiva sem overflow e sem violações axe sérias', async ({ page }) => {
  for (const theme of ['light', 'dark'] as const) {
    for (const vp of viewports) {
      await page.setViewportSize({ width: vp.width, height: vp.height });
      await setTheme(page, theme);
      await page.goto('/');
      await expect(page.getByRole('heading', { name: 'Cada aluguel no seu lugar.' })).toBeVisible();
      await assertNoHorizontalOverflow(page);
      await runAxe(page, `landing ${theme} ${vp.name}`);
    }
  }
  await page.setViewportSize({ width: 1440, height: 900 });
  await setTheme(page, 'light');
  await page.goto('/');
  await page.screenshot({ path: path.join(shots, 'landing-light.png'), fullPage: true });
  await setTheme(page, 'dark');
  await page.goto('/');
  await page.screenshot({ path: path.join(shots, 'landing-dark.png'), fullPage: true });
  await page.setViewportSize({ width: 360, height: 800 });
  await page.screenshot({ path: path.join(shots, 'landing-mobile.png'), fullPage: true });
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
