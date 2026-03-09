<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\TelescopeServiceProvider::class,
    ...app()->environment(['local', 'testing']) ? [
        App\Providers\HealthCheckServiceProvider::class,
    ] : [],
];
