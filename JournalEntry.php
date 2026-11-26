<?php
namespace App\Models;

abstract class JournalEntry
{
    public ?int $id;
    public int $userId;
    public string $mediaType;
    public string $title;
    public string $reflection;
    public ?string $mood;
    public ?string $mediaPath;
    public array $meta;
    public ?int $linkedEntryId;
    public ?string $createdAt;

    public function __construct(
        ?int $id,
        int $userId,
        string $mediaType,
        string $title,
        string $reflection,
        ?string $mood = null,
        ?string $mediaPath = null,
        array $meta = [],
        ?int $linkedEntryId = null,
        ?string $createdAt = null
    ) {
        $this->id =$id;
        $this->userId =$userId;
        $this->mediaType =$mediaType;
        $this->title =$title;
        $this->reflection =$reflection;
        $this->mood =$mood;
        $this->mediaPath =$mediaPath;
        $this->meta =$meta;
        $this->linkedEntryId =$linkedEntryId;
        $this->createdAt =$createdAt;
    }

    abstract public function getMediaBadge(): string;
    abstract public function getCategoryGroup(): string; // 'consume' atau 'create'
    abstract public function getSpecificDetails(): array;

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'media_type' => $this->mediaType,
            'title' => $this->title,
            'reflection' => $this->reflection,
            'mood' => $this->mood,
            'media_path' => $this->mediaPath,
            'meta_json' => json_encode($this->meta, JSON_UNESCAPED_UNICODE),
            'linked_entry_id' => $this->linkedEntryId,
        ];
    }
}