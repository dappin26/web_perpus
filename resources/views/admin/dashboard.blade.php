@extends('layouts.app')

@section('title', 'Dashboard Admin - Perpustakaan Digital')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-purple-700 mb-6">Dashboard Admin - Statistik</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl font-bold text-purple-600 mb-2">{{ $totalBooks ?? 120 }}</div>
            <div class="text-gray-700">Total Buku</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl font-bold text-blue-600 mb-2" id="aktif-peminjaman-stat">{{ $activeLoansCount ?? 15 }}</div>
            <div class="text-gray-700">Peminjaman Aktif</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl font-bold text-red-600 mb-2">{{ $overdueCount ?? 3 }}</div>
            <div class="text-gray-700">Keterlambatan</div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl font-bold text-green-600 mb-2">{{ $availableBooks ?? 95 }}</div>
            <div class="text-gray-700">Buku Tersedia</div>
        </div>
    </div>
    
    <!-- Notifikasi Request Peminjaman -->
    <div id="pending-notification" class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Request Peminjaman Pending</h3>
        <p class="text-gray-600 mb-4">Ada request peminjaman buku yang menunggu persetujuan admin.</p>
        <div>
            <a href="{{ route('admin.peminjaman') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Lihat Peminjaman</a>
        </div>
    </div>
    
    <!-- Ringkasan Aktivitas -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-4">
            <p class="text-gray-600">Lihat halaman <a href="{{ route('admin.peminjaman') }}" class="text-blue-600 hover:underline">Peminjaman</a> untuk mengelola peminjaman buku.</p>
            <p class="text-gray-600">Lihat halaman <a href="{{ route('admin.pengembalian') }}" class="text-blue-600 hover:underline">Pengembalian</a> untuk mengelola pengembalian buku.</p>
            <p class="text-gray-600">Lihat halaman <a href="{{ route('admin.riwayat') }}" class="text-blue-600 hover:underline">Riwayat</a> untuk melihat semua transaksi.</p>
        </div>
    </div>
</div>
@endsection
