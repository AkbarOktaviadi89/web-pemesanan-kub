<?php

return [
    'name' => env('APP_NAME', 'Kelompok Usaha Bersama Bahari'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'asset_url' => env('ASSET_URL'),
    'timezone' => 'Asia/Jakarta',
    'locale' => 'id',
    'fallback_locale' => 'en',
    'faker_locale' => 'id_ID',
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
    'transfer_seller_name' => env('TRANSFER_SELLER_NAME', 'Kelompok Usaha Bersama Bahari'),
    'transfer_bank_name' => env('TRANSFER_BANK_NAME', 'BCA'),
    'transfer_account_number' => env('TRANSFER_ACCOUNT_NUMBER', '1234567890'),
    'transfer_account_name' => env('TRANSFER_ACCOUNT_NAME', 'Kelompok Usaha Bersama Bahari'),
    'maintenance' => [
        'driver' => 'file',
    ],
    'providers' => \Illuminate\Support\ServiceProvider::defaultProviders()->merge([
        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ])->toArray(),
    'aliases' => \Illuminate\Support\Facades\Facade::defaultAliases()->merge([
    ])->toArray(),
];
