<?php

namespace App\Middleware;

class EmployeMiddleware extends RoleMiddleware
{
    protected string $role = 'employe';
}