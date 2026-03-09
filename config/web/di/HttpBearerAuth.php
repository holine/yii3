<?php

declare(strict_types=1);

use Common\Middlewares\HttpBearerAuth;

return [
    HttpBearerAuth::class => [
        '__construct()' => [
            'skip' => $params['HttpBearerAuth']['skip'] ?? [],
        ],
    ],
];
