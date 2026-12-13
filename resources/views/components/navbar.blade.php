
<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <a href="{{ route('home') }}"
           class="text-2xl font-bold text-blue-700">
            Sky Garage
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}#beranda"
               class="text-gray-700 hover:text-blue-600">
                Beranda
            </a>

            <a href="{{ route('home') }}#layanan"
               class="text-gray-700 hover:text-blue-600">
                Layanan
            </a>

            <a href="{{ route('home') }}#harga"
               class="text-gray-700 hover:text-blue-600">
                Harga
            </a>

            <a href="{{ route('login') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Login Staf
            </a>
        </div>

    </div>
</nav>
