<?php
// app/Models/MediaEntries.php
namespace App\Models;

class FilmEntry extends JournalEntry
{
    public function getMediaType(): string { return 'film'; }
    public function getMediaBadge(): string { return 'Film'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Sutradara' => $this->meta['director'] ?? null,
            'Scene / Timestamp' => $this->meta['timestamp'] ?? null,
        ]);
    }
}

class BookEntry extends JournalEntry
{
    public function getMediaType(): string { return 'book'; }
    public function getMediaBadge(): string { return 'Buku'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Penulis' => $this->meta['author'] ?? null,
            'Halaman / Bab' => $this->meta['page'] ?? null,
            'Kutipan' => $this->meta['quote'] ?? null,
        ]);
    }
}

class ArticleEntry extends JournalEntry
{
    public function getMediaType(): string { return 'article'; }
    public function getMediaBadge(): string { return 'Artikel'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Sumber' => $this->meta['source'] ?? null,
            'URL' => $this->meta['url'] ?? null,
        ]);
    }
}

class MusicEntry extends JournalEntry
{
    public function getMediaType(): string { return 'music'; }
    public function getMediaBadge(): string { return 'Lagu'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Artis' => $this->meta['artist'] ?? null,
            'Link' => $this->meta['link'] ?? null,
        ]);
    }
}

class PhotoEntry extends JournalEntry
{
    public function getMediaType(): string { return 'photo'; }
    public function getMediaBadge(): string { return 'Fotografi'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Kamera / Lensa' => $this->meta['gear'] ?? null,
            'Lokasi' => $this->meta['location'] ?? null,
        ]);
    }
}

class VideoEntry extends JournalEntry
{
    public function getMediaType(): string { return 'video'; }
    public function getMediaBadge(): string { return 'Vlog & Videografi'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Format' => $this->meta['format'] ?? null,
            'Link' => $this->meta['url'] ?? null,
        ]);
    }
}

class DrawingEntry extends JournalEntry
{
    public function getMediaType(): string { return 'drawing'; }
    public function getMediaBadge(): string { return 'Menggambar'; }
    public function getSpecificDetails(): array
    {
        return array_filter([
            'Tools' => $this->meta['tools'] ?? null,
            'Tahap' => $this->meta['stage'] ?? null,
        ]);
    }
}