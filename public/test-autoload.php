<?php
/**
 * Test Autoloader
 * Access: http://localhost/HealthCareCRM/public/test-autoload.php
 */

echo "<h2>Autoloader Test</h2>";
echo "<pre>";

// Register the same autoloader as bootstrap
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    
    if (strncmp($prefix, $class, $len) !== 0) {
        return false;
    }
    
    $relative = substr($class, $len);
    $relative = str_replace('\\', '/', $relative);
    $file = $baseDir . $relative . '.php';
    
    echo "Trying to load: $class\n";
    echo "Looking for file: $file\n";
    echo "File exists: " . (file_exists($file) ? 'YES' : 'NO') . "\n\n";
    
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    return false;
}, true, true);

// Test loading Request class
echo "Testing Request class:\n";
if (class_exists('App\Core\Request')) {
    echo "✅ Request class loaded successfully!\n";
    $request = new \App\Core\Request();
    echo "✅ Request object created!\n";
} else {
    echo "❌ Request class NOT found!\n";
}

echo "\nTesting Response class:\n";
if (class_exists('App\Core\Response')) {
    echo "✅ Response class loaded successfully!\n";
} else {
    echo "❌ Response class NOT found!\n";
}

echo "\nBase directory: " . __DIR__ . "/../app/\n";
echo "Request file should be at: " . __DIR__ . "/../app/Core/Request.php\n";
echo "Request file exists: " . (file_exists(__DIR__ . "/../app/Core/Request.php") ? 'YES' : 'NO') . "\n";

echo "</pre>";

