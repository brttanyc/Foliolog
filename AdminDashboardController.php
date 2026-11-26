<?php
// app/Controllers/AdminDashboardController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\EntryRepository;
use App\Models\UserRepository;

class AdminDashboardController extends Controller
{
    private EntryRepository $entries;
    private UserRepository $users;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->entries = new EntryRepository($config['db']);
        $this->users = new UserRepository($config['db']);
    }

    public function index(): void
    {
        Auth::requireRole('admin');
        $this->render('admin/dashboard', [
            'users' => $this->users->findAll(),
            'entries' => $this->entries->findAllWithAuthor(),
        ]);
    }

    public function deleteEntry(): void
    {
        Auth::requireRole('admin');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->entries->deleteById($id);
        }
        $this->redirect('admin/dashboard');
    }
}