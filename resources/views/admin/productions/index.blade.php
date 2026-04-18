@extends('layouts.admin')

@section('title', 'Data Produksi Telur')

@section('content')
    <style>
        .page-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .mini-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .mini-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
        }

        .mini-card span {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .mini-card strong {
            font-size: 28px;
            color: #0f172a;
        }

        .mini-card small {
            display: block;
            margin-top: 8px;
            color: #94a3b8;
            font-size: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .table-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .badge-soft {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
        }

        .table-clean tbody tr:hover {
            background: #f8fafc;
        }

        .table-clean td, .table-clean th {
            white-space: nowrap;
        }

        .note-box {
            padding: 16px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 1100px) {
            .page-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .mini-stats {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="topbar">
        <div>
            <h1>Produksi Telur</h1>
            <p>Kelola data produksi telur harian dengan tampilan yang lebih rapi dan terstruktur.</p>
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

    <div class="mini-stats">
        <div class="mini-card">
            <span>Total Data Produksi</span>
            <strong>{{ $productions->count() }}</strong>
            <small>Jumlah seluruh data yang sudah tersimpan</small>
        </div>

        <div class="mini-card">
            <span>Total Butir</span>
            <strong>{{ $productions->sum('jumlah_butir') }}</strong>
            <small>Akumulasi butir telur dari semua data</small>
        </div>

        <div class="mini-card">
            <span>Total Telur Retak</span>
            <strong>{{ $productions->sum('telur_retak') }}</strong>
            <small>Akumulasi telur retak yang tercatat</small>
        </div>
    </div>

    <div class="page-grid">
        <div class="content-card">
            <div class="section-title">
                <div>
                    <h2>Form Input Produksi</h2>
                    <p>Masukkan data produksi telur harian secara lengkap.</p>
                </div>
            </div>

            <form method="POST" action="/admin/productions">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="kandang">Kandang</label>
                        <input type="text" id="kandang" name="kandang" value="{{ old('kandang') }}" class="form-control" placeholder="Contoh: Kandang A1">
                    </div>

                    <div class="form-group">
                        <label for="grade">Grade</label>
                        <select id="grade" name="grade" class="form-control">
                            <option value="">-- Pilih Grade --</option>
                            <option value="A" {{ old('grade') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('grade') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('grade') == 'C' ? 'selected' : '' }}>C</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_butir">Jumlah Butir</label>
                        <input type="number" id="jumlah_butir" name="jumlah_butir" value="{{ old('jumlah_butir') }}" class="form-control" placeholder="Masukkan jumlah butir">
                    </div>

                    <div class="form-group">
                        <label for="berat_total">Berat Total (kg)</label>
                        <input type="number" step="0.01" id="berat_total" name="berat_total" value="{{ old('berat_total') }}" class="form-control" placeholder="Contoh: 12.50">
                    </div>

                    <div class="form-group">
                        <label for="telur_retak">Telur Retak</label>
                        <input type="number" id="telur_retak" name="telur_retak" value="{{ old('telur_retak', 0) }}" class="form-control" placeholder="Masukkan jumlah telur retak">
                    </div>
                </div>

                <button type="submit" class="btn-primary">Simpan Data Produksi</button>
            </form>
        </div>

        <div class="content-card">
            <div class="section-title">
                <div>
                    <h2>Ringkasan Modul</h2>
                    <p>Informasi singkat mengenai data produksi.</p>
                </div>
            </div>

            <div class="note-box" style="margin-bottom: 16px;">
                Modul ini dipakai untuk mencatat hasil produksi telur harian berdasarkan tanggal, kandang,
                grade, jumlah butir, berat total, dan jumlah telur retak.
            </div>

            <div class="note-box">
                Setelah data produksi stabil, modul ini bisa disambungkan ke:
                <br>• stok masuk
                <br>• data real-time dari MQTT
                <br>• import Excel
                <br>• analisis klasifikasi C5.0
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="table-title-row">
            <div>
                <h2>Daftar Produksi Telur</h2>
                <p style="color:#64748b; font-size:14px; margin-top:6px;">Riwayat data produksi yang telah tersimpan di sistem.</p>
            </div>
            <span class="badge-soft">{{ $productions->count() }} data</span>
        </div>

        <div class="table-wrap">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kandang</th>
                        <th>Grade</th>
                        <th>Jumlah Butir</th>
                        <th>Berat Total</th>
                        <th>Telur Retak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productions as $production)
                        <tr>
                            <td>{{ $production->tanggal }}</td>
                            <td>{{ $production->kandang }}</td>
                            <td>{{ $production->grade }}</td>
                            <td>{{ $production->jumlah_butir }}</td>
                            <td>{{ $production->berat_total }}</td>
                            <td>{{ $production->telur_retak }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data produksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection