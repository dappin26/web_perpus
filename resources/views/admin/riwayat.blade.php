@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - Perpustakaan Digital')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-purple-700 mb-6">Riwayat Peminjaman</h2>
    
    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Filter Riwayat</h3>
        <form class="grid grid-cols-1 md:grid-cols-4 gap-4" action="{{ route('admin.riwayat') }}" method="GET">
            <input type="text" name="user" placeholder="Nama Siswa" value="{{ request('user') }}" class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            <input type="date" name="from_date" placeholder="Dari Tanggal" value="{{ request('from_date') }}" class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            <input type="date" name="to_date" placeholder="Sampai Tanggal" value="{{ request('to_date') }}" class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition">Filter</button>
        </form>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Semua Riwayat Peminjaman</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">ID</th>
                        <th class="py-2 px-4">Siswa</th>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tgl Pinjam</th>
                        <th class="py-2 px-4">Tgl Kembali</th>
                        <th class="py-2 px-4">Status</th>
                        <th class="py-2 px-4">Keterlambatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans ?? [] as $loan)
                    <tr class="border-b">
                        <td class="py-2 px-4">#{{ $loan->id }}</td>
                        <td class="py-2 px-4">{{ $loan->user->name ?? 'User '.$loan->user_id }}</td>
                        <td class="py-2 px-4">{{ $loan->book->judul ?? 'Buku #'.$loan->book_id }}</td>
                        <td class="py-2 px-4">{{ $loan->tanggal_pinjam }}</td>
                        <td class="py-2 px-4">{{ $loan->status == 'returned' ? \Carbon\Carbon::parse($loan->updated_at)->format('Y-m-d') : '-' }}</td>
                        <td class="py-2 px-4">
                            @if($loan->status == 'returned')
                                <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">Dikembalikan</span>
                            @elseif($loan->status == 'approved')
                                <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-xs">Dipinjam</span>
                            @elseif($loan->status == 'rejected')
                                <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">Ditolak</span>
                            @else
                                <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            @php
                                $today = \Carbon\Carbon::today();
                                $dueDate = \Carbon\Carbon::parse($loan->tanggal_kembali);
                                $isOverdue = $today->gt($dueDate);
                                $diffDays = $isOverdue ? $today->diffInDays($dueDate) : 0;
                            @endphp
                            @if($loan->status == 'approved' && $isOverdue)
                                <span class="text-red-600">{{ $diffDays }} hari</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $loans->links() ?? '' }}
            </div>
        </div>
    </div>
</div>
@endsection
