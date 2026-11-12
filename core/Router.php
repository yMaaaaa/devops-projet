<?php
// core/Router.php
// Fait le lien entre (méthode HTTP + URL) et (contrôleur + action).

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private ?array $notFound = null;

    /**
     * Enregistre une route : ex. add('GET', '/posts', PostController::class, 'index')
     */
    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => $method,
            'path'       => $path,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    /**
     * Action appelée quand aucune route ne correspond (page 404).
     */
    public function setNotFound(string $controller, string $action): void
    {
        $this->notFound = ['controller' => $controller, 'action' => $action];
    }

    /**
     * Analyse la requête courante et exécute l'action correspondante.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = $this->currentPath();

        foreach ($this->routes as $route) {
            // Transforme /posts/{id} en regex
            $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $controllerClass = $route['controller'];
                $controller = new $controllerClass();
                call_user_func_array([$controller, $route['action']], $params);
                return;
            }
        }

        http_response_code(404);
        if ($this->notFound !== null) {
            $controller = new $this->notFound['controller']();
            $controller->{$this->notFound['action']}();
            return;
        }

        echo '404 - Page non trouvée';
    }

    /**
     * Chemin demandé, sans le dossier de l'application.
     * Ex. /public/posts => /posts ; /public/index.php => /
     */
    private function currentPath(): string
    {
        $uri    = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base   = basePath();

        if ($script !== '' && str_starts_with($uri, $script)) {
            $uri = substr($uri, strlen($script));
        } elseif ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }

        return '/' . trim($uri, '/');
    }
}
