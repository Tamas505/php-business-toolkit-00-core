<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    public function __construct(
        private string $basePath = ''
    ) {
    }

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string
    {
        $path = parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        );

        if (!is_string($path)) {
            return '/';
        }

        if (
            $this->basePath !== ''
            && str_starts_with($path, $this->basePath)
        ) {
            $path = substr($path, strlen($this->basePath));
        }

        if ($path === '' || $path === false) {
            return '/';
        }

        return '/' . ltrim($path, '/');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}