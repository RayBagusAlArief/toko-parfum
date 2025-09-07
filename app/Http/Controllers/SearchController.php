<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil kata kunci dari input form
        $query = $request->input('query');

        // 2. Lakukan validasi sederhana
        if (!$query) {
            return back();
        }

        // 3. Cari produk di database dimana nama atau deskripsi cocok dengan kata kunci
        $products = Product::where('name', 'LIKE', "%{$query}%")
                            ->orWhere('description', 'LIKE', "%{$query}%")
                            ->paginate(12);

        // 4. Kirim hasil pencarian dan kata kuncinya ke view
        return view('search.index', compact('products', 'query'));
    }
}