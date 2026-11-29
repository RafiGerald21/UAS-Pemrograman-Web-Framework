@extends('app')
@section('title', 'Tambah Buku - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Tambah Buku</h2>

    @if ($errors->any())
        <div style="color: #d9534f; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" style="max-width: 450px;">
        @csrf

        <div style="margin-bottom: 12px;">
            <label for="title">Judul Buku</label><br>
            <input type="text" name="title" id="title" value="{{ old('title') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="author">Penulis</label><br>
            <input type="text" name="author" id="author" value="{{ old('author') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="category_id">Kategori</label><br>
            <select name="category_id" id="category_id" style="width: 100%; padding: 8px; box-sizing: border-box;">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @if ($categories->isEmpty())
                <small style="color: #856404;">Belum ada kategori. Minta admin menambahkannya terlebih dahulu.</small>
            @endif
        </div>

        <div style="margin-bottom: 12px;">
            <label for="year">Tahun Terbit</label><br>
            <input type="number" name="year" id="year" value="{{ old('year') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="stock">Stok Buku</label><br>
            <input type="number" name="stock" id="stock" value="{{ old('stock') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <button type="submit" style="background-color: #001f3f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px;">
            Simpan
        </button>
        <a href="{{ route('books.index') }}" style="margin-left: 10px;">Batal</a>
</form>
@endsection