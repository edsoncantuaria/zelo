import { test, expect } from '@playwright/test';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { loginAsDemo, setTheme } from './helpers';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

test.use({ viewport: { width: 1280, height: 900 } });

test('login, quadro e marcar recebido com modal', async ({ page }) => {
  await setTheme(page, 'light');
  await loginAsDemo(page);

  await expect(page.getByRole('heading', { name: 'Seus aluguéis' })).toBeVisible();
  await expect(page.getByText('A receber no mês')).toBeVisible();

  const mark = page.getByRole('button', { name: /Marcar .* como recebido|Marcar recebido/ }).first();
  await expect(mark).toBeVisible();
  await mark.click();

  const dialog = page.locator('dialog[open]');
  await expect(dialog.getByLabel('Data do recebimento')).toBeVisible();
  await expect(dialog.getByLabel('Forma')).toBeVisible();
  await dialog.getByLabel('Forma').selectOption('pix');
  await dialog.getByRole('button', { name: 'Confirmar recebimento' }).click();

  await expect(page.getByRole('status').first()).toContainText('Recebimento registrado.');
});

test('imóveis, contrato e recibo', async ({ page }) => {
  await setTheme(page, 'light');
  await loginAsDemo(page);

  await page.goto('/imoveis');
  await expect(page.getByRole('heading', { name: 'Imóveis e contratos' })).toBeVisible();
  await expect(page.getByText('Casa do Cedro')).toBeVisible();

  await page.getByRole('link', { name: 'Novo imóvel' }).click();
  await page.getByLabel('Apelido do imóvel').fill('Kitnet Teste');
  await page.getByLabel('Endereço').fill('Rua Teste, 10');
  await page.getByLabel('Cidade').fill('Belo Horizonte');
  await page.getByLabel('UF').selectOption('MG');
  await page.getByRole('button', { name: 'Salvar imóvel' }).click();
  await expect(page.getByRole('status').first()).toContainText('Imóvel cadastrado.');
  await expect(page.getByText('Kitnet Teste')).toBeVisible();

  await page.goto('/recibos');
  await expect(page.getByRole('heading', { name: 'Recibos' })).toBeVisible();
});

test('fluxo completo de recuperação de senha lendo o link do log', async ({ page }) => {
  const logPath = path.resolve(__dirname, '../storage/logs/laravel.log');
  fs.writeFileSync(logPath, '');

  const email = `recupera-${Date.now()}@zelo.example`;
  await page.goto('/registro');
  await page.getByLabel('Seu nome').fill('Pessoa Teste');
  await page.getByLabel('E-mail').fill(email);
  await page.getByLabel('Senha', { exact: true }).fill('senha-original-1234');
  await page.getByLabel('Confirme a senha').fill('senha-original-1234');
  await page.getByRole('button', { name: 'Criar conta' }).click();
  await page.waitForURL(/\/primeiros-passos/);

  await page.context().clearCookies();
  fs.writeFileSync(logPath, '');

  await page.goto('/esqueci-senha');
  await page.getByLabel('E-mail').fill(email);
  await page.getByRole('button', { name: 'Enviar link' }).click();
  await expect(page.getByRole('status').first()).toContainText('Enviamos o link de redefinição');

  const log = fs.readFileSync(logPath, 'utf-8');
  const match = log.match(/http:\/\/127\.0\.0\.1:18030\/redefinir-senha\/[^\s"'>]+/);
  expect(match, 'link de redefinição deve estar no log').toBeTruthy();
  const resetUrl = match![0].replace(/\\u0026/g, '&').replace(/&amp;/g, '&');

  await page.goto(resetUrl);
  await expect(page.getByRole('heading', { name: 'Definir nova senha' })).toBeVisible();

  const newPassword = 'nova-senha-12345';
  await page.getByLabel('Nova senha', { exact: true }).fill(newPassword);
  await page.getByLabel('Confirme a nova senha').fill(newPassword);
  await page.getByRole('button', { name: 'Salvar nova senha' }).click();

  await expect(page).toHaveURL(/\/entrar/);
  await expect(page.getByRole('status').first()).toContainText('Sua senha foi redefinida.');

  await page.getByLabel('E-mail').fill(email);
  await page.getByLabel('Senha').fill(newPassword);
  await page.getByRole('button', { name: 'Entrar' }).click();
  await page.waitForURL(/\/(primeiros-passos|painel)/);
});

test('contrato com inquilino PJ: busca de CNPJ preenche o nome e mostra a situação', async ({ page }) => {
  await loginAsDemo(page);
  await page.route('**/consulta/cnpj/*', (route) =>
    route.fulfill({
      json: {
        cnpj: '11.222.333/0001-81',
        razao_social: 'PADARIA DO CEDRO LTDA',
        nome_fantasia: 'Padaria do Cedro',
        situacao: 'ATIVA',
        municipio: 'NITEROI',
        uf: 'RJ',
        logradouro: 'RUA DAS FLORES',
      },
    }),
  );

  await page.goto('/imoveis');
  await page.getByRole('link', { name: /Novo contrato|Contrato/i }).first().click();
  await page.getByLabel('Nome do inquilino').fill('');
  const doc = page.getByLabel('CPF ou CNPJ do inquilino (opcional)');
  await doc.fill('11222333000181');
  await expect(doc).toHaveValue('11.222.333/0001-81');
  await page.getByRole('button', { name: 'Buscar CNPJ' }).click();

  await expect(page.getByLabel('Nome do inquilino')).toHaveValue('Padaria do Cedro');
  await expect(page.locator('#tenant_document_status')).toContainText('PADARIA DO CEDRO LTDA — situação ativa — NITEROI/RJ');
  await doc.fill('111.444.777-35');
  await expect(page.getByRole('button', { name: 'Buscar CNPJ' })).toBeHidden();
});
