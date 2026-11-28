@extends('app')
@section('title', 'Login - Sistem Informasi Perpustakaan')

@section('content')
    <div style="max-width: 400px; margin: 40px auto; border: 1px solid #ccc; padding: 20px; border-radius: 5px;">
        <h2 style="margin-top: 0;">Login Petugas / Admin</h2>

        @if ($errors->any())
            <div style="color: #d9534f; margin-bottom: 15px; font-size: 14px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label for="email">Email</label><br>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="password">Password</label><br>
                <input type="password" name="password" id="password" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 10px; background-color: #001f3f; color: white; border: none; border-radius: 3px; cursor: pointer;">
                Masuk
            </button>
        </form>
    </div>
@endsection