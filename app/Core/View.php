<?php

namespace App\Core;

class View
{
    public function render(string $view, array $data = []): void
    {
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View {$view} not found");
        }

        $viewName = $view;
        $viewFile = $viewPath; // Pass the actual file path to layout
        extract($data, EXTR_SKIP);
        include __DIR__ . '/../Views/layouts/main.php';
    }
}

