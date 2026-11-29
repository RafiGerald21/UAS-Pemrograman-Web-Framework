@extends('app')
@section('title', 'Tambah Kategori - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Tambah Kategori</h2>

    @if ($errors->any())
        <div style="color: #d9534f; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" style="max-width: 450px;">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="name">Nama Kategori</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <button type="submit" style="background-color: #001f3f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px;">
            Simpan
        </button>
        <a href="{{ route('categories.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection