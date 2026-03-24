<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cartoon;

class CartoonController extends Controller
{
    public function index()
    {
        $cartoons = Cartoon::oldest('id')->paginate(10);
        return $cartoons;
    }

    public function show(Cartoon $cartoon)
    {
        return $cartoon;
    }
}
