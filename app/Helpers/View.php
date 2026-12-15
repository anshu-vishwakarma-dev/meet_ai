<?php

declare(strict_types=1);

namespace App\Helpers;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/workspace'): void
    {
        $viewFile = base_path('resources/views/' . str_replace('.', '/', $view) . '.php');
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$viewFile}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = base_path('resources/views/' . str_replace('.', '/', $layout) . '.php');
        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout not found: {$layoutFile}");
        }

        require $layoutFile;
    }

    public static function partial(string $partial, array $data = []): void
    {
        $partialFile = base_path('resources/views/' . str_replace('.', '/', $partial) . '.php');
        if (!is_file($partialFile)) {
            throw new \RuntimeException("Partial not found: {$partialFile}");
        }
        extract($data, EXTR_SKIP);
        require $partialFile;
    }
}
