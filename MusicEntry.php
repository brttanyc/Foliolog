<?php
// app/Models/MusicEntry.php
namespace App\Models;

class MusicEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string $title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array $meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'music', $title, $reflection, $mood, $mediaPath, $meta, $linkedEntryId, $createdAt);
    }

    public function getMediaBadge(): string { return 'Lagu'; }
    public function getCategoryGroup(): string { return 'consume'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Artis' => $this->meta['artist'] ?? null,
            'Tautan' => $this->meta['link'] ?? null,
        ]);
    }
}