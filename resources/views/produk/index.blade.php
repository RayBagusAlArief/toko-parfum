@extends('layouts.public')

@section('title', isset($category) ? $category->name : 'Semua Produk')

@section('content')
    <div class="container mx-auto px-6 py-12">
        @isset($category)
            <h1 class="text-4xl font-bold text-center mb-2 font-playfair">Kategori: {{ $category->name }}</h1>
        @else
            <h1 class="text-4xl font-bold text-center mb-2 font-playfair">Koleksi Parfum</h1>
        @endisset
        <p class="text-center text-gray-600 mb-12">Temukan wewangian yang mewakili diri Anda.</p>
        <div class="text-center mb-12">
            <a href="{{ route('produk.index') }}" class="inline-block bg-white border border-gray-300 text-gray-700 py-2 px-4 rounded-full hover:bg-gray-100 mx-1 my-1">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('produk.by_category', $cat->slug) }}" class="inline-block bg-white border border-gray-300 text-gray-700 py-2 px-4 rounded-full hover:bg-gray-100 mx-1 my-1">{{ $cat->name }}</a>
            @endforeach
        </div>
        {{-- Product Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 ease-in-out">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                    <div class="p-6 text-center">
                        <h3 class="font-semibold text-xl mb-2">{{ $product->name }}</h3>
                        <div class="flex justify-center items-center mb-4">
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
                <p class="text-center col-span-full text-gray-600">Belum ada produk untuk ditampilkan.</p>
            @endforelse {{-- <-- INI BAGIAN YANG DIPERBAIKI --}}
        </div>

        {{-- Pagination Links --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
@endsection