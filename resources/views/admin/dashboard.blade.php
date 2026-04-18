@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ auth()->user()->name }}. Kelola sistem produksi dan penjualan telur dari sini.</p>
        </div>
        <div class="topbar-tag">Status: Aktif</div>
    </div>

    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:18px; margin-bottom:24px;">
        <div class="content-card">
            <div style="font-size:13px; color:#64748b; margin-bottom:10px;">Total User</div>
            <div style="font-size:30px; font-weight:700;">{{ $totalUsers }}</div>
        </div>

        <div class="content-card">
            <div style="font-size:13px; color:#64748b; margin-bottom:10px;">Produksi Hari Ini</div>
            <div style="font-size:30px; font-weight:700;">{{ $todayProduction }}</div>
        </div>

        <div class="content-card">
            <div style="font-size:13px; color:#64748b; margin-bottom:10px;">Stok Tersedia</div>
            <div style="font-size:30px; font-weight:700;">{{ $availableStock }}</div>
        </div>

        <div class="content-card">
            <div style="font-size:13px; color:#64748b; margin-bottom:10px;">Penjualan Hari Ini</div>
            <div style="font-size:30px; font-weight:700;">{{ $todaySales }}</div>
        </div>
    </div>

    <div class="content-card">
        <div class="section-title">
            <div>
                <h2>Ringkasan Sistem</h2>
                <p>Dashboard ini akan menjadi pusat kendali admin untuk seluruh proses bisnis.</p>
            </div>
        </div>

        <p style="color:#64748b; line-height:1.8; font-size:14px;">
            Halaman ini menampilkan ringkasan data utama dari database aktif, mulai dari jumlah user,
            produksi hari ini, stok telur tersedia, dan penjualan harian. Langkah berikutnya yang masuk akal
            adalah menambahkan grafik tren, filter tanggal, dan laporan periodik untuk admin.
        </p>
    </div>

    <style>
        @media (max-width: 992px) {
            div[style*="grid-template-columns:repeat(4, 1fr)"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        @media (max-width: 640px) {
            div[style*="grid-template-columns:repeat(4, 1fr)"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
