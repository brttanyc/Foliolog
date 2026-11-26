<?php
namespace App\Models;

use PDO;

class EntryRepository
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['name']};charset=utf8mb4";
        $this->db = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    private function hydrate(array $row): JournalEntry
    {
        $meta = json_decode($row['meta_json'] ?? '{}', true);
        if (!is_array($meta)) {
            $meta = [];
        }

        $args = [
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['title'],
            (string) $row['reflection'],
            $row['mood'],
            $row['media_path'],
            $meta,
            $row['linked_entry_id'] !== null ? (int) $row['linked_entry_id'] : null,
            (string) $row['created_at'],
        ];

        return match ($row['media_type']) {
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

    public function save(JournalEntry $entry): int
    {
        $data = $entry->toArray();
        $stmt = $this->db->prepare(
            "INSERT INTO journal_entries
             (user_id, media_type, title, reflection, mood, media_path, meta_json, linked_entry_id)
             VALUES (:user_id, :media_type, :title, :reflection, :mood, :media_path, :meta_json, :linked_entry_id)"
        );
        $stmt->execute([
            'user_id' => $data['user_id'],
            'media_type' => $data['media_type'],
            'title' => $data['title'],
            'reflection' => $data['reflection'],
            'mood' => $data['mood'],
            'media_path' => $data['media_path'],
            'meta_json' => $data['meta_json'],
            'linked_entry_id' => $data['linked_entry_id'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** @return JournalEntry[] */
    public function findByUser(int $userId, ?string $mediaType = null): array
    {
        if ($mediaType) {
            $stmt = $this->db->prepare(
                "SELECT * FROM journal_entries WHERE user_id = :uid AND media_type = :type ORDER BY created_at DESC, id DESC"
            );
            $stmt->execute(['uid' => $userId, 'type' => $mediaType]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT * FROM journal_entries WHERE user_id = :uid ORDER BY created_at DESC, id DESC"
            );
            $stmt->execute(['uid' => $userId]);
        }

        return array_map(fn(array $r) => $this->hydrate($r), $stmt->fetchAll());
    }

    public function countByUserAndType(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT media_type, COUNT(*) AS total FROM journal_entries WHERE user_id = :uid GROUP BY media_type"
        );
        $stmt->execute(['uid' => $userId]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[$row['media_type']] = (int) $row['total'];
        }
        return $map;
    }

    public function findAllWithAuthor(): array
    {
        $sql = "SELECT je.*, u.name AS author_name, u.email AS author_email
                FROM journal_entries je
                JOIN users u ON je.user_id = u.id
                ORDER BY je.created_at DESC, je.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM journal_entries WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}