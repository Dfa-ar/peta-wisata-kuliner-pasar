<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;

class ProfileController extends Controller
{
    public function index()
    {
    $user = auth()->user();
    
    $reviews = \App\Models\Review::with('place')
                ->where('user_id', $user->id)
                ->latest()
                ->get();

    $favorites = $user->favorites; 

    return view('profile.index', compact('user', 'reviews', 'favorites'));
    }
}