<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class PlaceController extends Controller
{
    // 1. TAMPILKAN SEMUA TEMPAT
    public function index()
    {
        $places = Place::with('category')->latest()->paginate(10);
        return view('admin.places.index', compact('places'));
    }

    // 2. FORM TAMBAH 
    public function create()
    {
        $categories = Category::all();
        return view('admin.places.create', compact('categories'));
    }

    // 3. SIMPAN DATA 
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048', // Validasi file gambar max 2MB
        ]);

        // Proses Upload Gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('places', 'public');
        }

        Place::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'opening_hours' => $request->opening_hours,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.places.index')->with('success', 'Tempat berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit(Place $place)
    {
        $categories = Category::all();
        return view('admin.places.edit', compact('place', 'categories'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, Place $place)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($place->image) {
                Storage::disk('public')->delete($place->image);
            }
            $data['image'] = $request->file('image')->store('places', 'public');
        }

        $place->update($data);

        return redirect()->route('admin.places.index')->with('success', 'Data tempat berhasil diperbarui!');
    }

    // 6. HAPUS DATA
    public function destroy(Place $place)
    {
        if ($place->image) {
            Storage::disk('public')->delete($place->image);
        }

        $place->delete();
        return redirect()->route('admin.places.index')->with('success', 'Tempat berhasil dihapus!');
    }
}