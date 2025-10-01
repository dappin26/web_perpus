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
                </div>
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Status:</span>
                    <span class="inline-block {{ $buku->status == 'tersedia' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }} px-2 py-1 rounded text-xs">
                        {{ ucfirst($buku->status) }}
                    </span>
                </div>
                <div class="mb-4">
                    <span class="block text-gray-700 font-semibold">Sinopsis:</span>
                    <span class="text-gray-600">{{ $buku->sinopsis }}</span>
                </div>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('admin.katalog') }}" class="text-purple-600 hover:underline">&larr; Kembali ke Katalog</a>
            <a href="{{ route('admin.buku.edit', $buku->id) }}" class="ml-4 text-yellow-600 hover:underline">Edit Buku</a>
        </div>
    </div>
</div>
@endsection
