<?php

namespace Haxibiao\Sns\Http\Controllers;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('notification.index');
    }
}
