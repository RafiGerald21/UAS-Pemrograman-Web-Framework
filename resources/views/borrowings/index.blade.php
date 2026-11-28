@extends('app')
@section('title', 'Daftar Peminjaman & Pengembalian - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Daftar Peminjaman & Pengembalian Buku</h2>
        @if (Route::has('borrowings.create'))
            <a href="{{ route('borrowings.create') }}" style="background-color: #001f3f; color: white; padding: 8px 12px; text-decoration: none; border-radius: 3px;">
                + Tambah Peminjaman
            </a>
        @endif
    </div>

    @if (session('success'))
        <div style="color: #155724; background-color: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 3px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: #721c24; background-color: #f8d7da; padding: 10px; margin-bottom: 15px; border-radius: 3px;">
            {{ session('error') }}
        </div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $index => $borrowing)
                @php
                    $isLate = $borrowing->status === 'borrowed' && \Carbon\Carbon::today()->gt(\Carbon\Carbon::parse($borrowing->due_date));
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $borrowing->member->name ?? '-' }} ({{ $borrowing->member->member_code ?? '-' }})</td>
                    <td>{{ $borrowing->user->name ?? '-' }}</td>
                    <td>{{ $borrowing->borrowing_date }}</td>
                    <td>{{ $borrowing->due_date }}</td>
                    <td>{{ $borrowing->return_date ?? '-' }}</td>
                    <td>
                        @if ($borrowing->status === 'returned')
                            <span style="color: #155724; font-weight: bold;">Dikembalikan</span>
                        @elseif ($isLate)
                            <span style="color: #d9534f; font-weight: bold;">Dipinjam (Terlambat)</span>
                        @else
                            <span style="color: #856404; font-weight: bold;">Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('borrowings.show', $borrowing->id) }}">Detail</a>

                        @if ($borrowing->status === 'borrowed')
                            |
                            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Konfirmasi pengembalian buku? Stok buku akan otomatis bertambah.');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background-color: #28a745; color: white; border: none; padding: 4px 8px; cursor: pointer; border-radius: 3px;">
                                    Kembalikan Buku
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection