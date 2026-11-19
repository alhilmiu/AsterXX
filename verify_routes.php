<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = [
    '/' => 'Home',
    '/layanan' => 'Services Index',
    '/harga' => 'Pricing',
    '/portfolio' => 'Portfolio Index',
    '/tentang-kami' => 'About',
    '/kontak' => 'Contact',
    '/blog' => 'Blog Index',
    '/kebijakan-privasi' => 'Privacy Policy',
    '/syarat-ketentuan' => 'Terms',
    '/login' => 'Login Form',
];

echo "=== TESTING PUBLIC ROUTES ===\n";
foreach ($routes as $uri => $name) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    echo sprintf("[%s] %-25s -> Status: %d\n", $status === 200 ? 'OK' : 'FAIL', $name, $status);
    if ($status !== 200) {
        echo "Error response content:\n" . substr($response->getContent(), 0, 500) . "\n---\n";
    }
    $kernel->terminate($request, $response);
}

echo "\n=== TESTING ADMIN ROUTES (AUTHENTICATED) ===\n";
$user = App\Models\User::first();
if (!$user) {
    echo "No user found in database!\n";
    exit(1);
}

auth()->login($user);

$adminRoutes = [
    '/admin/dashboard' => 'Admin Dashboard',
    '/admin/leads' => 'Admin Leads',
    '/admin/clients' => 'Admin Clients',
    '/admin/quotations' => 'Admin Quotations',
    '/admin/orders' => 'Admin Orders',
    '/admin/projects' => 'Admin Projects',
    '/admin/invoices' => 'Admin Invoices',
];

foreach ($adminRoutes as $uri => $name) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    $request->setUserResolver(fn() => $user);
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    echo sprintf("[%s] %-25s -> Status: %d\n", $status === 200 ? 'OK' : 'FAIL', $name, $status);
    if ($status !== 200) {
        echo "Error response content:\n" . substr($response->getContent(), 0, 500) . "\n---\n";
    }
    $kernel->terminate($request, $response);
}

echo "\nALL AUDITS COMPLETE.\n";
