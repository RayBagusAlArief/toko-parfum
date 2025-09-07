<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <-- TAMBAHKAN INI

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama.
     */
    public function index()
    {
        // 1. Ambil 8 produk terbaru dari database
        $products = Product::latest()->take(4)->get();

        // 2. Kirim data tersebut ke view 'welcome'
        return view('welcome', compact('products'));
    }
}