@extends('layouts.public')

@section('title', 'Homepage')

@section('content')
    {{-- Hero Section --}}
    <section class="relative h-[60vh] bg-cover bg-center flex items-center justify-center text-white" style="background-image: url('{{ asset('images/hero-background.jpeg') }}')">
        <div class="absolute inset-0 bg-black opacity-30"></div> {{-- Overlay hitam --}}
        <div class="relative z-10 text-center">
            {{-- Gambar parfum di Figma sepertinya adalah bagian dari background image.
                Jika ingin terpisah, bisa ditambahkan img tag di sini.
                Untuk sekarang kita pakai background image agar lebih mudah. --}}
            <a href="{{ route('produk.index') }}" class="bg-white text-gray-800 font-semibold py-3 px-8 rounded-full hover:bg-gray-200 transition duration-300">
                Lihat Semua Produk
            </a>
        </div>
    </section>

    {{-- About Section --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 text-center max-w-3xl">
            <h2 class="text-3xl font-bold mb-4 font-playfair">TamanSurga Parfum</h2>
            <p class="text-gray-700 leading-relaxed">
                Tamansurga Parfum sebagai pelopor berkembangnya fashion pada khususnya wewangian atau parfum sudah berdiri sejak tahun 2021, menilai bahwa parfum kini semakin diminati dan diterima dikalangan remaja, dewasa dan eksekutif. Maka dari itu melalui Tamansurga Parfum kami berikan solusi hebat dan hemat untuk berbelanja parfum
            </p>
        </div>
    </section>

    {{-- Product Grid Section --}}
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 font-playfair">Product</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse ($products as $product)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 ease-in-out">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                        <div class="p-6 text-center">
                            <h3 class="font-semibold text-xl mb-2">{{ $product->name }}</h3>
                            <div class="flex justify-center items-center mb-4">
                                {{-- Placeholder untuk rating bintang --}}
                                <span class="text-yellow-500 text-lg">★★★★★</span>
                            </div>
                            <p class="text-gray-700 text-2xl font-bold mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <div class="flex justify-center space-x-4">
                                <a href="#" class="bg-green-500 text-white py-2 px-6 rounded-full hover:bg-green-600 transition duration-300 pesan-wa-btn"
                                    data-product-name="{{ $product->name }}"
                                    data-product-price="Rp {{ number_format($product->price, 0, ',', '.') }}"
                                    data-product-url="{{ route('produk.show', $product->slug) }}">Pesan WA</a>
                                <a href="{{ route('produk.show', $product->slug) }}" class="border border-gray-300 text-gray-700 py-2 px-6 rounded-full hover:bg-gray-100 transition duration-300">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center col-span-full text-gray-600">Belum ada produk untuk ditampilkan saat ini.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection