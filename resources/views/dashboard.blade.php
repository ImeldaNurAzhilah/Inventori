@extends('layouts.layout')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
    <!-- Dashboard Stats Grid -->
    <div class="stats-grid">
        <!-- Stat Card 1 -->
        <div class="glass-card stat-card">
            <div>
                <span class="stat-label">Total Barang</span>
                <div class="stat-number">{{ $totalItems }}</div>
            </div>
            <div class="stat-icon primary">
                <span class="material-icons-round">inventory_2</span>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="glass-card stat-card">
            <div>
                <span class="stat-label">Stok Kosong</span>
                <div class="stat-number">{{ $outOfStock }}</div>
            </div>
            <div class="stat-icon danger">
                <span class="material-icons-round">warning_amber</span>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="glass-card stat-card">
            <div>
                <span class="stat-label">Barang Masuk</span>
                <div class="stat-number">{{ $totalMasuk }}</div>
            </div>
            <div class="stat-icon success">
                <span class="material-icons-round">trending_up</span>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="glass-card stat-card">
            <div>
                <span class="stat-label">Barang Keluar</span>
                <div class="stat-number">{{ $totalKeluar }}</div>
            </div>
            <div class="stat-icon secondary">
                <span class="material-icons-round">trending_down</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions and Recent Activity -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Recent Transactions -->
        <div class="glass-card">
            <div class="card-header-action">
                <h3>Transaksi Terakhir</h3>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
                    <span>Lihat Semua</span>
                    <span class="material-icons-round" style="font-size: 14px;">arrow_forward</span>
                </a>
            </div>

            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Petugas</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTrans as $trans)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $trans->barang->nama_barang }}</div>
                                    <div style="font-size: 12px; color: var(--text-secondary);">#{{ $trans->barang->nomer_barang }}</div>
                                </td>
                                <td>{{ $trans->user->name }}</td>
                                <td>
                                    <span class="badge {{ $trans->jenis_transaksi === 'masuk' ? 'badge-success' : 'badge-danger' }}">
                                        {{ $trans->jenis_transaksi }}
                                    </span>
                                </td>
                                <td style="font-weight: 700;">{{ $trans->jumlah_barang }}</td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($trans->tanggal)->format('d M Y') }}</div>
                                    <div style="font-size: 12px; color: var(--text-secondary);">{{ $trans->waktu }} (Shift {{ $trans->session }})</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 40px 0;">
                                    Belum ada transaksi yang tercatat hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Action Sidebar Widget -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="glass-card" style="display: flex; flex-direction: column; gap: 16px;">
                <h3>Menu Cepat</h3>
                <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5;">
                    Gunakan pintasan di bawah untuk mencatat mutasi barang masuk/keluar atau mengelola stok dengan cepat.
                </p>
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary" style="justify-content: center;">
                    <span class="material-icons-round">post_add</span>
                    <span>Catat Transaksi</span>
                </a>
                
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('barang.index') }}" class="btn btn-secondary" style="justify-content: center; border-color: rgba(255, 255, 255, 0.1);">
                    <span class="material-icons-round">add_circle_outline</span>
                    <span>Kelola Stok Barang</span>
                </a>
                @endif
            </div>

            <div class="glass-card" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.08) 0%, rgba(6, 182, 212, 0.08) 100%);">
                <h3>Informasi Sesi</h3>
                <div style="margin-top: 12px; font-size: 13px; display: flex; flex-direction: column; gap: 8px;">
                    <div class="flex-between">
                        <span style="color: var(--text-secondary);">Peran Anda:</span>
                        <span class="badge badge-info">{{ auth()->user()->role }}</span>
                    </div>
                    <div class="flex-between">
                        <span style="color: var(--text-secondary);">Server DB:</span>
                        <span style="color: var(--success); font-weight: 600;">Neon Cloud</span>
                    </div>
                    <div class="flex-between">
                        <span style="color: var(--text-secondary);">Waktu Server:</span>
                        <span>{{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
