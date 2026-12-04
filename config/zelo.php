<?php

return [
    // Tentativas por minuto em login, registro e recuperação de senha.
    // Apenas a suíte Playwright sobe o servidor com ZELO_RATE_LIMIT alto.
    'rate_limit_per_minute' => (int) env('ZELO_RATE_LIMIT', 5),
];
