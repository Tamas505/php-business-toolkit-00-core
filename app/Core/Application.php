<?php

declare(strict_types=1);

namespace App\Core;

class Application
{
    public function run(): void
    {
        $router = new Router();

        require __DIR__ . '/../../routes/web.php';

        $request = new Request('/00-core/public');

        $router->dispatch($request);
    }
}