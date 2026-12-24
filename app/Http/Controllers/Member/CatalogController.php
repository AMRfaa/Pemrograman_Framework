<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $slug) {
                $query->whereHas('category', fn ($query) => $query ->where('slug', $slug));
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('member.catalog', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load('category');

        return view('member.show', compact('book'));
    }
}


