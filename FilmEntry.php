<?php
// app/Models/FilmEntry.php
namespace App\Models;

class FilmEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string$title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array$meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'film',$title, $reflection,$mood, $mediaPath,$meta, $linkedEntryId,$createdAt);
    }

    public function getMediaBadge(): string { return 'Film'; }
    public function getCategoryGroup(): string { return 'consume'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Sutradara' => $this->meta['director'] ?? null,
            'Timestamp' => $this->meta['timestamp'] ?? null,
        ]);
    }
}