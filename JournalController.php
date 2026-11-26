<?php
// app/Controllers/JournalController.php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\{
    EntryRepository, FilmEntry, BookEntry, ArticleEntry,
    MusicEntry, PhotoEntry, VideoEntry, DrawingEntry, JournalEntry
};

class JournalController extends Controller
{
    private EntryRepository $repo;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->repo = new EntryRepository($config['db']);
    }

    public function create(): void
    {
        Auth::requireRole('user');
        $user = Auth::user();
        $myEntries = $this->repo->findByUser((int) $user['id']);
        $this->render('journal/create', ['myEntries' => $myEntries]);
    }

    public function store(): void
    {
        Auth::requireRole('user');
        $user = Auth::user();

        $type = $_POST['media_type'] ?? 'article';
        $title = trim($_POST['title'] ?? '');
        $reflection = trim($_POST['reflection'] ?? '');
        $mood = trim($_POST['mood'] ?? '') ?: null;
        $linkedId = !empty($_POST['linked_entry_id']) ? (int) $_POST['linked_entry_id'] : null;

        $rawMeta = is_array($_POST['meta'] ?? null) ? $_POST['meta'] : [];
        $meta = [];
        foreach ($rawMeta as $key => $val) {
            $clean = is_string($val) ? trim($val) : $val;
            if ($clean !== '' && $clean !== null) {
                $meta[$key] = $clean;
            }
        }

        if ($title === '' || $reflection === '') {
            $this->redirect('journal/create');
        }

        $mediaPath = $this->handleUpload($_FILES['media_file'] ?? null);
        $entry = $this->buildEntry((int) $user['id'], $type, $title, $reflection, $mood, $mediaPath, $meta, $linkedId);
        $this->repo->save($entry);

        $this->redirect('user/dashboard');
    }

    private function handleUpload(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }

        $uploadDir = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $filename = uniqid('folio_', true) . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;

        return move_uploaded_file($file['tmp_name'], $dest) ? 'uploads/' . $filename : null;
    }

    private function buildEntry(
        int $userId,
        string $type,
        string $title,
        string $reflection,
        ?string $mood,
        ?string $mediaPath,
        array $meta,
        ?int $linkedId
    ): JournalEntry {
        $args = [null, $userId, $title, $reflection, $mood, $mediaPath, $meta, $linkedId, null];
        return match ($type) {
            'film' => new FilmEntry(...$args),
            'book' => new BookEntry(...$args),
            'article' => new ArticleEntry(...$args),
            'music' => new MusicEntry(...$args),
            'photo' => new PhotoEntry(...$args),
            'video' => new VideoEntry(...$args),
            'drawing' => new DrawingEntry(...$args),
            default => new ArticleEntry(...$args),
        };
    }
}