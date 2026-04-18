@extends('layouts.admin')

@section('title', 'Stok Telur')

@section('content')
    <style>
        .stock-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stock-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
        }

        .stock-card span {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stock-card strong {
            font-size: 28px;
            color: #0f172a;
        }

        .grade-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .table-clean tbody tr:hover {
            background: #f8fafc;
        }

        @media (max-width: 768px) {
            .stock-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="topbar">
        <div>
            <h1>Stok Telur</h1>
            <p>Ringkasan stok telur berdasarkan akumulasi data produksi.</p>
        </div>
        <div class="topbar-tag">Modul Admin</div>
    </div>

    <div class="stock-stats">
        <div class="stock-card">
            <span>Total Butir Baik</span>
            <strong>{{ $totalButirBaik }}</strong>
        </div>

        <div class="stock-card">
            <span>Total Telur Retak</span>
            <strong>{{ $totalRetak }}</strong>
        </div>

        <div class="stock-card">
            <span>Total Berat (kg)</span>
            <strong>{{ number_format($totalBerat, 2) }}</strong>
        </div>
    </div>

    <div class="content-card">
        <div class="section-title">
            <div>
                <h2>Stok Berdasarkan Grade</h2>
                <p>Data ini dihitung dari produksi bersih yang sudah dikurangi penjualan per grade.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Grade</th>
                        <th>Total Butir Baik</th>
                        <th>Total Telur Retak</th>
                        <th>Total Berat (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stocks as $stock)
                        <tr>
                            <td>
                                <span class="grade-badge">{{ $stock->grade }}</span>
                            </td>
                            <td>{{ $stock->total_butir_baik }}</td>
                            <td>{{ $stock->total_retak }}</td>
                            <td>{{ number_format($stock->total_berat, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada data stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
