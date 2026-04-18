@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>
    <p>Selamat datang, kamu berhasil login.</p>

    <form method="POST" action="/logout" style="margin-top: 20px;">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection