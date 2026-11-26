<?php
// app/Models/BookEntry.php
namespace App\Models;

class BookEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string$title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array$meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'book',$title, $reflection,$mood, $mediaPath,$meta, $linkedEntryId,$createdAt);
    }

    public function getMediaBadge(): string { return 'Buku'; }
    public function getCategoryGroup(): string { return 'consume'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Penulis' => $this->meta['author'] ?? null,
            'Halaman' => $this->meta['page'] ?? null,
            'Kutipan' => $this->meta['quote'] ?? null,
        ]);
    }
}