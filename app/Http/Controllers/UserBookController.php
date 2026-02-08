<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookController extends Controller
{
    public function index()
    {
        $books = \App\Models\UserBook::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('bookshelf.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookshelf.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|max:13',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'condition' => 'required|in:new,like_new,good,fair,poor',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // Only single image for MVP simplification
        ]);

        // Find or create global book
        $book = \App\Models\Book::firstOrCreate(
            ['isbn' => $validated['isbn']],
            [
                'title' => $validated['title'],
                'author' => $validated['author'],
                'slug' => \Illuminate\Support\Str::slug($validated['title'] . '-' . $validated['isbn']),
                // Basic cover placeholder if not from API
                'cover_url' => 'https://covers.openlibrary.org/b/isbn/' . $validated['isbn'] . '-L.jpg' 
            ]
        );

        // Handle user upload image if any
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('book-images', 'public');
        }

        // Create user copy
        \App\Models\UserBook::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'condition' => $validated['condition'],
            'description' => $validated['description'],
            'images' => $imagePath ? [$imagePath] : null,
            'status' => 'available',
            'is_barterable' => true,
        ]);

        return redirect()->route('bookshelf.index')->with('success', 'Book added to your shelf!');
    }
}
