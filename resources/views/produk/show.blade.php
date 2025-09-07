@extends('layouts.public')

@section('title', $product->name)

@section('content')
<div class="container mx-auto px-6 py-12">
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        <div>
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg shadow-lg">
        </div>

        <div>
            <h1 class="text-4xl font-bold font-playfair mb-2">{{ $product->name }}</h1>
            <div class="flex items-center mb-4">
                <span class="text-yellow-500 text-lg">★★★★★</span>
                <span class="ml-2 text-gray-600">({{ $product->reviews->count() }} Ulasan)</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="text-gray-600 mb-6">Kategori: <a href="#" class="text-indigo-600">{{ $product->category->name }}</a></p>

            <button id="pesan-wa" class="w-full bg-green-500 text-white font-bold py-3 px-6 rounded-full hover:bg-green-600 transition duration-300 flex items-center justify-center text-lg">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 12c0 1.75.45 3.49 1.32 5l-1.4 5.02 5.13-1.36c1.45.81 3.09 1.24 4.76 1.24h.01c5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zM9.53 8.3c.27-.13.59-.22.92-.25.33-.03.66 0 .99.04.33.04.66.11.97.22.31.1.6.26.86.46.26.2.5.45.69.73.19.28.33.6.42.94.09.34.13.7.13 1.07 0 .37-.05.74-.14 1.11-.1.37-.25.72-.45 1.06-.2.34-.45.66-.75.95-.3.29-.65.54-1.04.75-.39.21-.82.38-1.28.49-.46.12-.95.18-1.46.18h-.1c-.51 0-1.02-.06-1.52-.19-.5-.13-1-.32-1.46-.57-.46-.25-.89-.55-1.28-.9-.39-.35-.73-.75-1.02-1.2-.29-.45-.51-.94-.67-1.46-.16-.52-.24-1.06-.24-1.61 0-.55.08-1.09.24-1.61s.39-1 .67-1.46c.28-.46.62-.86 1.02-1.2s.82-.64 1.28-.9c.46-.26.96-.45 1.46-.58.5-.13 1.01-.19 1.52-.19h.09z"/></svg>
                Pesan Via WhatsApp
            </button>

            <div class="mt-8">
                <h3 class="text-xl font-bold border-b pb-2 mb-4">Deskripsi Produk</h3>
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="mt-16">
        <h2 class="text-3xl font-bold font-playfair mb-8 border-b pb-4">Rating & Ulasan Produk</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Kolom Kiri: Rata-rata & Summary --}}
            <div>
                <h3 class="text-xl font-semibold mb-4">Ulasan Pelanggan</h3>
                {{-- Disini bisa ditambahkan logika untuk menghitung rata-rata rating jika perlu --}}
                {{-- ... --}}
            </div>

            {{-- Kolom Kanan: Daftar Ulasan --}}
            <div class="md:col-span-2">
                @forelse ($product->reviews as $review)
                    <div class="border-b py-4">
                        <div class="flex items-center mb-2">
                            <span class="font-bold mr-3">{{ $review->user->name }}</span>
                            <span class="text-yellow-500">
                                @for ($i = 0; $i < $review->rating; $i++) ★ @endfor
                            </span>
                        </div>
                        <p class="text-gray-600">{{ $review->comment }}</p>
                        <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-12">
        <h3 class="text-2xl font-bold font-playfair mb-6">Bagikan Ulasan Anda</h3>
        @auth
            {{-- Form untuk user yang sudah login --}}
            <form action="{{ route('reviews.store', $product->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
                @csrf
                <div class="mb-4">
                    <label for="rating" class="block font-semibold mb-2">Rating Anda</label>
                    <select name="rating" id="rating" class="w-full border-gray-300 rounded-lg p-2">
                        <option value="5">5 Bintang</option>
                        <option value="4">4 Bintang</option>
                        <option value="3">3 Bintang</option>
                        <option value="2">2 Bintang</option>
                        <option value="1">1 Bintang</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="comment" class="block font-semibold mb-2">Ulasan Anda</셔>
                    <textarea name="comment" id="comment" rows="4" class="w-full border-gray-300 rounded-lg p-2" placeholder="Tulis pengalaman Anda tentang produk ini..."></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded-full hover:bg-blue-700">Kirim Ulasan</button>
            </form>
        @endauth
        @guest
            {{-- Pesan untuk user yang belum login --}}
            <div class="bg-gray-100 p-6 rounded-lg text-center">
                <p>Anda harus <a href="{{ route('login') }}" class="text-blue-600 font-semibold">login</a> untuk memberikan ulasan.</p>
            </div>
        @endguest
    </div>
</div>

{{-- Script untuk Tombol WhatsApp --}}
<script>
document.getElementById('pesan-wa').addEventListener('click', function() {
    let productName = "{{ $product->name }}";
    let productPrice = "Rp {{ number_format($product->price, 0, ',', '.') }}";
    let productUrl = "{{ url()->current() }}";

    // Ganti dengan nomor WhatsApp Anda (format 62, bukan 0)
    let phoneNumber = "6282170337983";

    let message = `Halo, saya tertarik dengan produk ini:\n\n*Nama Produk:* ${productName}\n*Harga:* ${productPrice}\n*Link:* ${productUrl}\n\nApakah masih tersedia?`;

    let encodedMessage = encodeURIComponent(message);
    let waUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}`;

    window.open(waUrl, '_blank');
});
</script>
@endsection