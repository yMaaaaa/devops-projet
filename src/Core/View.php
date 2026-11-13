<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Moteur de rendu : injecte les données dans un template PHP du dossier views/
 * puis l'insère dans le layout.
 */
final class View
{
    private static string $viewsPath;

    public static function setPath(string $path): void
    {
        self::$viewsPath = rtrim($path, '/\\');
    }

    /** Rend une vue complète, encapsulée dans le layout. */
    public static function render(string $view, array $data = [], string $layout = 'layout/main'): void
    {
        $content = self::capture($view, $data);
        echo self::capture($layout, $data + ['content' => $content]);
    }

    /** Rend un fragment réutilisable (à appeler depuis une vue). */
    public static function partial(string $view, array $data = []): string
    {
        return self::capture($view, $data);
    }

    private static function capture(string $view, array $data): string
    {
        $file = self::$viewsPath . '/' . $view . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Vue introuvable : {$view}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return (string) ob_get_clean();
    }
}
