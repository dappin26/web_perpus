@extends('layouts.app')

@section('title', 'Edit Buku - ' . $book->judul)

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8 w-full">
        <h2 class="text-2xl font-bold text-center text-purple-700 mb-6">Edit Buku</h2>
        <form method="POST" action="{{ route('admin.buku.update', $book->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Judul Buku</label>
                <input type="text" name="judul" value="{{ $book->judul }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Pengarang</label>
                <input type="text" name="pengarang" value="{{ $book->pengarang }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Penerbit</label>
                <input type="text" name="penerbit" value="{{ $book->penerbit }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">URL Foto Buku</label>
                <input type="url" name="foto" value="{{ $book->foto }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <div class="mt-2">
                    <img src="{{ $book->foto }}" alt="Preview" class="h-24 object-cover rounded">
                </div>
            </div>            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded px-4 py-2">
                    <option value="{{ App\Models\Book::STATUS_TERSEDIA }}" {{ $book->status == App\Models\Book::STATUS_TERSEDIA ? 'selected' : '' }}>Tersedia</option>
                    <option value="{{ App\Models\Book::STATUS_DIPINJAM }}" {{ $book->status == App\Models\Book::STATUS_DIPINJAM ? 'selected' : '' }}>Dipinjam</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Kategori</label>
                <input type="text" name="kategori" value="{{ $book->kategori }}" class="w-full border border-gray-300 rounded px-4 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Genre</label>
                <input type="text" name="genre" value="{{ $book->genre }}" class="w-full border border-gray-300 rounded px-4 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Tahun Terbit</label>
                <input type="text" name="tahun_terbit" value="{{ $book->tahun_terbit }}" class="w-full border border-gray-300 rounded px-4 py-2" pattern="[0-9]{4}">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">ISBN</label>
                <input type="text" name="isbn" value="{{ $book->isbn }}" class="w-full border border-gray-300 rounded px-4 py-2">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Sinopsis</label>
                <textarea name="sinopsis" class="w-full border border-gray-300 rounded px-4 py-2" rows="4" required>{{ $book->sinopsis }}</textarea>
            </div>
            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-purple-600 text-white py-2 rounded hover:bg-purple-700 transition font-semibold">Simpan Perubahan</button>
                <a href="{{ route('admin.katalog') }}" class="flex-1 bg-gray-500 text-white py-2 rounded hover:bg-gray-600 transition font-semibold text-center">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
