<?php

namespace Haxibiao\Sns;

use Haxibiao\Breeze\Model;

class Query extends Model
{
    protected $fillable = [
        'query',
    ];

    public function getQueryAttribute()
    {
        return str_limit($this->getRawOriginal('query'), 20);
    }
}
