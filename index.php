<?php
// Ensure sessions are started for login to work
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// index.php moved from public/ to project root
// Set CORS headers for API
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// If you use Composer autoload
require __DIR__ . '/vendor/autoload.php';

// Auto-detect asset base (useful for deployments where assets live under public/)
if (!getenv('ASSET_BASE')) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = rtrim(dirname($script), '/\\');
    if ($base === '/' || $base === '\\' || $base === '') { $base = ''; }
    // If the project includes a public/assets/images folder, prefer base + /public
    if (is_dir(__DIR__ . '/public/assets/images')) {
        $assetBase = ($base === '') ? '/public' : $base . '/public';
    } else {
        // fallback to base (Utility will append /assets/images)
        $assetBase = $base;
    }
    putenv('ASSET_BASE=' . $assetBase);
    $_ENV['ASSET_BASE'] = $assetBase;
}


// If you have a bootstrap or config file, update the path accordingly
// require __DIR__ . '/app/bootstrap.php';

// TEMP: Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// debug echo removed

// If you use a front controller or router, update the path
require_once __DIR__ . '/app/core/App.php';

// If you need to serve static files (assets), you may need to update .htaccess or your server config
// to allow /assets, /css, /js, /images, etc. to be served from /public or /assets

// If you have any other includes that referenced '../' or './', update them as needed
