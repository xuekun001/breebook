<?php

namespace Haxibiao\Breeze;

use Illuminate\Database\Eloquent\Model;

class BadWord extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::observe(\Haxibiao\Breeze\Observers\BadWordObserver::class);
    }

    protected $fillable = [
        'word',
    ];
}
