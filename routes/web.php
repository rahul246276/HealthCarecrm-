<?php
/**
 * Application Routes
 * All routes are defined here and dispatched immediately
 */

// Core classes are autoloaded, but ensure they exist
if (!class_exists('App\Core\Request', false)) {
    require_once __DIR__ . '/../app/Core/Request.php';
}
if (!class_exists('App\Core\Response', false)) {
    require_once __DIR__ . '/../app/Core/Response.php';
}

use App\Core\Request;
use App\Core\Response;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\CsrfMiddleware;
use App\Http\Middleware\RbacMiddleware;

$request = new Request();
$response = new Response();

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
$router->get('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/', [DashboardController::class, 'index'], [AuthMiddleware::class, RbacMiddleware::class]);
$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class, RbacMiddleware::class]);

$router->get('/patients', [PatientController::class, 'index'], [AuthMiddleware::class]);
$router->post('/patients', [PatientController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('/appointments', [AppointmentController::class, 'index'], [AuthMiddleware::class]);
$router->post('/appointments', [AppointmentController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Dispatch current request
$router->dispatch($request, $response);

