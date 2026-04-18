@extends('layouts.admin')

@section('title', 'Penjualan Telur')

@section('content')
    <style>
        .sales-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .sales-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
        }

        .sales-card span {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .sales-card strong {
            font-size: 28px;
            color: #0f172a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        @media (max-width: 768px) {
            .sales-stats,
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="topbar">
        <div>
            <h1>Penjualan Telur</h1>
            <p>Input transaksi penjualan dan lihat riwayat penjualan telur.</p>
        </div>
        <div class="topbar-tag">Modul Admin</div>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="sales-stats">
        <div class="sales-card">
            <span>Total Transaksi</span>
            <strong>{{ $sales->count() }}</strong>
        </div>

        <div class="sales-card">
            <span>Total Telur Terjual</span>
            <strong>{{ $sales->sum('qty') }}</strong>
        </div>

        <div class="sales-card">
            <span>Total Penjualan</span>
            <strong>Rp {{ number_format($sales->sum('total_price'), 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="content-card" style="margin-bottom:24px;">
        <div class="section-title">
            <div>
                <h2>Form Input Penjualan</h2>
                <p>Masukkan data transaksi penjualan telur.</p>
            </div>
        </div>

        <form method="POST" action="/admin/sales">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" class="form-control">
                </div>

                <div class="form-group">
                    <label for="customer_name">Nama Pembeli</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="form-control" placeholder="Masukkan nama pembeli">
                </div>

                <div class="form-group">
                    <label for="grade">Grade</label>
                    <select id="grade" name="grade" class="form-control">
                        <option value="">-- Pilih Grade --</option>
                        @foreach ($grades as $grade)
                            <option value="{{ $grade }}" {{ old('grade') == $grade ? 'selected' : '' }}>
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="qty">Jumlah Terjual</label>
                    <input type="number" id="qty" name="qty" value="{{ old('qty') }}" class="form-control" placeholder="Masukkan jumlah telur terjual">
                </div>

                <div class="form-group">
                    <label for="price_per_item">Harga per Butir</label>
                    <input type="number" step="0.01" id="price_per_item" name="price_per_item" value="{{ old('price_per_item') }}" class="form-control" placeholder="Contoh: 2500">
                </div>
            </div>

            <button type="submit" class="btn-primary">Simpan Penjualan</button>
        </form>
    </div>

    <div class="content-card">
        <div class="section-title">
            <div>
                <h2>Riwayat Penjualan</h2>
                <p>Daftar transaksi penjualan yang sudah tersimpan.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Grade</th>
                        <th>Qty</th>
                        <th>Harga/Butir</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>{{ $sale->tanggal }}</td>
                            <td>{{ $sale->customer_name }}</td>
                            <td>{{ $sale->grade }}</td>
                            <td>{{ $sale->qty }}</td>
                            <td>Rp {{ number_format($sale->price_per_item, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection