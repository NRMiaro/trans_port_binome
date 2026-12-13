<?php

namespace App\Middleware;

class GestionnaireMiddleware extends RoleMiddleware
{
    protected string $role = 'gestionnaire';
}