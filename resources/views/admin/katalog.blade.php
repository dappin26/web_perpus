@extends('layouts.app')

@section('title', 'Katalog Buku - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">Katalog Buku</h1>    <!-- Form Pencarian dan Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="{{ route('admin.katalog') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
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
                <a href="{{ route('admin.katalog') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Reset</a>
            </div>
            
            <div>
                <a href="#" onclick="showAddBookForm()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center justify-center">
                    <span class="mr-1">+</span> Tambah Buku
                </a>
            </div>
        </form>
    </div>    <!-- Form Tambah Buku (hidden by default) -->
    <div id="add-book-form" class="bg-white rounded-lg shadow-md p-6 mb-8 hidden">
        <h3 class="text-xl font-bold mb-4">Tambah Buku Baru</h3>
        <form action="{{ route('admin.buku.tambah') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <input type="text" name="judul" placeholder="Judul Buku" class="border border-gray-300 rounded px-4 py-2" required>
            <input type="text" name="pengarang" placeholder="Pengarang" class="border border-gray-300 rounded px-4 py-2" required>
            <input type="text" name="penerbit" placeholder="Penerbit" class="border border-gray-300 rounded px-4 py-2" required>
            <input type="url" name="foto" placeholder="URL Foto Buku" class="border border-gray-300 rounded px-4 py-2" required>
            <input type="text" name="kategori" placeholder="Kategori" class="border border-gray-300 rounded px-4 py-2">
            <input type="text" name="genre" placeholder="Genre" class="border border-gray-300 rounded px-4 py-2">
            <input type="text" name="tahun_terbit" placeholder="Tahun Terbit (YYYY)" pattern="[0-9]{4}" class="border border-gray-300 rounded px-4 py-2">
            <input type="text" name="isbn" placeholder="ISBN" class="border border-gray-300 rounded px-4 py-2">
            <textarea name="sinopsis" placeholder="Sinopsis" class="border border-gray-300 rounded px-4 py-2 md:col-span-2" rows="3" required></textarea>
            <div class="md:col-span-2">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition mr-2">Simpan</button>
                <button type="button" onclick="hideAddBookForm()" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700 transition">Batal</button>
            </div>
        </form>
    </div>

    <!-- Grid Buku -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse($books as $buku)
            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col hover:shadow-xl transition-shadow">
                <img src="{{ $buku->foto }}" alt="{{ $buku->judul }}" 
                    class="h-48 w-full object-cover object-center">
                  <div class="p-4 flex flex-col flex-grow">
                    <a href="{{ route('admin.buku.detail', $buku->id) }}" class="font-bold text-blue-600 hover:underline mb-2">
                        {{ Str::limit($buku->judul, 25) }}
                    </a>
                    <p class="text-sm text-gray-600 mb-1">{{ Str::limit($buku->pengarang, 20) }}</p>
                    <p class="text-sm text-gray-500 mb-2">{{ Str::limit($buku->penerbit, 20) }}</p>
                    
                    @if($buku->kategori)
                    <p class="text-xs text-gray-500 mb-1">Kategori: {{ $buku->kategori }}</p>
                    @endif
                    
                    @if($buku->genre)
                    <p class="text-xs text-gray-500 mb-1">Genre: {{ $buku->genre }}</p>
                    @endif
                    
                    <div class="mt-auto">
                        <span class="inline-block {{ $buku->status == App\Models\Book::STATUS_TERSEDIA ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} px-2 py-1 rounded-full text-xs mb-2">
                            {{ ucfirst($buku->status) }}
                        </span>
                        
                        <div class="flex gap-1 mt-2">
                            <a href="{{ route('admin.buku.edit', $buku->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.buku.delete', $buku->id) }}" onsubmit="return confirm('Yakin ingin menghapus buku ini?')" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 transition text-xs">Hapus</button>
                            </form>
                        </div>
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

@section('scripts')
<script>
    function showAddBookForm() {
        document.getElementById('add-book-form').classList.remove('hidden');
    }

    function hideAddBookForm() {
        document.getElementById('add-book-form').classList.add('hidden');
    }
</script>
@endsection
