@extends('app')
@section('title', 'Dashboard - Sistem Informasi Perpustakaan')

@section('content')
<style>
    .dash-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 24px;
        border-radius: 8px;
        color: #1e293b;
    }

    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .dash-title {
        margin: 0 0 4px 0;
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
    }

    .dash-subtitle {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }

    .btn-primary-dark {
        display: inline-block;
        background-color: #1e3a5f;
        color: #ffffff;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-primary-dark:hover {
        background-color: #152b47;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 1024px) {
        .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        border-radius: 8px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        text-align: left;
    }

    .stat-card.navy   { border-left-color: #1e3a5f; }
    .stat-card.blue   { border-left-color: #3b82f6; }
    .stat-card.green  { border-left-color: #10b981; }
    .stat-card.purple { border-left-color: #8b5cf6; }
    .stat-card.orange { border-left-color: #f59e0b; }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .stat-value.orange-text {
        color: #d97706;
    }

    .stat-desc {
        font-size: 12px;
        color: #94a3b8;
    }

    .table-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .table-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .table-card-link {
        font-size: 13px;
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }

    .table-card-link:hover {
        text-decoration: underline;
    }

    .dash-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dash-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .dash-table thead tr {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .dash-table th {
        padding: 12px 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #64748b;
        text-transform: uppercase;
    }

    .dash-table td {
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
    }

    .dash-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dash-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .trx-code {
        font-weight: 700;
        color: #0f172a;
    }

    .member-name {
        font-weight: 600;
        color: #1e293b;
    }

    .member-code {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 2px;
    }

    .badge-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-borrowed {
        background-color: #fef3c7;
        color: #b45309;
    }

    .badge-returned {
        background-color: #d1fae5;
        color: #047857;
    }
</style>

<div class="dash-container">
    {{-- Header Dashboard --}}
    <div class="dash-header">
        <div>
            <h2 class="dash-title">Dashboard Perpustakaan</h2>
            <p class="dash-subtitle">Ringkasan statistik dan aktivitas peminjaman terkini.</p>
        </div>
        <a href="{{ Route::has('borrowings.create') ? route('borrowings.create') : url('/borrowings') }}" class="btn-primary-dark">
            + Peminjaman Baru
        </a>
    </div>

    {{-- 5 Kartu Statistik --}}
    <div class="stat-grid">
        <div class="stat-card navy">
            <div class="stat-label">Total Judul</div>
            <div class="stat-value">{{ $totalBooks }}</div>
            <div class="stat-desc">Judul buku terdaftar</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-label">Total Stok</div>
            <div class="stat-value">{{ $totalStock }}</div>
            <div class="stat-desc">Eksemplar tersedia</div>
        </div>

        <div class="stat-card green">
            <div class="stat-label">Kategori</div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <div class="stat-desc">Klasifikasi buku</div>
        </div>

        <div class="stat-card purple">
            <div class="stat-label">Anggota Aktif</div>
            <div class="stat-value">{{ $totalMembers }}</div>
            <div class="stat-desc">Member terdaftar</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value orange-text">{{ $activeBorrowings }}</div>
            <div class="stat-desc">Transaksi berjalan</div>
        </div>
    </div>

    {{-- Tabel 5 Transaksi Peminjaman Terbaru --}}
    <div class="table-card">
        <div class="table-card-header">
            <h3 class="table-card-title">5 Transaksi Peminjaman Terbaru</h3>
            <a href="{{ Route::has('borrowings.index') ? route('borrowings.index') : url('/borrowings') }}" class="table-card-link">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBorrowings as $borrowing)
                        <tr>
                            <td class="trx-code">#TRX-{{ str_pad($borrowing->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="member-name">{{ $borrowing->member->name ?? '-' }}</div>
                                <div class="member-code">{{ $borrowing->member->member_code ?? '-' }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($borrowing->borrowing_date)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}</td>
                            <td>
                                @if ($borrowing->status === 'returned')
                                    <span class="badge-status badge-returned">Dikembalikan</span>
                                @else
                                    <span class="badge-status badge-borrowed">Dipinjam</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection