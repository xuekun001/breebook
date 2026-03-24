<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Book extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['source', 'source_key'];

    protected $casts = [
        'data' => 'array',
    ];

    public function searchableAs()
    {
        return config('scout.meilisearch.index') . '_book';
    }

    public function toSearchableArray()
    {
        $book = $this;
        return [
            'id'           => $book->id,
            'name'         => $book->name,
            'cover'        => $book->cover,
            'author'       => $book->author,
            'introduction' => $book->introduction,
        ];
    }

    public function getCoverAttribute()
    {
        $cover      = $this->getRawOriginal('cover');
        $cover_path = parse_url($cover, PHP_URL_PATH);
        $cover_path = cdn_path($cover_path);
        return cdnimg($cover_path);
    }

    public function getLastChapterAttribute()
    {
        $chapters = $this->data['chapters'];
        $index    = count($chapters) - 1;
        if ($index >= 0) {
            return $chapters[$index]['title'];
        }
    }

    public function getTypeArrayAttribute()
    {
        $type = $this->type;
        $type = str_replace('｜', ',', $type);
        $type = str_replace('/', ',', $type);
        $type = explode(',', $type);
        return $type;
    }
}
