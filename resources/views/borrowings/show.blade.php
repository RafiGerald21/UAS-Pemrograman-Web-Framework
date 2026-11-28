@extends('app')
@section('title', 'Detail Peminjaman - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Detail Transaksi Peminjaman #{{ $borrowing->id }}</h2>

    <div style="margin-bottom: 20px; line-height: 1.7;">
        <strong>Anggota:</strong> {{ $borrowing->member->name ?? '-' }} ({{ $borrowing->member->member_code ?? '-' }})<br>
        <strong>Petugas Pencatat:</strong> {{ $borrowing->user->name ?? '-' }}<br>
        <strong>Tanggal Pinjam:</strong> {{ $borrowing->borrowing_date }}<br>
        <strong>Jatuh Tempo:</strong> {{ $borrowing->due_date }}<br>
        <strong>Tanggal Kembali:</strong> {{ $borrowing->return_date ?? 'Belum dikembalikan' }}<br>
        <strong>Status:</strong> <strong>{{ strtoupper($borrowing->status) }}</strong>
    </div>

    <h3>Daftar Buku yang Dipinjam</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Jumlah Dipinjam</th>
                <th>Stok Saat Ini</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($borrowing->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->book->title ?? '-' }}</td>
                    <td>{{ $detail->book->author ?? '-' }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ $detail->book->stock ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display: flex; gap: 10px; align-items: center;">
        @if ($borrowing->status === 'borrowed')
            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian seluruh buku pada transaksi ini?');">
                @csrf
                @method('PATCH')
                <button type="submit" style="background-color: #28a745; color: white; border: none; padding: 8px 14px; cursor: pointer; border-radius: 3px;">
                    Proses Pengembalian Buku
                </button>
            </form>
        @endif

        <a href="{{ route('borrowings.index') }}">Kembali ke Daftar</a>
    </div>
@endsection