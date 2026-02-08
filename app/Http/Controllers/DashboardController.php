<?php

namespace App\Http\Controllers;

use App\Models\UserBook;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $feed = UserBook::with(['user', 'book'])->latest()->paginate(10);

        if ($request->ajax()) {
            return view('components.feed-chunk', compact('feed'))->render();
        }

        return view('dashboard', compact('feed'));
    }
}
