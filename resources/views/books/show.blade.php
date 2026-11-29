@extends('app')
@section('title', 'Detail Buku - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Detail Buku</h2>

    <table cellpadding="6" cellspacing="0">
        <tr><td><strong>Judul</strong></td><td>: {{ $book->title }}</td></tr>
        <tr><td><strong>Penulis</strong></td><td>: {{ $book->author }}</td></tr>
        <tr><td><strong>Kategori</strong></td><td>: {{ $book->category->name ?? '-' }}</td></tr>
        <tr><td><strong>Tahun Terbit</strong></td><td>: {{ $book->year }}</td></tr>
        <tr><td><strong>Stok Tersedia</strong></td><td>: {{ $book->stock }}</td></tr>
        <tr><td><strong>Sedang Dipinjam</strong></td><td>: {{ $onLoan }}</td></tr>
    </table>

    <p style="margin-top: 15px;">
        <a href="{{ route('books.edit', $book->id) }}">Edit</a> |
        <a href="{{ route('books.index') }}">Kembali</a>
    </p>
@endsection