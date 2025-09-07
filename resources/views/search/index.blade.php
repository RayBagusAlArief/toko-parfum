@extends('layouts.public')

@section('title', 'Hasil Pencarian')

@section('content')
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-center mb-2 font-playfair">
            Hasil Pencarian untuk: <span class="text-indigo-600">"{{ $query }}"</span>
        </h1>
        <p class="text-center text-gray-600 mb-12">{{ $products->total() }} produk ditemukan</p>

        {{-- Product Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
                {{-- Product Card --}}
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300 ease-in-out">
                    <a href="{{ route('produk.show', $product->slug) }}">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                        <div class="p-6 text-center">
                            <h3 class="font-semibold text-xl mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-700 text-2xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <h2 class="text-2xl font-semibold mb-2">Maaf, produk tidak ditemukan.</h2>
                    <p class="text-gray-600">Coba gunakan kata kunci lain yang lebih umum.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination Links --}}
        <div class="mt-12">
            {{-- Catatan: appends() penting agar parameter query pencarian tidak hilang saat pindah halaman --}}
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
@endsection