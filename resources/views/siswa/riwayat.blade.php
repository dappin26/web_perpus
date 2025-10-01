@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - Perpustakaan Digital')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">Riwayat Peminjaman Buku</h1>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Peminjaman Aktif</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tgl Pinjam</th>
                        <th class="py-2 px-4">Tgl Kembali</th>
                        <th class="py-2 px-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hasActive = false; @endphp
                    @foreach($loans as $loan)
                        @if(in_array($loan->status, ['pending', 'approved']))
                            @php $hasActive = true; @endphp
                            <tr class="border-b">
                                <td class="py-2 px-4">
                                    <a href="{{ route('buku.detail', $loan->book_id) }}" class="text-blue-600 hover:underline">
                                        {{ $loan->book->judul ?? 'Buku tidak ditemukan' }}
                                    </a>
                                </td>
                                <td class="py-2 px-4">{{ $loan->tanggal_pinjam }}</td>
                                <td class="py-2 px-4">{{ $loan->tanggal_kembali }}</td>
                                <td class="py-2 px-4">
                                    @if($loan->status == 'pending')
                                        <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">Menunggu Persetujuan</span>
                                    @elseif($loan->status == 'approved')
                                        <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-xs">Dipinjam</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    
                    @if(!$hasActive)
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Tidak ada peminjaman aktif</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Riwayat Peminjaman</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tgl Pinjam</th>
                        <th class="py-2 px-4">Tgl Kembali</th>
                        <th class="py-2 px-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hasHistory = false; @endphp
                    @foreach($loans as $loan)
                        @if(in_array($loan->status, ['returned', 'rejected']))
                            @php $hasHistory = true; @endphp
                            <tr class="border-b">
                                <td class="py-2 px-4">
                                    <a href="{{ route('buku.detail', $loan->book_id) }}" class="text-blue-600 hover:underline">
                                        {{ $loan->book->judul ?? 'Buku tidak ditemukan' }}
                                    </a>
                                </td>
                                <td class="py-2 px-4">{{ $loan->tanggal_pinjam }}</td>
                                <td class="py-2 px-4">{{ $loan->tanggal_kembali }}</td>
                                <td class="py-2 px-4">
                                    @if($loan->status == 'returned')
                                        <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">Dikembalikan</span>
                                    @elseif($loan->status == 'rejected')
                                        <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    
                    @if(!$hasHistory)
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Belum ada riwayat peminjaman</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
