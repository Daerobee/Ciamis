@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
    <div style="display:flex; justify-content:space-between; gap:16px; align-items:flex-start; flex-wrap:wrap;">
        <div>
            <h2 style="margin-top:0; margin-bottom:8px;">Dashboard User</h2>
            <p style="margin:0; color:#475569; line-height:1.7;">
                Selamat datang, {{ $user->name }}. Akun kamu sudah aktif dan terhubung ke sistem Telur Ciamis.
            </p>
        </div>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px; margin-top:24px;">
        <div style="background:#eff6ff; border-radius:14px; padding:18px;">
            <div style="font-size:13px; color:#1d4ed8; margin-bottom:8px;">Data Produksi Tercatat</div>
            <div style="font-size:28px; font-weight:700; color:#0f172a;">{{ $totalProduction }}</div>
        </div>

        <div style="background:#ecfdf5; border-radius:14px; padding:18px;">
            <div style="font-size:13px; color:#047857; margin-bottom:8px;">Transaksi Penjualan</div>
            <div style="font-size:28px; font-weight:700; color:#0f172a;">{{ $totalSales }}</div>
        </div>
    </div>

    <div style="margin-top:24px; color:#475569; line-height:1.8;">
        Halaman user saat ini sudah bisa dipakai untuk akses dasar setelah login. Kalau perlu, tahap berikutnya
        bisa diarahkan ke riwayat transaksi, status pesanan, atau profil akun.
    </div>
@endsection
