<?php
// app/Controllers/UserDashboardController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\EntryRepository;

class UserDashboardController extends Controller
{
    private EntryRepository $repo;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->repo = new EntryRepository($config['db']);
    }

    public function index(): void
    {
        Auth::requireRole('user');
        $user = Auth::user();
        $allowed = ['film', 'book', 'article', 'music', 'photo', 'video', 'drawing'];
        $type = $_GET['type'] ?? null;
        if (!in_array($type, $allowed, true)) {
            $type = null;
        }

        $entries = $this->repo->findByUser((int) $user['id'], $type);
        $counts = $this->repo->countByUserAndType((int) $user['id']);

        $consumeCount = ($counts['film'] ?? 0) + ($counts['book'] ?? 0) + ($counts['article'] ?? 0) + ($counts['music'] ?? 0);
        $createCount = ($counts['photo'] ?? 0) + ($counts['video'] ?? 0) + ($counts['drawing'] ?? 0);

        $this->render('user/dashboard', [
            'user' => $user,
            'entries' => $entries,
            'counts' => $counts,
            'activeType' => $type,
            'consumeCount' => $consumeCount,
            'createCount' => $createCount,
        ]);
    }
}