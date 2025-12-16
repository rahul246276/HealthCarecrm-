<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function get(string $path, array $action, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $action, $middleware);
    }

    public function post(string $path, array $action, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $action, $middleware);
    }

    private function addRoute(string $method, string $path, array $action, array $middleware): void
    {
        $path = rtrim($path, '/') ?: '/';
        $this->routes[$method][$path] = ['action' => $action, 'middleware' => $middleware];
    }

    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method();
        $uri = $request->uri();
        $route = $this->routes[$method][$uri] ?? null;

        if (!$route) {
            $this->handle404($request, $response);
            return;
        }

        foreach ($route['middleware'] as $middlewareClass) {
            $middleware = $this->container->get($middlewareClass);
            if (method_exists($middleware, 'handle')) {
                $middleware->handle($request, $response);
            }
        }

        [$controllerClass, $methodName] = $route['action'];
        $controller = $this->container->get($controllerClass);
        $controller->setRequest($request);
        $controller->setResponse($response);

        $controller->$methodName();
    }

    private function handle404(Request $request, Response $response): void
    {
        http_response_code(404);
        $view = new \App\Core\View();
        try {
            $view->render('errors.404', ['uri' => $request->uri()]);
        } catch (\Throwable $e) {
            // Fallback if 404 view doesn't exist
            echo '<!DOCTYPE html>
<html>
<head>
    <title>404 Not Found</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <h1 class="display-1">404</h1>
                <h2>Page Not Found</h2>
                <p class="text-muted">The page you are looking for does not exist.</p>
                <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>';
        }
    }
}

