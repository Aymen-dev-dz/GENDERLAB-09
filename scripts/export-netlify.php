<?php

/**
 * Exports the public GenDer Lab landing page and compiled Vite/image assets
 * into netlify-dist/ for static Netlify deployment, routing dynamic Laravel routes
 * (/login, /register, /dashboard, /client/*, /lab/*, /admin, /verify) to the live backend URL.
 */

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$app = require $root . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$backendUrl = rtrim($argv[1] ?? getenv('NETLIFY_BACKEND_URL') ?: 'https://genderlab01.onrender.com', '/');
$localBase = rtrim((string) config('app.url'), '/');

// Ensure we render as guest using production manifest assets (not Vite dev server hot file)
Illuminate\Support\Facades\Auth::logout();
Illuminate\Support\Facades\Vite::useHotFile(sys_get_temp_dir() . '/genderlab-no-hot');

$html = view('welcome')->render();

// Keep static asset URLs pointing to Netlify's own relative build/ and images/ folders
$assetPrefixes = array_unique(array_filter([
    $localBase,
    'http://127.0.0.1:8001',
    'http://127.0.0.1:8000',
    'http://localhost:8000',
    'http://localhost',
]));

foreach ($assetPrefixes as $prefix) {
    $html = str_replace($prefix . '/build/', './build/', $html);
    $html = str_replace($prefix . '/images/', './images/', $html);
}

// Route dynamic Laravel endpoints to the Render/Docker PHP backend
$dynamicPaths = ['/login', '/register', '/dashboard', '/client/submit', '/client/instructions', '/lab/samples', '/admin', '/verify'];
foreach ($assetPrefixes as $prefix) {
    foreach ($dynamicPaths as $path) {
        $html = str_replace('href="' . $prefix . $path . '"', 'href="' . $backendUrl . $path . '"', $html);
    }
    $html = str_replace('href="' . $prefix . '/"', 'href="./"', $html);
    $html = str_replace('href="' . $prefix . '"', 'href="./"', $html);
}

$distDir = $root . '/netlify-dist';
$copyDir = function (string $src, string $dst) use (&$copyDir): void {
    if (!is_dir($src)) {
        return;
    }
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    foreach (scandir($src) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $src . '/' . $item;
        $to = $dst . '/' . $item;
        if (is_dir($from)) {
            $copyDir($from, $to);
        } else {
            copy($from, $to);
        }
    }
};

$rmDir = function (string $dir) use (&$rmDir): void {
    if (!is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        is_dir($path) ? $rmDir($path) : unlink($path);
    }
    rmdir($dir);
};

$rmDir($distDir);
mkdir($distDir, 0755, true);

file_put_contents($distDir . '/index.html', $html);
file_put_contents($distDir . '/_redirects', implode("\n", [
    "/login {$backendUrl}/login 302",
    "/register {$backendUrl}/register 302",
    "/dashboard {$backendUrl}/dashboard 302",
    "/client/* {$backendUrl}/client/:splat 302",
    "/lab/* {$backendUrl}/lab/:splat 302",
    "/admin {$backendUrl}/admin 302",
    "/admin/* {$backendUrl}/admin/:splat 302",
    "/verify {$backendUrl}/verify 302",
    "/verify/* {$backendUrl}/verify/:splat 302",
    "/* /index.html 200",
    '',
]));

$copyDir($root . '/public/build', $distDir . '/build');
$copyDir($root . '/public/images', $distDir . '/images');
if (is_file($root . '/public/favicon.ico')) {
    copy($root . '/public/favicon.ico', $distDir . '/favicon.ico');
}

echo "Netlify static bundle exported to netlify-dist/ (backend -> {$backendUrl})\n";
