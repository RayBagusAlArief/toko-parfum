<?php

namespace App\Http\Controllers;

use App\Models\Product; // Penting untuk menerima model Product dari rute
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Menyimpan ulasan baru ke dalam database.
     */
    public function store(Request $request, Product $product)
    {
        // 1. Validasi input dari form
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5', // Tambahkan min:5 agar ulasan tidak terlalu pendek
        ]);

        // 2. Buat dan simpan ulasan baru yang berelasi dengan produk ini
        $product->reviews()->create([
            'user_id' => Auth::id(), // Ambil ID user yang sedang login
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // 3. Kembalikan user ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }
}