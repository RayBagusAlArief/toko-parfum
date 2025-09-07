<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // Ambil semua produk, urutkan dari yang terbaru, dan tampilkan 12 per halaman
        $products = Product::latest()->paginate(8);

        return view('produk.index', compact('products', 'categories'));
    }
    public function show(Product $product)
    {
        // Eager load relasi kategori dan ulasan (beserta user yang memberi ulasan)
        $product->load('category', 'reviews.user');
        
        return view('produk.show', compact('product'));
    }
    public function byCategory(Category $category)
    {
        $categories = Category::all(); // Tetap ambil semua kategori untuk ditampilkan
        $products = $category->products()->latest()->paginate(12); // Ambil produk dari kategori yang dipilih

        return view('produk.index', compact('products', 'categories', 'category')); // Kirim juga 'category' yang dipilih
    }
}