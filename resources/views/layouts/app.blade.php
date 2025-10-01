<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    @yield('styles')
</head>
<body class="bg-gradient-to-br from-blue-100 to-purple-200 min-h-screen font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg py-4 px-8 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="https://img.icons8.com/ios-filled/50/000000/books.png" class="h-8 w-8" alt="Logo"/>
            <span class="text-2xl font-bold text-purple-700">Perpustakaan Digital</span>
        </div>
        <ul class="flex space-x-6">
            <li><a href="{{ route('katalog.buku') }}" class="hover:text-purple-600 font-semibold">Katalog Buku</a></li>
            
            @auth
                @if(Auth::user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-purple-600 font-semibold">Dashboard Admin</a></li>
                    <li><a href="{{ route('admin.katalog') }}" class="hover:text-purple-600 font-semibold">Kelola Buku</a></li>
                    <li><a href="{{ route('admin.peminjaman') }}" class="hover:text-purple-600 font-semibold">Peminjaman</a></li>
                    <li><a href="{{ route('admin.pengembalian') }}" class="hover:text-purple-600 font-semibold">Pengembalian</a></li>
                    <li><a href="{{ route('admin.riwayat') }}" class="hover:text-purple-600 font-semibold">Riwayat</a></li>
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

    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-gray-500 mt-12">
        &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
    </footer>

    @yield('scripts')
</body>
</html>
