// @ts-check
const { test, expect } = require('@playwright/test');

test.describe('Interface de Consulta de CEP', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/index.html');
    });

    test('Deve carregar a página com o formulário de consulta visível', async ({ page }) => {
        await expect(page.locator('h1')).toHaveText('Consulta de CEP');
        await expect(page.locator('#cep')).toBeVisible();
        await expect(page.locator('#btn-consultar')).toBeVisible();
    });

    test('Deve aplicar a máscara 00000-000 ao digitar o CEP', async ({ page }) => {
        const input = page.locator('#cep');
        await input.fill('01001000');
        await expect(input).toHaveValue('01001-000');
    });

    test('Deve consultar CEP e exibir os dados do endereço na tela', async ({ page }) => {
        await page.fill('#cep', '01010000');
        await page.click('#btn-consultar');

        const resultado = page.locator('#result');
        await expect(resultado).toBeVisible({ timeout: 15_000 });

        await expect(page.locator('#res-logradouro')).toHaveText('Rua São Bento');
        await expect(page.locator('#res-cidade')).toHaveText('São Paulo');
        await expect(page.locator('#res-uf')).toHaveText('SP');
    });

    test('Deve exibir mensagem de erro ao consultar CEP inexistente', async ({ page }) => {
        await page.fill('#cep', '99999999');
        await page.click('#btn-consultar');

        const erro = page.locator('#error');
        await expect(erro).toBeVisible({ timeout: 15_000 });
        await expect(erro).toContainText('CEP não encontrado');
    });

    test('Deve exibir mensagem de erro ao informar CEP com menos de 8 dígitos', async ({ page }) => {
        const input = page.locator('#cep');
        await input.fill('1234');
        await page.click('#btn-consultar');

        const erro = page.locator('#error');
        await expect(erro).toBeVisible();
        await expect(erro).toContainText('8 dígitos');
    });
});
