    <?php

    namespace App\Middleware;

    use flight\Engine;

    abstract class RoleMiddleware
    {
        protected string $role;
        private Engine $app;

        public function __construct(Engine $app){
            $this->app = $app;
        }


        public function before(array $params): void {
            $user = $_SESSION['utilisateur'] ?? null;
            if (
                !$user || !isset($user['role']) || strtolower($user['role']) !== strtolower($this->role)
            ) {
                $this->app->render('errors/unauthorized'); // page qui affiche qu'on n'a pas acces a la route
            }
        }
    }
