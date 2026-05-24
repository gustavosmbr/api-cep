<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ViaCepService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="CEP",
 *     description="API de Consulta de CEP"
 * )
 */
class CepController extends Controller
{
    public function __construct(
        private ViaCepService $viaCepService
    ) {}

    /**
     * Busca endereço por CEP
     * 
     * @OA\Get(
     *     path="/api/cep/{cep}",
     *     tags={"CEP"},
     *     summary="Consultar CEP",
     *     description="Retorna os dados do endereço correspondente ao CEP informado",
     *     operationId="consultarCep",
     *     @OA\Parameter(
     *         name="cep",
     *         in="path",
     *         required=true,
     *         description="CEP (formato: 00000-000 ou 00000000)",
     *         @OA\Schema(
     *             type="string",
     *             example="01001000"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="CEP encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="cep", type="string", example="01001-000"),
     *             @OA\Property(property="logradouro", type="string", example="Praça da Sé"),
     *             @OA\Property(property="complemento", type="string", example="lado ímpar"),
     *             @OA\Property(property="bairro", type="string", example="Sé"),
     *             @OA\Property(property="cidade", type="string", example="São Paulo"),
     *             @OA\Property(property="uf", type="string", example="SP"),
     *             @OA\Property(property="ibge", type="string", example="3550308"),
     *             @OA\Property(property="gia", type="string", example="1004"),
     *             @OA\Property(property="ddd", type="string", example="11"),
     *             @OA\Property(property="siafi", type="string", example="7107")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="CEP não encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="erro", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="CEP inválido",
     *         @OA\JsonContent(
     *             @OA\Property(property="erro", type="string", example="CEP inválido")
     *         )
     *     )
     * )
     *
     * @param string $cep
     * @return JsonResponse
     */
    public function show(string $cep): JsonResponse
    {
        $cep = preg_replace('/[^0-9]/', '', $cep);

        if (strlen($cep) !== 8) {
            return response()->json([
                'erro' => 'CEP inválido. O CEP deve conter 8 dígitos.'
            ], 400);
        }

        $endereco = $this->viaCepService->consultar($cep);

        if (!$endereco || isset($endereco['erro'])) {
            return response()->json([
                'erro' => 'CEP não encontrado'
            ], 404);
        }

        return response()->json($endereco);
    }

    /**
     * Busca endereço por CEP (versão alternativa)
     * 
     * @OA\Post(
     *     path="/api/cep/consultar",
     *     tags={"CEP"},
     *     summary="Consultar CEP via POST",
     *     description="Retorna os dados do endereço correspondente ao CEP informado",
     *     operationId="consultarCepPost",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"cep"},
     *             @OA\Property(property="cep", type="string", example="01001000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="CEP encontrado"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="CEP não encontrado"
     *     )
     * )
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function consultar(Request $request): JsonResponse
    {
        $request->validate([
            'cep' => 'required|string|min:8|max:9'
        ]);

        return $this->show($request->cep);
    }
}