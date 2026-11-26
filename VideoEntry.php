<?php
// app/Models/VideoEntry.php
namespace App\Models;

class VideoEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string $title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array $meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'video', $title, $reflection, $mood, $mediaPath, $meta, $linkedEntryId, $createdAt);
    }

    public function getMediaBadge(): string { return 'Vlog & Videografi'; }
    public function getCategoryGroup(): string { return 'create'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Format' => $this->meta['format'] ?? null,
            'Tautan' => $this->meta['url'] ?? null,
        ]);
    }
}