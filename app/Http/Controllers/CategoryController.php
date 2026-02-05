<?php

namespace App\Http\Controllers;

use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Str; 

class CategoryController extends Controller
{
    // 1. MENAMPILKAN DAFTAR KATEGORI (READ)
    public function index()
    {
        $categories = \App\Models\Category::paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    // 2. MENAMPILKAN FORM TAMBAH (CREATE)
    public function create()
    {
        return view('admin.categories.create');
    }

    // 3. MENYIMPAN DATA BARU (STORE)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        // Simpan ke database
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 4. MENAMPILKAN FORM EDIT (EDIT)
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 5. MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // 6. MENGHAPUS DATA (DESTROY)
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}