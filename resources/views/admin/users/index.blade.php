@extends('layouts.admin')

@section('title', 'Data User')

@section('content')
    <style>
        .user-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .user-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
        }

        .user-stat-card span {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .user-stat-card strong {
            font-size: 28px;
            color: #0f172a;
        }

        .role-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .role-admin {
            background: #fee2e2;
            color: #991b1b;
        }

        .role-user {
            background: #dcfce7;
            color: #166534;
        }

        .table-clean tbody tr:hover {
            background: #f8fafc;
        }

        @media (max-width: 768px) {
            .user-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="topbar">
        <div>
            <h1>Data User</h1>
            <p>Kelola dan pantau seluruh akun yang terdaftar pada sistem.</p>
        </div>
        <div class="topbar-tag">Modul Admin</div>
    </div>

    <div class="user-stats">
        <div class="user-stat-card">
            <span>Total User</span>
            <strong>{{ $users->count() }}</strong>
        </div>

        <div class="user-stat-card">
            <span>Total Admin</span>
            <strong>{{ $users->where('role', 'admin')->count() }}</strong>
        </div>

        <div class="user-stat-card">
            <span>Total User Biasa</span>
            <strong>{{ $users->where('role', 'user')->count() }}</strong>
        </div>
    </div>

    <div class="content-card">
        <div class="section-title">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>Lihat data akun yang sudah terdaftar di sistem.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === 'admin')
                                    <span class="role-badge role-admin">Admin</span>
                                @else
                                    <span class="role-badge role-user">User</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection