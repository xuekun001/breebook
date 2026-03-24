<?php

namespace Haxibiao\Sns\Http\Controllers;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('follow.index');
    }
}
