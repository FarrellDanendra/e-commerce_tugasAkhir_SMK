<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Product;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Menampilkan semua kategori
    // Halaman User
    public function userIndex(Request $request)
    {
        $categories = Kategori::all();
        $products = Product::when($request->kategori_id, function ($query) use ($request) {
            return $query->where('kategori_id', $request->kategori_id);
        })->when($request->search, function ($query) use ($request) {
            return $query->where('name', 'like', '%' . $request->search . '%');
        })->get();

        return view('user.category.index', compact('categories', 'products'));
    }


    // Halaman Admin
    public function index()
    {
        $kategori = Kategori::all(); // Ambil semua data kategori
        return view('admin.kategori.index', compact('kategori')); // Kirim variabel ke view
    }


    // Menampilkan form untuk membuat kategori baru
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru ke dalam database
    public function store(Request $request)
    {
        // Validasi untuk name
        $request->validate([
            'name' => 'required|string|max:255', // Validasi untuk name
        ]);

        // Menyimpan kategori ke dalam database
        Kategori::create($request->only('name'));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori created successfully.');
    }

    // Menampilkan form untuk mengedit kategori yang sudah ada
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    // Mengupdate kategori yang sudah ada
    public function update(Request $request, $id)
    {
        // Validasi untuk name
        $request->validate([
            'name' => 'required|string|max:255', // Validasi untuk name
        ]);

        // Menemukan kategori berdasarkan ID dan melakukan update
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->only('name'));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori updated successfully.');
    }

    // Menghapus kategori dari database
    public function destroy($id)
    {
        // Menemukan kategori berdasarkan ID dan menghapusnya
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori deleted successfully.');
    }
}
