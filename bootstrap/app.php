<?php

use App\Core\Container;
use App\Core\Router;
use App\Repositories\UserRepository;
use App\Services\AuthService;

$appConfig = require __DIR__ . '/../config/app.php';
$dbConfig = require __DIR__ . '/../config/database.php';

date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

// Simple autoload for App namespace (PSR-4 style)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    
    // Only handle App namespace classes
    if (strncmp($prefix, $class, $len) !== 0) {
        return false;
    }
    
    // Get the relative class name
    $relative = substr($class, $len);
    $relative = str_replace('\\', '/', $relative);
    
    // Build the file path
    $file = $baseDir . $relative . '.php';
    
    // Load the file if it exists
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    return false;
}, true, true); // Prepend autoloader

// Start secure session
if (session_status() === PHP_SESSION_NONE) {
    session_name($appConfig['session_name'] ?? 'app_session');
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

$container = new Container();

$container->set(PDO::class, static function () use ($dbConfig): PDO {
    $dsn = sprintf(
        '%s:host=%s;port=%s;dbname=%s;charset=%s',
        $dbConfig['driver'],
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['database'],
        $dbConfig['charset']
    );

    return new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
});

$container->set(UserRepository::class, static function () use ($container): UserRepository {
    return new UserRepository($container->get(PDO::class));
});

$container->set(AuthService::class, static function () use ($container): AuthService {
    return new AuthService($container->get(UserRepository::class));
});

$container->set(\App\Repositories\PatientRepository::class, static function () use ($container): \App\Repositories\PatientRepository {
    return new \App\Repositories\PatientRepository($container->get(PDO::class));
});

$container->set(\App\Repositories\AppointmentRepository::class, static function () use ($container): \App\Repositories\AppointmentRepository {
    return new \App\Repositories\AppointmentRepository($container->get(PDO::class));
});

// Seed a demo admin if the users table exists; ignore errors when DB/schema not ready yet.
try {
    $container->get(UserRepository::class)->ensureDemoAdmin();
} catch (Throwable $e) {
    // Avoid breaking the app if schema isn't imported yet.
}

$router = new Router($container);

// Load routes
require __DIR__ . '/../routes/web.php';

return $router;

