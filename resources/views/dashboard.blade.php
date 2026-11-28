@extends('app')
@section('title', 'Dashboard - Sistem Informasi Perpustakaan')

@section('content')
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kamu login sebagai <strong>{{ auth()->user()->role }}</strong>.</p>
@endsection