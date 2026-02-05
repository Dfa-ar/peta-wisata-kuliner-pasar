<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // Fungsi Toggle (Simpan/Hapus)
    public function toggle($place_id)
    {
        $user = Auth::user();
        
        $favorite = Favorite::where('user_id', $user->id)
                            ->where('place_id', $place_id)
                            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari favorit']);
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'place_id' => $place_id
            ]);
            return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke favorit']);
        }
    }
}