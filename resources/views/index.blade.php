<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-purple-200 min-h-screen font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg py-4 px-8 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="https://img.icons8.com/ios-filled/50/000000/books.png" class="h-8 w-8" alt="Logo"/>
            <span class="text-2xl font-bold text-purple-700">Perpustakaan Digital</span>
        </div>
        <ul class="flex space-x-6">
            @auth
                @if(Auth::user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-purple-600 font-semibold">Dashboard Admin</a></li>
                @else
                    <li><a href="{{ route('peminjaman.form') }}" class="hover:text-purple-600 font-semibold">Peminjaman</a></li>
                    <li><a href="{{ route('user.history') }}" class="hover:text-purple-600 font-semibold">Riwayat</a></li>
                @endif
            @endauth
        </ul>
        <div>
            @auth
                <span class="mr-3 text-purple-700">Hi, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">Login</a>
                <a href="{{ route('register') }}" class="ml-2 border border-purple-600 text-purple-600 px-4 py-2 rounded hover:bg-purple-100 transition">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Notification Area -->
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="text-center py-16 bg-gradient-to-r from-purple-200 to-blue-100">
        <h1 class="text-4xl md:text-5xl font-extrabold text-purple-800 mb-4">Selamat Datang di Perpustakaan Digital</h1>
        <p class="text-lg text-gray-700 mb-6">Akses koleksi buku, pinjam, dan kelola perpustakaan secara online!</p>
        <a href="{{ route('katalog.buku') }}" class="bg-purple-600 text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:bg-purple-700 transition">Lihat Katalog Buku</a>
    </section>

    <!-- Feature Section -->
    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-purple-700 mb-12">Fitur Perpustakaan Digital</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-6 rounded-lg shadow-md">
                    <div class="text-purple-600 text-4xl mb-4">📚</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Katalog Buku</h3>
                    <p class="text-gray-600">Akses lengkap koleksi buku perpustakaan dengan informasi detail dan status ketersediaan.</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-6 rounded-lg shadow-md">
                    <div class="text-purple-600 text-4xl mb-4">🔍</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Pencarian Cepat</h3>
                    <p class="text-gray-600">Temukan buku yang diinginkan dengan mudah melalui fitur pencarian dan filter yang lengkap.</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 p-6 rounded-lg shadow-md">
                    <div class="text-purple-600 text-4xl mb-4">📝</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Manajemen Peminjaman</h3>
                    <p class="text-gray-600">Ajukan peminjaman online dan pantau status serta riwayat peminjaman buku Anda.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="text-center py-6 text-gray-500 mt-12">
        &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
    </footer>
</body>
</html>
