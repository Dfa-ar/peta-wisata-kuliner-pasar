<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place; 
use App\Models\Favorite;
use App\Models\Category;
use App\Models\Review;

class TouristController extends Controller
{
    public function index()
    {
        $places = \App\Models\Place::with(['category', 'activeEvents'])->get();

        $categories = \App\Models\Category::all();

        $recommendations = \App\Models\Place::with('category')
                                    ->inRandomOrder()
                                    ->limit(3)  
                                    ->get();

        $myFavorites = [];
        if (auth()->check()) {
            $myFavorites = \App\Models\Favorite::where('user_id', auth()->id())
                                        ->pluck('place_id')
                                        ->toArray();
        }

        return view('tourist.index', compact('places', 'categories', 'recommendations', 'myFavorites'));
    }

    public function show(\App\Models\Place $place)
    {
        $place->load(['category', 'reviews.user', 'activeEvents']); 
        
        return view('tourist.show', compact('place'));
    }

    public function storeReview(Request $request, $place_id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500'
        ]);

        $existingReview = \App\Models\Review::where('user_id', auth()->id())
                                    ->where('place_id', $place_id)->first();
                                    
        if($existingReview) {
            return back()->withErrors(['msg' => 'Anda sudah memberikan ulasan untuk tempat ini.']);
        }

        \App\Models\Review::create([
            'user_id' => auth()->id(),
            'place_id' => $place_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
    public function deleteReview($id)
    {
    $review = \App\Models\Review::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    $review->delete();

    return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}