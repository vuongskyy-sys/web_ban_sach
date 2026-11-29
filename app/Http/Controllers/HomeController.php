<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::with(['category', 'author'])
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $saleBooks = Book::with(['category', 'author'])
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        $categories = Category::withCount('books')->get();

        return view('home', compact('featuredBooks', 'saleBooks', 'categories'));
    }
}
