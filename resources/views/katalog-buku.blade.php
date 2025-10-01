@extends('layouts.app')

@section('title', 'Katalog Buku - Perpustakaan Digital')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">Katalog Buku</h1>    <!-- Form Pencarian dan Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="{{ route('katalog.buku') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="judul" placeholder="Cari judul buku" value="{{ request('judul') }}" 
                class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            
            <input type="text" name="pengarang" placeholder="Cari pengarang" value="{{ request('pengarang') }}" 
                class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            
            <select name="status" class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
                <option value="">Semua Status</option>
                <option value="{{ App\Models\Book::STATUS_TERSEDIA }}" {{ request('status') == App\Models\Book::STATUS_TERSEDIA ? 'selected' : '' }}>Tersedia</option>
                <option value="{{ App\Models\Book::STATUS_DIPINJAM }}" {{ request('status') == App\Models\Book::STATUS_DIPINJAM ? 'selected' : '' }}>Dipinjam</option>
            </select>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Cari</button>
                <a href="{{ route('katalog.buku') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Grid Buku -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse($books as $buku)            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col hover:shadow-xl transition-shadow">
                <img src="{{ $buku->foto }}" alt="{{ $buku->judul }}" 
                    class="h-48 w-full object-cover object-center">
                
                <div class="p-4 flex flex-col flex-grow">
                    <a href="{{ route('buku.detail', $buku->id) }}" class="font-bold text-blue-600 hover:underline mb-2">
                        {{ Str::limit($buku->judul, 25) }}
                    </a>
                    <p class="text-sm text-gray-600 mb-1">{{ Str::limit($buku->pengarang, 20) }}</p>
                    <p class="text-sm text-gray-500 mb-2">{{ Str::limit($buku->penerbit, 20) }}</p>
                    
                    @if($buku->kategori)
                    <p class="text-xs text-gray-500 mb-1">Kategori: {{ $buku->kategori }}</p>
                    @endif
                    
                    @if($buku->genre)
                    <p class="text-xs text-gray-500 mb-2">Genre: {{ $buku->genre }}</p>
                    @endif
                    
                    <div class="mt-auto">                        
                        <span class="inline-block {{ $buku->status == App\Models\Book::STATUS_TERSEDIA ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} px-2 py-1 rounded-full text-xs mb-2">
                            {{ $buku->status == App\Models\Book::STATUS_TERSEDIA ? 'Tersedia' : 'Dipinjam' }}
                        </span>
                        
                        @if(Auth::check() && !Auth::user()->isAdmin() && $buku->status == App\Models\Book::STATUS_TERSEDIA)
                            <div class="mt-2">
                                <a href="{{ route('peminjaman.direct', $buku->id) }}" 
                                   class="bg-purple-500 text-white px-3 py-1 rounded hover:bg-purple-600 transition text-sm w-full block text-center">
                                    Pinjam Buku
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <p class="text-lg">Belum ada buku tersedia.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $books->links() }}
    </div>
</div>
@endsection
