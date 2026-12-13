<?php

namespace App\Middleware;

class AdminMiddleware extends RoleMiddleware
{
    protected string $role = 'admin';
}