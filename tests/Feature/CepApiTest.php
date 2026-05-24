<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CepApiTest extends TestCase
{
    /**
     * Teste: Consulta de CEP válido com sucesso.
     */
    public function test_deve_retornar_endereco_quando_cep_for_valido()
    {
        // Simula a resposta da API externa do ViaCEP
        Http::fake([
            'viacep.com.br/ws/01001000/json' => Http::response([
                'cep' => '01001-000',
                'logradouro' => 'Praça da Sé',
                'bairro' => 'Sé',
                'localidade' => 'São Paulo',
                'uf' => 'SP',
                'ibge' => '3550308',
                'ddd' => '11'
            ], 200)
        ]);

        $response = $this->getJson('/api/cep/01001000');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'cep',
                     'logradouro',
                     'bairro',
                     'localidade',
                     'uf',
                     'cep_formatado'
                 ])
                 ->assertJsonFragment([
                     'cep_formatado' => '01001-000',
                     'localidade' => 'São Paulo'
                 ]);
    }

    /**
     * Teste: Validação de CEP com tamanho inválido (menos de 8 dígitos).
     */
    public function test_deve_retornar_400_quando_cep_for_invalido()
    {
        $response = $this->getJson('/api/cep/123');

        $response->assertStatus(400)
                 ->assertJson([
                     'erro' => 'CEP inválido. O CEP deve conter 8 dígitos.'
                 ]);
    }

    /**
     * Teste: Consulta de CEP inexistente na base nacional.
     */
    public function test_deve_retornar_404_quando_cep_nao_existir()
    {
        // ViaCEP responde com { erro: true } se o CEP não existir
        Http::fake([
            'viacep.com.br/ws/99999999/json' => Http::response(['erro' => true], 200)
        ]);

        $response = $this->getJson('/api/cep/99999999');

        $response->assertStatus(404)
                 ->assertJson([
                     'erro' => 'CEP não encontrado'
                 ]);
    }
}
