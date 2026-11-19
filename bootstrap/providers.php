<?php

use App\Providers\AppServiceProvider;
use Spatie\Permission\PermissionServiceProvider;
use Barryvdh\DomPDF\ServiceProvider as DomPdfServiceProvider;

return [
    AppServiceProvider::class,
    PermissionServiceProvider::class,
    DomPdfServiceProvider::class,
];
