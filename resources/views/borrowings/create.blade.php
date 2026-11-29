@extends('app')
@section('title', 'Tambah Peminjaman Buku - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <h2 style="margin: 0;">Form Peminjaman Buku</h2>
        <a href="{{ route('borrowings.index') }}" style="text-decoration: none; color: #001f3f;">&larr; Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 12px; margin-bottom: 18px; border-radius: 4px;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST" style="max-width: 760px;">
        @csrf

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Petugas yang Melayani</label>
            <input type="text" value="{{ auth()->user()->name }}" readonly
                style="width: 100%; padding: 8px; background-color: #f1f5f9; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 14px;">
            <label for="member_id" style="display: block; font-weight: bold; margin-bottom: 5px;">Anggota Peminjam</label>
            <select name="member_id" id="member_id" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <option value="">-- Pilih Anggota --</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->member_code }} - {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 15px; margin-bottom: 18px;">
            <div style="flex: 1;">
                <label for="borrowing_date" style="display: block; font-weight: bold; margin-bottom: 5px;">Tanggal Pinjam</label>
                <input type="date" name="borrowing_date" id="borrowing_date" required
                    value="{{ old('borrowing_date', date('Y-m-d')) }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="flex: 1;">
                <label for="due_date" style="display: block; font-weight: bold; margin-bottom: 5px;">Jatuh Tempo</label>
                <input type="date" name="due_date" id="due_date" required
                    value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <label style="font-weight: bold;">Daftar Buku yang Dipinjam</label>
                <button type="button" id="add-book-row"
                    style="background-color: #0d6efd; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                    + Tambah Baris Buku
                </button>
            </div>

            @php
                $oldBooks = old('books', [['book_id' => '', 'quantity' => 1]]);
            @endphp

            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; border-color: #ddd;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th>Buku (Sisa Stok)</th>
                        <th style="width: 120px;">Jumlah</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="book-rows">
                    @foreach ($oldBooks as $index => $item)
                        <tr class="book-row">
                            <td>
                                <select name="books[{{ $index }}][book_id]" required
                                    style="width: 100%; padding: 7px; border: 1px solid #ccc; border-radius: 4px;">
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach ($books as $book)
                                        <option value="{{ $book->id }}" {{ ($item['book_id'] ?? '') == $book->id ? 'selected' : '' }}>
                                            {{ $book->title }} (Stok: {{ $book->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="books[{{ $index }}][quantity]" min="1" required
                                    value="{{ $item['quantity'] ?? 1 }}"
                                    style="width: 100%; padding: 7px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="remove-row"
                                    style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit"
            style="background-color: #001f3f; color: white; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Simpan Peminjaman
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tbody = document.getElementById('book-rows');
            const addBtn = document.getElementById('add-book-row');
            let rowIndex = tbody.querySelectorAll('.book-row').length;

            const bookOptionsHtml = `
                <option value="">-- Pilih Buku --</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}">{{ e($book->title) }} (Stok: {{ $book->stock }})</option>
                @endforeach
            `;

            addBtn.addEventListener('click', function () {
                const tr = document.createElement('tr');
                tr.classList.add('book-row');
                tr.innerHTML = `
                    <td>
                        <select name="books[${rowIndex}][book_id]" required
                            style="width: 100%; padding: 7px; border: 1px solid #ccc; border-radius: 4px;">
                            ${bookOptionsHtml}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="books[${rowIndex}][quantity]" min="1" value="1" required
                            style="width: 100%; padding: 7px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                    </td>
                    <td style="text-align: center;">
                        <button type="button" class="remove-row"
                            style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                            Hapus
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
                rowIndex++;
            });

            tbody.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-row')) {
                    if (tbody.querySelectorAll('.book-row').length > 1) {
                        e.target.closest('tr').remove();
                    } else {
                        alert('Minimal harus ada 1 buku yang dipinjam.');
                    }
                }
            });
        });
    </script>
@endsection