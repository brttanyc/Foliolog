<?php
// app/Controllers/AuthController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserRepository;

class AuthController extends Controller
{
    private UserRepository $users;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->users = new UserRepository($config['db']);
    }

    public function showLogin(): void
    {
        $this->render('auth/login');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->render('auth/login', ['error' => 'Email atau password salah.']);
            return;
        }

        Auth::login($user);
        $this->redirect($user['role'] === 'admin' ? 'admin/dashboard' : 'user/dashboard');
    }

    public function showRegister(): void
    {
        $this->render('auth/register');
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $this->render('auth/register', ['error' => 'Lengkapi nama, email valid, dan password minimal 6 karakter.']);
            return;
        }

        if ($this->users->findByEmail($email)) {
            $this->render('auth/register', ['error' => 'Email sudah terdaftar.']);
            return;
        }

        $id = $this->users->createUser($name, $email, $password, 'user');
        Auth::login(['id' => $id, 'name' => $name, 'email' => $email, 'role' => 'user']);
        $this->redirect('user/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('./');
    }
}