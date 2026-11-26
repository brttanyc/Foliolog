<?php
declare(strict_types=1);

// 1. Muat file .env jika tersedia (fallback ke config/config.php)
$envFile = __DIR__ . '/../.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\n\r\0\x0B\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

$appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'development';
$isDebug = in_array(strtolower((string) $appEnv), ['local', 'dev', 'development'], true);

ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));

// 2. Autoloader PSR-4 sederhana untuk namespace App\
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/../app/' . $relative . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// 3. Handler exception global bernuansa vintage agar tidak blank putih
set_exception_handler(function (Throwable $e) use ($isDebug): void {
    http_response_code(500);
    $title = 'Terjadi Gangguan pada FolioLog';
    $detail = $isDebug
        ? htmlspecialchars($e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')', ENT_QUOTES, 'UTF-8')
        : 'Mesin arsip sedang mengalami kendala teknis. Silakan muat ulang halaman atau periksa koneksi database.';

    echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{$title}</title>
  <style>
    body {
      margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px;
      background: #f6efe2; color: #241d18; font-family: system-ui, -apple-system, sans-serif;
    }
    .box {
      max-width: 520px; background: #fffdf8; border: 1px solid #d5c5aa;
      border-radius: 16px; padding: 28px; box-shadow: 0 12px 28px rgba(36, 29, 24, 0.08);
    }
    h1 { margin: 0 0 10px; font-family: Georgia, serif; font-size: 1.4rem; color: #c4512d; }
    p { margin: 0 0 18px; color: #6f6256; line-height: 1.6; font-size: 0.92rem; }
    code { display: block; background: #fbf3e4; padding: 10px 12px; border-radius: 8px; margin-bottom: 18px; font-size: 0.8rem; word-break: break-word; }
    a {
      display: inline-block; padding: 9px 16px; border-radius: 10px; background: #c4512d;
      color: #fffdf8; text-decoration: none; font-weight: 600; font-size: 0.88rem;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>{$title}</h1>
    <p>Halaman tidak dapat diproses saat ini.</p>
    <code>{$detail}</code>
    <a href="./">Kembali ke Beranda</a>
  </div>
</body>
</html>
HTML;
    exit;
});

use App\Core\Router;
use App\Controllers\{
    HomeController,
    AuthController,
    UserDashboardController,
    AdminDashboardController,
    JournalController
};

// 4. Registrasi route aplikasi
$router = new Router();

// Publik & Autentikasi
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->post('/logout', [AuthController::class, 'logout']);

// Area Kreator / User
$router->get('/user/dashboard', [UserDashboardController::class, 'index']);
$router->get('/journal/create', [JournalController::class, 'create']);
$router->post('/journal/store', [JournalController::class, 'store']);

// Area Moderator / Admin
$router->get('/admin/dashboard', [AdminDashboardController::class, 'index']);
$router->post('/admin/entry/delete', [AdminDashboardController::class, 'deleteEntry']);

// 5. Jalankan dispatcher
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);