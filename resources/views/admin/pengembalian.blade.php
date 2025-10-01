@extends('layouts.app')

@section('title', 'Kelola Pengembalian - Perpustakaan Digital')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-purple-700 mb-6">Input Pengembalian Buku</h2>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Proses Pengembalian</h3>
        <form id="form-pengembalian" class="space-y-4" action="#" method="post" onsubmit="return handlePengembalian(event)">
            @csrf
            <div>
                <label class="block text-gray-700 mb-2">ID Peminjaman</label>
                <select id="id-peminjaman" name="loan_id" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" required>
                    <option value="">Pilih ID Peminjaman</option>
                    @foreach($activeLoans ?? [] as $loan)
                        <option value="{{ $loan->id }}">
                            #{{ $loan->id }} - {{ $loan->user->name ?? 'User '.$loan->user_id }} - {{ $loan->book->judul ?? 'Buku #'.$loan->book_id }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Tanggal Pengembalian</label>
                <input type="date" id="tgl-kembali" name="tanggal_kembali" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Kondisi Buku</label>
                <select id="kondisi-buku" name="kondisi" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" required>
                    <option value="">Pilih Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                    <option value="hilang">Hilang</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Catatan (Optional)</label>
                <textarea id="catatan" name="catatan" placeholder="Catatan kondisi buku atau keterangan lainnya..." class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" rows="3"></textarea>
            </div>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Proses Pengembalian</button>
        </form>
    </div>

    <!-- Riwayat Pengembalian Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Pengembalian Hari Ini</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4">ID Pinjam</th>
                        <th class="py-2 px-4">Siswa</th>
                        <th class="py-2 px-4">Judul Buku</th>
                        <th class="py-2 px-4">Tgl Kembali</th>
                        <th class="py-2 px-4">Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returningToday ?? [] as $return)
                    <tr class="border-b">
                        <td class="py-2 px-4">#{{ $return->id }}</td>
                        <td class="py-2 px-4">{{ $return->user->name ?? 'User '.$return->user_id }}</td>
                        <td class="py-2 px-4">{{ $return->book->judul ?? 'Buku #'.$return->book_id }}</td>
                        <td class="py-2 px-4">{{ \Carbon\Carbon::parse($return->updated_at)->format('Y-m-d') }}</td>
                        <td class="py-2 px-4">
                            <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">{{ $return->kondisi ?? 'Baik' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">Belum ada pengembalian hari ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set today as default return date
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tgl-kembali').value = today;
    });
    
    function handlePengembalian(event) {
        event.preventDefault();
        const loanId = document.getElementById('id-peminjaman').value;
        if (confirm('Proses pengembalian untuk peminjaman #' + loanId + '?')) {
            window.location.href = "{{ url('/admin/peminjaman') }}/" + loanId + "/return";
        }
        return false;
    }
</script>
@endsection
