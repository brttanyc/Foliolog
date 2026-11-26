<?php
// app/Core/Controller.php
namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        $data['currentUser'] = Auth::user();
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "View tidak ditemukan.";
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    protected function redirect(string $path): void
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $base = rtrim($scriptDir, '/') . '/';
        $cleanPath = ltrim($path, './');
        header('Location: ' . $base . $cleanPath);
        exit;
    }
}