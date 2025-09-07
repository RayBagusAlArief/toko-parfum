@extends('layouts.public')

@section('title', 'About Us')

@section('content')
    <div class="container mx-auto px-6 py-16">

        <section class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
            <div class="text-left">
                <h2 class="text-4xl font-bold font-playfair mb-4">Kisah Kami</h2>
                <p class="text-gray-700 leading-relaxed">
                    Tamansurga Parfum sebagai pelopor berkembangnya fashion pada khususnya wewangian atau parfum sudah berdiri sejak tahun 2021, menilai bahwa parfum kini semakin banyak diminati dan diterima dikalangan remaja, dewasa dan eksekutif. Maka dari itu melalui Tamansurga Parfum kami berikan solusi hebat dan hemat untuk berbelanja parfum.
                </p>
            </div>
            <div>
                <img src="{{ asset('images/kisah-kami.jpg') }}" alt="Kisah Kami" class="rounded-lg shadow-xl w-full h-auto">
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
            <div>
                <img src="{{ asset('images/misi-kami.jpeg') }}" alt="Misi Kami" class="rounded-lg shadow-xl w-full h-auto">
            </div>
            <div class="text-left">
                <h2 class="text-4xl font-bold font-playfair mb-4">Misi Kami</h2>
                <p class="text-gray-700 leading-relaxed">
                    Menjadi trend center parfum dengan kualitas terbaik di Indonesia. Menyediakan variasi parfum yang berkualitas, Mengedepankan kepuasan pelanggan dengan pelayanan terbaik, Membangun perekonomian negeri dengan memberikan peluang kepada masyarakat umum untuk memiliki merek dagangnya sendiri dengan harga yang ditawarkan, Memberikan kemudahan dalam bertransaksi dan distribusi.
                </p>
            </div>
        </section>

        <section class="text-center">
            <h2 class="text-4xl font-bold font-playfair mb-8">Kontak</h2>
            <div class="max-w-md mx-auto bg-white p-8 border rounded-lg shadow-lg">
                <h3 class="text-2xl font-bold font-playfair mb-4">Tamansurga Parfum</h3>
                <p class="text-gray-600">
                    <strong>Alamat:</strong> Jl. Kadisoka, RT.03/RW.31, Tajem, Maguwoharjo, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55282, Indonesia.
                </p>
                <p class="text-gray-600 mt-2">
                    <strong>No WhatsApp:</strong> 0821-7033-7983
                </p>
            </div>
        </section>

    </div>
@endsection