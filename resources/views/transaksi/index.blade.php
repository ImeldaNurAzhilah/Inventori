@extends('layouts.layout')

@section('title', 'Riwayat Transaksi')
@section('header_title', 'Riwayat Transaksi Barang')

@section('content')
    <div class="glass-card">
        <div class="card-header-action">
            <h3>Log Aktivitas Masuk / Keluar</h3>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <span class="material-icons-round">post_add</span>
                <span>Catat Transaksi</span>
            </a>
        </div>

        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nomer & Nama Barang</th>
                        <th>Kategori</th>
                        <th>Petugas Penginput</th>
                        <th>Jenis Mutasi</th>
                        <th>Jumlah Barang</th>
                        <th>Waktu Transaksi</th>
                        <th>Sesi Kerja (Shift)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trans)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $trans->barang->nama_barang }}</div>
                                <div style="font-size: 12px; color: var(--text-secondary);">Kode: #{{ $trans->barang->nomer_barang }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $trans->barang->jenis_barang }}</span>
                            </td>
                            <td style="font-weight: 500;">
                                <div class="flex-gap-2">
                                    <span class="material-icons-round" style="font-size: 16px; color: var(--text-secondary);">account_circle</span>
                                    <span>{{ $trans->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $trans->jenis_transaksi === 'masuk' ? 'badge-success' : 'badge-danger' }}">
                                    {{ $trans->jenis_transaksi === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td style="font-weight: 700; font-size: 15px;">
                                {{ $trans->jumlah_barang }}
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ \Carbon\Carbon::parse($trans->tanggal)->format('d M Y') }}</div>
                                <div style="font-size: 12px; color: var(--text-secondary);">Pukul {{ $trans->waktu }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">Shift {{ $trans->session }}</div>
                                <div style="font-size: 12px; color: var(--text-secondary);">Tgl Sesi: {{ \Carbon\Carbon::parse($trans->date_session)->format('d/m/Y') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 40px 0;">
                                Belum ada riwayat transaksi mutasi barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
