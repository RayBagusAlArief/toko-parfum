<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TamanSurga Parfum - @yield('title', 'Temukan Aroma Terbaikmu')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Figtree', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    {{-- Memasukkan Navbar --}}
    @include('layouts.partials.navbar')

    {{-- Konten Utama Halaman --}}
    <main>
        @yield('content')
    </main>

    {{-- Memasukkan Footer --}}
    @include('layouts.partials.footer')

    {{-- ====================================================== --}}
    {{-- BLOK SCRIPT YANG DIPERBARUI --}}
    {{-- ====================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- KODE UNTUK TOMBOL WHATSAPP (YANG SUDAH ADA) ---
            const phoneNumber = "6282170337983";
            const waButtons = document.querySelectorAll('.pesan-wa-btn');

            waButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productName = this.dataset.productName;
                    const productPrice = this.dataset.productPrice;
                    const productUrl = this.dataset.productUrl;
                    let message = `Halo, saya tertarik dengan produk ini:\n\n*Nama Produk:* ${productName}\n*Harga:* ${productPrice}\n*Link:* ${productUrl}\n\nApakah masih tersedia?`;
                    let encodedMessage = encodeURIComponent(message);
                    let waUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}`;
                    window.open(waUrl, '_blank');
                });
            });

            // --- KODE BARU UNTUK HAMBURGER MENU ---
            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (hamburgerBtn && mobileMenu) { // Pengecekan agar tidak error
                hamburgerBtn.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                });
            }

        });
    </script>
</body>
</html>