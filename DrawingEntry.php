<?php
// app/Models/DrawingEntry.php
namespace App\Models;

class DrawingEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string $title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array $meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'drawing', $title, $reflection, $mood, $mediaPath, $meta, $linkedEntryId, $createdAt);
    }

    public function getMediaBadge(): string { return 'Menggambar'; }
    public function getCategoryGroup(): string { return 'create'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Alat' => $this->meta['tools'] ?? null,
            'Tahap' => $this->meta['stage'] ?? null,
        ]);
    }
}