<?php
/**
 * Debug Routing - Place this in public/ folder temporarily
 * Access: http://localhost/HealthCareCRM/public/debug-routing.php
 */

echo "<h2>Routing Debug Information</h2>";
echo "<pre>";

echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NOT SET') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOT SET') . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'NOT SET') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'NOT SET') . "\n";

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$parsed = parse_url($uri, PHP_URL_PATH);
echo "\nParsed URI: " . $parsed . "\n";

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = dirname($scriptName);
echo "Base Path: " . $basePath . "\n";

if ($basePath && $basePath !== '/' && $basePath !== '.') {
    $basePath = rtrim($basePath, '/');
    if (strpos($parsed, $basePath) === 0) {
        $final = substr($parsed, strlen($basePath));
        echo "Final URI (after base removal): " . ($final ?: '/') . "\n";
    }
}

echo "\n\nTest Request Class:\n";
require __DIR__ . '/bootstrap/app.php';
$request = new \App\Core\Request();
echo "Request->uri(): " . $request->uri() . "\n";

echo "</pre>";
echo "<a href='/HealthCareCRM/public/'>Go to Home</a>";

