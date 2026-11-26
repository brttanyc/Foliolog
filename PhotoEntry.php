<?php
// app/Models/PhotoEntry.php
namespace App\Models;

class PhotoEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string $title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array $meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'photo', $title, $reflection, $mood, $mediaPath, $meta, $linkedEntryId, $createdAt);
    }

    public function getMediaBadge(): string { return 'Fotografi'; }
    public function getCategoryGroup(): string { return 'create'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Perangkat' => $this->meta['gear'] ?? null,
            'Lokasi' => $this->meta['location'] ?? null,
        ]);
    }
}