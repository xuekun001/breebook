<?php

namespace App\Models;

use App\Models\Cartoon;
use Haxibiao\Breeze\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartoonRecommend extends Model
{
    use HasFactory;
    
    protected $table = "cartoon_recommend";
    
    public function cartoon()
    {
        return $this->belongsTo(Cartoon::class);
    }
}
