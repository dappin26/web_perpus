@extends('layouts.app')

@section('title', 'Peminjaman Berhasil - Perpustakaan Digital')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 text-center">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-green-600 text-6xl mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Permintaan Peminjaman Berhasil Dikirim!</h1>
        
        <p class="text-lg text-gray-600 mb-6">
            Terima kasih! Permintaan peminjaman buku Anda telah berhasil diajukan dan sedang menunggu persetujuan dari petugas perpustakaan.
        </p>
        
        <p class="text-gray-600 mb-8">
            Petugas perpustakaan akan segera memproses permintaan Anda.
        </p>
        
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="{{ route('katalog.buku') }}" class="bg-purple-600 text-white px-6 py-3 rounded hover:bg-purple-700 transition">
                Lihat Katalog Buku
            </a>
            <a href="{{ route('peminjaman.form') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition">
                Ajukan Peminjaman Lain
            </a>
        </div>
    </div>
</div>
@endsection
