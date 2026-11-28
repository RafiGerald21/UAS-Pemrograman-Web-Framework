@extends('app')
@section('title', 'Edit Pengguna - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Edit Pengguna</h2>

    @if ($errors->any())
        <div style="color: #d9534f; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" style="max-width: 450px;">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 12px;">
            <label for="name">Nama Lengkap</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="password">Password Baru (kosongkan jika tidak ingin mengubah)</label><br>
            <input type="password" name="password" id="password" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="role">Role</label><br>
            <select name="role" id="role" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" style="background-color: #001f3f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px;">
            Update
        </button>
        <a href="{{ route('users.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection