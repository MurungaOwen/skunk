<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

// Bootstrap the application so helpers like config() are available
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Bind a request so URL generation works
$request = Illuminate\Http\Request::create('/', 'GET', [], [], [], [
    'HTTP_HOST' => 'example.com',
]);
$app->instance('request', $request);

config(['app.asset_url' => '/']);

echo asset('css/test.css');
