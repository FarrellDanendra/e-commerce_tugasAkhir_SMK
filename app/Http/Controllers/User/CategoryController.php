<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Kategori::all();
        return view('user.category.index', compact('categories')); // Daftar kategori
    }

    public function show($kategori)
    {
        $category = Kategori::where('name', $kategori)->firstOrFail();
        $products = Product::where('kategori_id', $category->id)->get();
        return view('user.categories.show', compact('category', 'products')); // Produk per kategori
    }
    public function showCategory($kategori)
    {
        // Ambil kategori berdasarkan slug atau ID
        $category = Kategori::where('slug', $kategori)->firstOrFail();

        // Ambil produk yang sesuai dengan kategori
        $products = $category->products()->get();

        // Kirim kategori dan produk ke view
        return view('category.index', compact('category', 'products'));
    }
}
