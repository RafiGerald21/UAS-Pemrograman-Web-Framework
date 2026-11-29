@extends('app')
@section('title', 'Edit Anggota - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Edit Anggota</h2>

    @if ($errors->any())
        <div style="color: #d9534f; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('members.update', $member->id) }}" method="POST" style="max-width: 450px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label for="member_code">Kode Anggota</label><br>
            <input type="text" name="member_code" id="member_code" value="{{ old('member_code', $member->member_code) }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="name">Nama Lengkap</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label for="phone">Nomor HP</label><br>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $member->phone) }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="address">Alamat</label><br>
            <textarea name="address" id="address" rows="3" style="width: 100%; padding: 8px; box-sizing: border-box;">{{ old('address', $member->address) }}</textarea>
        </div>

        <button type="submit" style="background-color: #001f3f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px;">
            Update
        </button>
        <a href="{{ route('members.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection