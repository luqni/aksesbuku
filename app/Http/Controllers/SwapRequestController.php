<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SwapRequestController extends Controller
{
    public function index()
    {
        $incomingRequests = \App\Models\SwapRequest::with(['requester', 'requestedUserBook.book', 'offeredUserBook.book'])
            ->where('receiver_id', auth()->id())
            ->latest()
            ->get();

        $outgoingRequests = \App\Models\SwapRequest::with(['receiver', 'requestedUserBook.book', 'offeredUserBook.book'])
            ->where('requester_id', auth()->id())
            ->latest()
            ->get();

        return view('swaps.index', compact('incomingRequests', 'outgoingRequests'));
    }

    public function create(\App\Models\UserBook $targetBook)
    {
        // Prevent swapping with yourself
        if ($targetBook->user_id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot swap with yourself.');
        }

        // Get my available books
        $myBooks = \App\Models\UserBook::with('book')
            ->where('user_id', auth()->id())
            ->where('status', 'available')
            ->where('is_barterable', true)
            ->get();

        return view('swaps.create', compact('targetBook', 'myBooks'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'target_book_id' => 'required|exists:user_books,id',
            'offered_book_id' => 'required|exists:user_books,id',
        ]);

        $targetBook = \App\Models\UserBook::findOrFail($validated['target_book_id']);
        $offeredBook = \App\Models\UserBook::findOrFail($validated['offered_book_id']);

        // Validation
        if ($offeredBook->user_id !== auth()->id()) {
            abort(403);
        }

        // Create Swap Request
        \App\Models\SwapRequest::create([
            'requester_id' => auth()->id(),
            'receiver_id' => $targetBook->user_id,
            'offered_user_book_id' => $offeredBook->id,
            'requested_user_book_id' => $targetBook->id,
            'status' => 'pending',
        ]);

        // Update book statuses
        $offeredBook->update(['status' => 'pending_swap']);
        $targetBook->update(['status' => 'pending_swap']);

        return redirect()->route('dashboard')->with('success', 'Swap request sent!');
    }
}
