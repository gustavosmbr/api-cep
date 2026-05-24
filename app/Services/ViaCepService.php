<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ViaCepService
{
    private const BASE_URL = 'https://viacep.com.br/ws';

    /**
     * Consulta CEP na API do ViaCEP
     *
     * @param string $cep
     * @return array|null
     */
    public function consultar(string $cep): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withoutVerifying()
                ->get(self::BASE_URL . '/' . $cep . '/json');

            if ($response->successful()) {
                $data = $response->json();
                
                // ViaCEP retorna { erro: true } quando CEP não existe
                if (isset($data['erro']) && $data['erro'] === true) {
                    return ['erro' => true];
                }

                // Formatar CEP para padrão brasileiro
                if (isset($data['cep'])) {
                    $data['cep_formatado'] = $this->formatarCep($data['cep']);
                }

                return $data;
            }

            Log::warning('ViaCEP API retornou erro', [
                'cep' => $cep,
                'status' => $response->status()
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Erro ao consultar ViaCEP', [
                'cep' => $cep,
                'erro' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Formata CEP para padrão 00000-000
     *
     * @param string $cep
     * @return string
     */
    private function formatarCep(string $cep): string
    {
        $cepNumerico = preg_replace('/[^0-9]/', '', $cep);
        
        if (strlen($cepNumerico) === 8) {
            return substr($cepNumerico, 0, 5) . '-' . substr($cepNumerico, 5, 3);
        }
        
        return $cep;
    }

    /**
     * Consulta múltiplos CEPs em lote
     *
     * @param array $ceps
     * @return array
     */
    public function consultarBatch(array $ceps): array
    {
        $results = [];
        
        foreach ($ceps as $cep) {
            $results[$cep] = $this->consultar($cep);
        }
        
        return $results;
    }
}