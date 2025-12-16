<?php

namespace App\Core;

class Request
{
    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function uri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $parsed = parse_url($uri, PHP_URL_PATH);
        if ($parsed === false) {
            $parsed = '/';
        }
        
        // Remove query string if present
        $parsed = strtok($parsed, '?');
        
        // Get the script name (e.g., /HealthCareCRM/public/index.php)
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        // Get the directory of the script (e.g., /HealthCareCRM/public)
        $basePath = dirname($scriptName);
        
        // If the URI starts with the base path, remove it
        if ($basePath && $basePath !== '/' && $basePath !== '.') {
            // Normalize base path (remove trailing slash)
            $basePath = rtrim($basePath, '/');
            
            // If URI starts with base path, remove it
            if (strpos($parsed, $basePath) === 0) {
                $parsed = substr($parsed, strlen($basePath));
            }
        }
        
        // Ensure we have at least a slash
        $parsed = $parsed ?: '/';
        
        // Remove trailing slash except for root
        return $parsed === '/' ? '/' : rtrim($parsed, '/');
    }

    public function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($_GET, $_POST);
    }

    public function session(): array
    {
        return $_SESSION ?? [];
    }
}

