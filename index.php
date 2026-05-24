<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$cep = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $uri = $_SERVER['REQUEST_URI'];
    if (preg_match('/\/api\/cep\/(\d{5}-?\d{3}|\d{8})/', $uri, $matches)) {
        $cep = $matches[1];
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['cep'])) {
        $cep = $input['cep'];
    }
}

if (!$cep) {
    http_response_code(400);
    echo json_encode(['erro' => 'CEP não fornecido']);
    exit;
}

$cep = preg_replace('/[^0-9]/', '', $cep);

if (strlen($cep) !== 8) {
    http_response_code(400);
    echo json_encode(['erro' => 'CEP inválido. O CEP deve conter 8 dígitos.']);
    exit;
}

$url = "https://viacep.com.br/ws/{$cep}/json/";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200 && $response) {
    $data = json_decode($response, true);
    
    if (isset($data['erro'])) {
        http_response_code(404);
        echo json_encode(['erro' => 'CEP não encontrado']);
        exit;
    }
    
    $data['cep_formatado'] = substr($data['cep'] ?? '', 0, 5) . '-' . substr($data['cep'] ?? '', 5, 3);
    echo json_encode($data);
} else {
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao consultar CEP']);
}