extends('app')
@section('title', 'Kategori Buku - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Kategori Buku</h2>
        @can('admin-only')
            <a href="{{ route('categories.create') }}" style="background-color: #001f3f; color: white; padding: 8px 12px; text-decoration: none; border-radius: 3px;">
                + Tambah Kategori
            </a>
        @endcan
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
                <th>Nama Kategori</th>
                <th>Jumlah Buku</th>
                @can('admin-only')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->books_count }}</td>
                    @can('admin-only')
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}">Edit</a>
                            |
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin mau hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #d9534f; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

create.blade.php:

blade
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