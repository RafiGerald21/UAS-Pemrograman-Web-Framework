@extends('app')
@section('title', 'Tambah Pengguna - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Tambah Pengguna Baru</h2>

    @if ($errors->any())
        <div style="color: #d9534f; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" style="max-width: 450px;">
        @csrf
        <div style="margin-bottom: 12px;">
            <label for="name">Nama Lengkap</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="password">Password (minimal 6 karakter)</label><br>
            <input type="password" name="password" id="password" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="role">Role</label><br>
            <select name="role" id="role" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" style="background-color: #001f3f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px;">
            Simpan
        </button>
        <a href="{{ route('users.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection