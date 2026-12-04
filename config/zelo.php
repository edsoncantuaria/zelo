<?php

return [
    // Tentativas por minuto em login, registro e recuperação de senha.
    // Apenas a suíte Playwright sobe o servidor com ZELO_RATE_LIMIT alto.
    'rate_limit_per_minute' => (int) env('ZELO_RATE_LIMIT', 5),

    // Consulta pública de CNPJ (dados da Receita Federal). Sobrescreva para apontar a um espelho.
    'cnpj_api_url' => env('ZELO_CNPJ_API_URL', 'https://brasilapi.com.br/api/cnpj/v1'),
];
