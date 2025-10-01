@extends('layouts.app')

@section('title', 'Detail Buku - ' . $buku->judul)

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-purple-700 mb-6">Detail Buku</h2>
        <div class="flex flex-col md:flex-row gap-8">
            <img src="{{ $buku->foto }}" alt="Foto Buku" class="w-60 h-80 object-cover rounded shadow">
            <div class="flex-1">
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Judul Buku:</span>
                    <span class="text-xl">{{ $buku->judul }}</span>
                </div>
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Pengarang:</span>
                    <span>{{ $buku->pengarang }}</span>
                </div>
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Penerbit:</span>
                    <span>{{ $buku->penerbit }}</span>
                </div>                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Status:</span>
                    <span class="inline-block {{ $buku->status == App\Models\Book::STATUS_TERSEDIA ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} px-2 py-1 rounded text-xs">
                        {{ $buku->status == App\Models\Book::STATUS_TERSEDIA ? 'Tersedia' : 'Dipinjam' }}
                    </span>
                </div>
                
                @if($buku->kategori)
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Kategori:</span>
                    <span>{{ $buku->kategori }}</span>
                </div>
                @endif
                
                @if($buku->genre)
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Genre:</span>
                    <span>{{ $buku->genre }}</span>
                </div>
                @endif
                
                @if($buku->tahun_terbit)
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Tahun Terbit:</span>
                    <span>{{ $buku->tahun_terbit }}</span>
                </div>
                @endif
                
                @if($buku->isbn)
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">ISBN:</span>
                    <span>{{ $buku->isbn }}</span>
                </div>
                @endif
                
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Sinopsis:</span>
                    <span class="text-gray-600">{{ $buku->sinopsis }}</span>
                </div>                @if(Auth::check() && !Auth::user()->isAdmin() && $buku->status == App\Models\Book::STATUS_TERSEDIA)
                    <div class="mt-6">
                        <a href="{{ route('peminjaman.direct', $buku->id) }}" 
                           class="bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition">
                            Pinjam Buku Ini
                        </a>
                    </div>
                @endif
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('katalog.buku') }}" class="text-purple-600 hover:underline">&larr; Kembali ke Katalog</a>
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('admin.buku.edit', $buku->id) }}" class="ml-4 text-yellow-600 hover:underline">Edit Buku</a>
            @endif
        </div>
    </div>
</div>
@endsection
