@extends('layouts.layout')

@section('title', 'Catat Transaksi')
@section('header_title', 'Catat Mutasi Barang')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="glass-card">
            <div style="margin-bottom: 24px; border-bottom: 1px solid var(--border-glass); padding-bottom: 12px;">
                <h3>Form Registrasi Barang Masuk / Keluar</h3>
                <p style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">
                    Catat pergerakan barang secara detail untuk sesi kerja Anda.
                </p>
            </div>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <!-- Barang -->
                <div class="form-group">
                    <label for="barang_id" class="form-label">Pilih Barang</label>
                    <select id="barang_id" name="barang_id" class="form-control" required onchange="updateStockPreview()">
                        <option value="" disabled selected>-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" data-stok="{{ $barang->jumlah_barang }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                #{{ $barang->nomer_barang }} - {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    <!-- Stok Preview Widget -->
                    <div id="stok-preview" style="font-size: 13px; color: var(--text-secondary); margin-top: 8px; display: none; align-items: center; gap: 6px;">
                        <span class="material-icons-round" style="font-size: 16px;">inventory</span>
                        <span>Stok Saat Ini: <strong id="preview-value" style="color: var(--text-primary);">0</strong> unit</span>
                    </div>
                    @error('barang_id')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tipe Mutasi -->
                <div class="form-group">
                    <label class="form-label">Jenis Transaksi</label>
                    <div style="display: flex; gap: 24px; margin-top: 8px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="jenis_transaksi" value="masuk" style="accent-color: var(--primary); scale: 1.2;" {{ old('jenis_transaksi', 'masuk') === 'masuk' ? 'checked' : '' }} required>
                            <span>Barang Masuk (+)</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="jenis_transaksi" value="keluar" style="accent-color: var(--primary); scale: 1.2;" {{ old('jenis_transaksi') === 'keluar' ? 'checked' : '' }} required>
                            <span>Barang Keluar (-)</span>
                        </label>
                    </div>
                    @error('jenis_transaksi')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Jumlah -->
                <div class="form-group">
                    <label for="jumlah_barang" class="form-label">Jumlah Barang</label>
                    <input type="number" id="jumlah_barang" name="jumlah_barang" class="form-control" placeholder="Banyak barang yang dipindahkan" min="1" value="{{ old('jumlah_barang') }}" required>
                    @error('jumlah_barang')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal Transaksi -->
                <div class="form-group">
                    <label for="tanggal" class="form-label">Tanggal Transaksi (Masuk/Keluar)</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    @error('tanggal')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <!-- Sesi -->
                    <div class="form-group">
                        <label for="session" class="form-label">Session Kerja (Shift INT)</label>
                        <input type="number" id="session" name="session" class="form-control" placeholder="Contoh: 1" min="1" value="{{ old('session', 1) }}" required>
                        @error('session')
                            <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Date Session -->
                    <div class="form-group">
                        <label for="date_session" class="form-label">Date Session (Tanggal Sesi)</label>
                        <input type="date" id="date_session" name="date_session" class="form-control" value="{{ old('date_session', date('Y-m-d')) }}" required>
                        @error('date_session')
                            <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex-gap-2" style="justify-content: flex-end; margin-top: 24px;">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons-round">save</span>
                        <span>Simpan Transaksi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function updateStockPreview() {
            const select = document.getElementById('barang_id');
            const previewContainer = document.getElementById('stok-preview');
            const previewValue = document.getElementById('preview-value');
            
            if (select.selectedIndex > 0) {
                const selectedOption = select.options[select.selectedIndex];
                const stok = selectedOption.getAttribute('data-stok');
                previewValue.textContent = stok;
                previewContainer.style.display = 'flex';
            } else {
                previewContainer.style.display = 'none';
            }
        }
        
        // Run once on load
        document.addEventListener('DOMContentLoaded', updateStockPreview);
    </script>
@endsection
