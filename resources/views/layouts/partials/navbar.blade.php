<header class="bg-[#1a003f] text-white shadow-lg relative">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">

        <div>
            <a href="{{ route('home') }}" class="text-xl font-bold font-playfair">Tamansurgastore</a>
        </div>

        <div class="hidden md:flex items-center space-x-8">
            <a href="{{ route('home') }}" class="hover:text-gray-300 transition duration-300">Home</a>
            <a href="{{ route('produk.index') }}" class="hover:text-gray-300 transition duration-300">Produk</a>
            <a href="{{ route('about') }}" class="hover:text-gray-300 transition duration-300">About</a>
        </div>

        <div class="hidden md:flex items-center space-x-6">
            {{-- Search Bar --}}
            <form action="{{ route('search.index') }}" method="GET" class="relative">
                <input type="search" name="query" placeholder="Cari Produk" class="bg-gray-100 text-gray-800 rounded-full py-2 pl-4 pr-10 focus:outline-none w-56" value="{{ request('query') }}">
                <button type="submit" class="absolute right-0 top-0 mt-2 mr-3">
                    <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>

            {{-- Auth Links --}}
            <div class="flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="hover:text-gray-300">Login</a> /
                    <a href="{{ route('register') }}" class="hover:text-gray-300">Register</a>
                @endguest
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:text-gray-300">Dashboard</a>
                    <span class="text-gray-500">/</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <a href="{{ route('logout') }}"
                            class="hover:text-gray-300"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </a>
                    </form>
                @endauth
            </div>
        </div>

        <div class="md:hidden">
            <button id="hamburger-btn" class="text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="hidden md:hidden bg-[#1a003f] absolute w-full">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-center">
            <a href="{{ route('home') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">Home</a>
            <a href="{{ route('produk.index') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">Produk</a>
            <a href="{{ route('about') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">About</a>
            <hr class="my-2 border-gray-600">
            @guest
                <a href="{{ route('login') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">Login</a>
                <a href="{{ route('register') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">Register</a>
            @endguest
            @auth
                <a href="{{ url('/dashboard') }}" class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <a href="{{ route('logout') }}"
                        class="block text-white hover:bg-gray-700 px-3 py-2 rounded-md"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Logout
                    </a>
                </form>
            @endauth
        </div>
    </div>
</header>