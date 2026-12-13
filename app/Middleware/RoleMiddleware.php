<?php

namespace App\Middleware;

use flight\Engine;

class RoleMiddleware
{
    public function __construct(
        private Engine $app, 
        private array $rolesAutorises)
    {
        $this->app = $app;
        $this->rolesAutorises = $rolesAutorises;
    }

    public function before(array $params): void
    {
        $user = $_SESSION['utilisateur'] ?? null;
        if (
            !$user ||
            !in_array($user['role'] ?? null, $this->rolesAutorises, true)
        ) {
            $this->app->response()->status(403);
            $this->app->render('errors/unauthorized');
            exit;
        }
    }
}
