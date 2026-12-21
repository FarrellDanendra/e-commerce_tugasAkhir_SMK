<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Comment;
use App\Models\Kategori;

use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Tampilkan semua produk
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    // Tampilkan form untuk membuat produk baru
    public function create()
    {
        $categories = Kategori::all();
        return view('admin.products.create', compact('categories'));
    }

    // Simpan produk baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->kategori_id = $request->kategori_id;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }



    // Tampilkan detail produk
    public function show($id)
    {
        $product = Product::with('comments.user')->findOrFail($id);
        return view('user.products.show', compact('product'));
    }

    // Tampilkan form untuk mengedit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Kategori::all(); // Ambil semua kategori
        return view('admin.products.edit', compact('product', 'categories'));
    }



    // Update produk di database
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->kategori_id = $request->kategori_id;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        // Update gambar
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'rating' => 'nullable|integer|min:1|max:5',
            'message' => 'nullable|string',
            'media' => 'nullable|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480',
        ]);

        if (!$request->rating && !$request->message && !$request->hasFile('media')) {
            return redirect()->back()->with('error', 'Harap isi setidaknya satu dari rating, komentar, atau media.');
        }

        $comment = new Comment();
        $comment->product_id = $id;
        $comment->user_id = auth()->id();
        $comment->message = $request->message;
        $comment->rating = $request->rating;

        if ($request->hasFile('media')) {
            $comment->media = $request->file('media')->store('comments', 'public');
        }

        $comment->save();

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }


    // Hapus produk dari database
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
    public function home()
    {
        $products = Product::latest()->get();
        return view('user.products.index', compact('products'));
    }
    public function view(Request $request)
    {
        // Ambil input pencarian dari request
        $search = $request->input('search');

        // Query produk dengan filter pencarian jika ada
        $products = Product::when($search, function ($query) use ($search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })->latest()->get();  // Urutkan produk terbaru setelah pencarian

        return view('user.products.index', compact('products'));
    }

}
