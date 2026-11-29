<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'author']);

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('title', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('author', function ($authorQuery) use ($keyword) {
                        $authorQuery->where('name', 'LIKE', '%' . $keyword . '%');
                    });
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', $request->category);
            });
        }

        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        $books = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::all();
        $authors = Author::all();

        return view('books.index', compact('books', 'categories', 'authors'));
    }

    public function show(string $slug)
    {
        $book = Book::with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedBooks = Book::with(['category', 'author'])
            ->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }
}
