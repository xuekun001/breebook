<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $cartoons = Book::oldest('id')->paginate(10);
        return $cartoons;
    }

    public function show(Book $book)
    {
        return $book;
    }
}
