<?php 

namespace App\Middleware;

use flight\Engine;

class AuthMiddleware {

    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params) : void {
        $user = $this->app->session()->get('user');
        if (!$user){
            $this->app->redirect('/');
            exit;
        }
    }

}