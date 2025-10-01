@extends('layouts.app')

@section('title', 'Kelola Peminjaman - Perpustakaan Digital')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">Kelola Peminjaman Buku</h1>
    
    <!-- Notifikasi aksi -->
    @if(session('peminjaman_action'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('peminjaman_action') }}
        </div>
    @endif

    <!-- Request Peminjaman -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Request Peminjaman Pending</h3>
            <a href="{{ route('admin.peminjaman.refresh') }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="pending-table">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">ID</th>
                        <th class="py-2 px-4">Siswa</th>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tanggal Pinjam</th>
                        <th class="py-2 px-4">Tanggal Kembali</th>
                        <th class="py-2 px-4">Status</th>
                        <th class="py-2 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pending-body">
                    @forelse($pendingLoans ?? [] as $loan)
                    <tr class="border-b" id="pending-{{ $loan->id }}">
                        <td class="py-2 px-4">#{{ $loan->id }}</td>
                        <td class="py-2 px-4">{{ $loan->user->name ?? 'User '.$loan->user_id }}</td>
                        <td class="py-2 px-4">{{ $loan->book->judul ?? 'Buku #'.$loan->book_id }}</td>
                        <td class="py-2 px-4">{{ $loan->tanggal_pinjam }}</td>
                        <td class="py-2 px-4">{{ $loan->tanggal_kembali }}</td>
                        <td class="py-2 px-4"><span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">{{ ucfirst($loan->status) }}</span></td>
                        <td class="py-2 px-4">
                            <form method="POST" action="{{ route('admin.peminjaman.approve', $loan->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-xs mr-1">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('admin.peminjaman.reject', $loan->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada request peminjaman yang pending</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Peminjaman Aktif -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Peminjaman Aktif</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="aktif-table">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">ID Pinjam</th>
                        <th class="py-2 px-4">Siswa</th>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tgl Pinjam</th>
                        <th class="py-2 px-4">Tgl Jatuh Tempo</th>
                        <th class="py-2 px-4">Status</th>
                        <th class="py-2 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody id="aktif-body">
                    @forelse($activeLoans ?? [] as $loan)
                    <tr class="border-b" data-id="{{ $loan->id }}">
                        <td class="py-2 px-4">#{{ $loan->id }}</td>
                        <td class="py-2 px-4">{{ $loan->user->name ?? 'User '.$loan->user_id }}</td>
                        <td class="py-2 px-4">{{ $loan->book->judul ?? 'Buku #'.$loan->book_id }}</td>
                        <td class="py-2 px-4">{{ $loan->tanggal_pinjam }}</td>
                        <td class="py-2 px-4">{{ $loan->tanggal_kembali }}</td>
                        <td class="py-2 px-4">
                            @php
                                $today = \Carbon\Carbon::today();
                                $dueDate = \Carbon\Carbon::parse($loan->tanggal_kembali);
                                $isOverdue = $today->gt($dueDate);
                            @endphp
                            @if($isOverdue)
                                <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">Terlambat</span>
                            @else
                                <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-xs">Dipinjam</span>
                            @endif
                        </td>
                        <td class="py-2 px-4">
                            <form method="POST" action="{{ route('admin.peminjaman.return', $loan->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-xs">
                                    Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada peminjaman aktif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
