<?php
// app/Models/ArticleEntry.php
namespace App\Models;

class ArticleEntry extends JournalEntry
{
    public function __construct(?int $id, int $userId, string$title, string $reflection, ?string $mood = null, ?string $mediaPath = null, array$meta = [], ?int $linkedEntryId = null, ?string $createdAt = null)
    {
        parent::__construct($id, $userId, 'article',$title, $reflection,$mood, $mediaPath,$meta, $linkedEntryId,$createdAt);
    }

    public function getMediaBadge(): string { return 'Artikel'; }
    public function getCategoryGroup(): string { return 'consume'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Sumber' => $this->meta['source'] ?? null,
            'Tautan' => $this->meta['url'] ?? null,
        ]);
    }
}