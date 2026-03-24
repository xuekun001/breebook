<?php

namespace App\Models;

use Haxibiao\Breeze\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class Cartoon extends Model
{
    use HasFactory;
    use Searchable;

    protected $casts = [
        'data' => 'array',
    ];

    public function searchableAs()
    {
        return config('scout.meilisearch.index') . '_cartoon';
    }

    public function toSearchableArray()
    {
        $cartoon = $this;
        return [
            'id'           => $cartoon->id,
            'name'         => $cartoon->name,
            'cover'        => $cartoon->cover,
            'author'       => $cartoon->author,
            'introduction' => $cartoon->introduction,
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
        $chapters = data_get($this->data, 'chapters', []);
        $chapter  = array_last($chapters);
        return data_get($chapter, 'title', '...');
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
