@extends('app')
@section('title', 'Data Anggota - Sistem Informasi Perpustakaan')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Data Anggota</h2>
        <a href="{{ route('members.create') }}" style="background-color: #001f3f; color: white; padding: 8px 12px; text-decoration: none; border-radius: 3px;">
            + Tambah Anggota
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

    <form action="{{ route('members.index') }}" method="GET" style="margin-bottom: 15px;">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kode anggota" style="padding: 8px; width: 260px;">
        <button type="submit" style="padding: 8px 12px; cursor: pointer;">Cari</button>
        @if ($search)
            <a href="{{ route('members.index') }}" style="margin-left: 8px;">Reset</a>
        @endif
    </form>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Peminjaman</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $index => $member)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $member->member_code }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->phone ?? '-' }}</td>
                    <td>{{ $member->address ?? '-' }}</td>
                    <td>{{ $member->borrowings_count }}</td>
                    <td>
                        <a href="{{ route('members.show', $member->id) }}">Detail</a> |
                        <a href="{{ route('members.edit', $member->id) }}">Edit</a> |
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin mau hapus anggota ini?');">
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
                    <td colspan="7" style="text-align: center;">Belum ada data anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection