# API de Consulta de CEP

API RESTful para consulta de endereços brasileiros utilizando o serviço ViaCEP.

## Requisitos

- PHP 8.2+
- Composer
- Extensão PHP: cURL, json, mbstring

## Instalação

```bash
composer install
```

## Configuração

```bash
cp .env.example .env
php artisan key:generate
```

## Executar Servidor

```bash
php -S 127.0.0.1:9090
```

Acesse: `http://127.0.0.1:9090`

## Páginas Disponíveis

- **Frontend de Consulta**: `http://127.0.0.1:9090/index.html`
- **Swagger UI**: `http://127.0.0.1:9090/swagger.html`

---

## Endpoints

### GET /api/cep/{cep}

Consulta CEP pelo número.

```
GET http://localhost:9090/api/cep/01001000
```

**Resposta:**
```json
{
    "cep": "01001-000",
    "logradouro": "Praça da Sé",
    "complemento": "lado ímpar",
    "bairro": "Sé",
    "cidade": "São Paulo",
    "uf": "SP",
    "ibge": "3550308",
    "gia": "1004",
    "ddd": "11",
    "siafi": "7107"
}
```

### POST /api/cep/consultar

Consulta CEP via POST.

```
POST http://localhost:9090/api/cep/consultar
Content-Type: application/json

{
    "cep": "01001000"
}
```

### GET /api/health

Verifica se a API está funcionando.

```
GET http://localhost:9090/api/health
```

---

## Documentação Swagger

A documentação Swagger está disponível em:
- [docs/swagger.yaml](docs/swagger.yaml)

Para visualizar, pode usar:
- [Swagger Editor](https://editor.swagger.io/)
- [Swagger UI](https://swagger.io/tools/swagger-ui/)

---

## Exemplo de Uso

### JavaScript (fetch)
```javascript
async function consultaCep(cep) {
    const response = await fetch(`http://localhost:9090/api/cep/${cep}`);
    const data = await response.json();
    return data;
}

consultaCep('01001000').then(console.log);
```

### cURL
```bash
curl http://localhost:9090/api/cep/01001000
```

### PHP
```php
$cep = '01001000';
$response = file_get_contents("http://localhost:9090/api/cep/{$cep}");
$data = json_decode($response, true);
print_r($data);
```

---

## Estrutura do Projeto

```
api-cep/
├── index.html          # Página frontend de consulta de CEP
├── swagger.html        # Interface Swagger UI
├── index.php           # Point de entrada da API
├── app/
│   ├── Http/Controllers/Api/
│   │   └── CepController.php
│   └── Services/
│       └── ViaCepService.php
├── routes/
│   └── api.php
├── docs/
│   └── swagger.yaml
└── public/
    └── index.php
```

---

## Licença

MIT