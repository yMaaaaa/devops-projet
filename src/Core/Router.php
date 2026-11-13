<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Routeur : associe une méthode HTTP + un chemin à une action de contrôleur.
 */
final class Router
{
    /** @var array<string, list<array{0:string, 1:array{0:class-string, 1:string}}>> */
    private array $routes = [];

    public function __construct(private readonly string $basePath = '')
    {
    }

    /** @param array{0:class-string, 1:string} $handler */
    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /** @param array{0:class-string, 1:string} $handler */
    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalize((string) parse_url($uri, PHP_URL_PATH));

        if ($this->basePath !== '' && str_starts_with($path, $this->basePath)) {
            $path = $this->normalize(substr($path, strlen($this->basePath)));
        }

        foreach ($this->routes[$method] ?? [] as [$pattern, $handler]) {
            if (preg_match($pattern, $path, $matches) === 1) {
                // Ne garder que les paramètres nommés ({id} => 'id')
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$controllerClass, $action] = $handler;

                (new $controllerClass())->$action(...$params);
                return;
            }
        }

        http_response_code(404);
        View::render('errors/error', [
            'title'   => 'Page introuvable',
            'code'    => 404,
            'message' => "La page demandée n'existe pas.",
            'navBar'  => NavBar::data(),
        ]);
    }

    /** @param array{0:class-string, 1:string} $handler */
    private function add(string $method, string $path, array $handler): void
    {
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $this->normalize($path));
        $this->routes[$method][] = ['#^' . $regex . '$#', $handler];
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '' ? '/' : $path;
    }
}
