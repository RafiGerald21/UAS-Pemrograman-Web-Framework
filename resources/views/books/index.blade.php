@extends('app')
@section('title', 'Data Buku - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Data Buku</h2>
        <a href="{{ route('books.create') }}" style="background-color: #001f3f; color: white; padding: 8px 12px; text-decoration: none; border-radius: 3px;">
            + Tambah Buku
        </a>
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

    <form action="{{ route('books.index') }}" method="GET" style="margin-bottom: 15px;">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau penulis" style="padding: 8px; width: 260px;">
        <button type="submit" style="padding: 8px 12px; cursor: pointer;">Cari</button>
        @if ($search)
            <a href="{{ route('books.index') }}" style="margin-left: 8px;">Reset</a>
        @endif
    </form>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $index => $book)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
                        {{ $book->stock }}
                        @if ($book->stock === 0)
                            <span style="color: #d9534f; font-weight: bold;">(habis)</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('books.show', $book->id) }}">Detail</a> |
                        <a href="{{ route('books.edit', $book->id) }}">Edit</a> |
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin mau hapus buku ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #d9534f; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection