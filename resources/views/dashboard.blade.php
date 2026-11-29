@extends('app')
@section('title', 'Dashboard - Sistem Informasi Perpustakaan')

@section('content')
@php
    // Fallback otomatis jika $chartData belum dikirim dari controller/route
    if (!isset($chartData)) {
        $borrowedByBook = \App\Models\BorrowingDetail::join('borrowings', 'borrowing_details.borrowing_id', '=', 'borrowings.id')
            ->where('borrowings.status', '!=', 'returned')
            ->selectRaw('borrowing_details.book_id, SUM(borrowing_details.quantity) as total_borrowed')
            ->groupBy('borrowing_details.book_id')
            ->pluck('total_borrowed', 'book_id');

        $allCategories = \App\Models\Category::with('books')->get();
        $chartData = [
            'all' => ['label' => 'Semua Kategori', 'borrowed' => 0, 'available' => 0],
            'categories' => [],
        ];

        foreach ($allCategories as $cat) {
            $borrowed = 0;
            $available = 0;
            foreach ($cat->books as $book) {
                $borrowed += (int) ($borrowedByBook[$book->id] ?? 0);
                $available += (int) $book->stock;
            }
            $chartData['all']['borrowed'] += $borrowed;
            $chartData['all']['available'] += $available;
            $chartData['categories'][$cat->id] = [
                'label' => $cat->name,
                'borrowed' => $borrowed,
                'available' => $available,
            ];
        }
    }
@endphp

<style>
    .dash-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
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
        background-color: #1B365D;
        color: #ffffff;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-primary-dark:hover {
        background-color: #132744;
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

    .stat-card.navy   { border-left-color: #1B365D; }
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

    /* Card Umum (Chart & Tabel) */
    .table-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .table-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .table-card-subtitle {
        margin: 3px 0 0 0;
        font-size: 12px;
        color: #64748b;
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

    /* Filter Controls Pie Chart */
    .chart-controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .chart-select {
        padding: 7px 12px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        color: #1e293b;
        background-color: #f8fafc;
        cursor: pointer;
        outline: none;
    }

    .chart-select:focus {
        border-color: #1B365D;
    }

    .chart-body {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 36px;
        padding: 24px 20px;
    }

    .chart-canvas-wrap {
        width: 280px;
        height: 280px;
        position: relative;
    }

    .chart-empty-notice {
        display: none;
        position: absolute;
        inset: 0;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
        padding: 20px;
        background-color: #f8fafc;
        border-radius: 50%;
        border: 1px dashed #cbd5e1;
    }

    .chart-summary-box {
        min-width: 260px;
        max-width: 340px;
        flex: 1;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 18px 20px;
    }

    .summary-heading {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 13.5px;
    }

    .dot-amber {
        color: #f59e0b;
        font-weight: 700;
        margin-right: 4px;
    }

    .dot-green {
        color: #10b981;
        font-weight: 700;
        margin-right: 4px;
    }

    .summary-divider {
        border: 0;
        border-top: 1px solid #e2e8f0;
        margin: 12px 0;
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

    {{-- Interactive Pie Chart Sirkulasi & Kategori Buku --}}
    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h3 class="table-card-title">Statistik Sirkulasi & Kategori Buku</h3>
                <p class="table-card-subtitle">Filter berdasarkan kategori atau ubah mode untuk melihat buku yang dipinjam dan tersedia.</p>
            </div>

            <div class="chart-controls">
                <select id="chartModeFilter" class="chart-select">
                    <option value="status">Mode: Dipinjam vs Tidak Dipinjam</option>
                    <option value="category">Mode: Sebaran Buku per Kategori</option>
                </select>

                <select id="categoryFilter" class="chart-select">
                    <option value="all">Semua Kategori</option>
                    @foreach ($chartData['categories'] as $catId => $catInfo)
                        <option value="{{ $catId }}">{{ $catInfo['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="chart-body">
            <div class="chart-canvas-wrap">
                <canvas id="bookPieChart"></canvas>
                <div id="emptyChartNotice" class="chart-empty-notice">
                    Belum ada data stok atau peminjaman buku pada kategori ini.
                </div>
            </div>

            <div class="chart-summary-box">
                <div class="summary-heading" id="summaryTitle">Ringkasan: Semua Kategori</div>

                <div class="summary-row">
                    <span><span class="dot-amber">●</span> Sedang Dipinjam</span>
                    <strong id="summaryBorrowed">0 buku</strong>
                </div>

                <div class="summary-row">
                    <span><span class="dot-green">●</span> Tidak Dipinjam (Tersedia)</span>
                    <strong id="summaryAvailable">0 buku</strong>
                </div>

                <hr class="summary-divider">

                <div class="summary-row" style="margin-bottom: 0;">
                    <span style="font-weight: 600; color: #334155;">Total Eksemplar</span>
                    <strong id="summaryTotal" style="color: #1B365D; font-size: 15px;">0 buku</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel 5 Transaksi Peminjaman Terbaru --}}
    <div class="table-card" style="margin-bottom: 0;">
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawChartData = @json($chartData);
    const ctx = document.getElementById('bookPieChart').getContext('2d');
    const modeFilter = document.getElementById('chartModeFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const emptyNotice = document.getElementById('emptyChartNotice');

    const categoryColors = ['#1B365D', '#3b82f6', '#10b981', '#8b5cf6', '#f59e0b', '#ec4899', '#06b6d4', '#64748b'];

    const pieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Sedang Dipinjam', 'Tidak Dipinjam (Tersedia)'],
            datasets: [{
                data: [0, 0],
                backgroundColor: ['#f59e0b', '#10b981'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 14,
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const val = context.raw || 0;
                            const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                            return ` ${context.label}: ${val} buku (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    function updateChart() {
        const mode = modeFilter.value;
        const selectedCat = categoryFilter.value;
        const target = selectedCat === 'all' ? rawChartData.all : rawChartData.categories[selectedCat];

        document.getElementById('summaryTitle').textContent = 'Ringkasan: ' + target.label;
        document.getElementById('summaryBorrowed').textContent = target.borrowed + ' buku';
        document.getElementById('summaryAvailable').textContent = target.available + ' buku';
        document.getElementById('summaryTotal').textContent = (target.borrowed + target.available) + ' buku';

        if (mode === 'status') {
            categoryFilter.disabled = false;
            const total = target.borrowed + target.available;
            emptyNotice.style.display = total === 0 ? 'flex' : 'none';

            pieChart.data.labels = ['Sedang Dipinjam', 'Tidak Dipinjam (Tersedia)'];
            pieChart.data.datasets[0].data = [target.borrowed, target.available];
            pieChart.data.datasets[0].backgroundColor = ['#f59e0b', '#10b981'];
        } else {
            categoryFilter.value = 'all';
            categoryFilter.disabled = true;

            const catEntries = Object.values(rawChartData.categories);
            const labels = catEntries.map(c => `${c.label} (Pinjam: ${c.borrowed}, Tersedia: ${c.available})`);
            const totals = catEntries.map(c => c.borrowed + c.available);
            const grandTotal = totals.reduce((a, b) => a + b, 0);

            emptyNotice.style.display = grandTotal === 0 ? 'flex' : 'none';

            pieChart.data.labels = labels;
            pieChart.data.datasets[0].data = totals;
            pieChart.data.datasets[0].backgroundColor = catEntries.map((_, i) => categoryColors[i % categoryColors.length]);
        }

        pieChart.update();
    }

    modeFilter.addEventListener('change', updateChart);
    categoryFilter.addEventListener('change', updateChart);
    updateChart();
</script>
@endsection