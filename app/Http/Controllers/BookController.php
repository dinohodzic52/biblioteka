<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $books = Book::with('author')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('year', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->get();

        return view('books.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'author_id' => 'required|exists:authors,id',
            'year' => 'nullable|integer',
        ]);

        Book::create([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'year' => $request->year,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je uspješno dodana.');
    }

    public function edit(Book $book)
    {
        $authors = Author::orderBy('name')->get();

        return view('books.edit', compact('book', 'authors'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|min:3',
            'author_id' => 'required|exists:authors,id',
            'year' => 'nullable|integer',
        ]);

        $book->update([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'year' => $request->year,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je uspješno izmijenjena.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je uspješno obrisana.');
    }
}