@extends('app')
@section('title', 'Kelola Pengguna - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Kelola Pengguna</h2>
        <a href="{{ route('users.create') }}" style="background-color: #001f3f; color: white; padding: 8px 12px; text-decoration: none; border-radius: 3px;">
            + Tambah Pengguna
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

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><strong>{{ strtoupper($user->role) }}</strong></td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}">Edit</a>
                        @if ($user->id !== auth()->id())
                            |
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin mau hapus pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #d9534f; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline;">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection