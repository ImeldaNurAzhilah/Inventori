@extends('layouts.layout')

@section('title', 'Daftar Barang')
@section('header_title', 'Kelola Daftar Barang')

@section('content')
    <div class="glass-card">
        <div class="card-header-action">
            <h3>Daftar Inventaris</h3>
            @if(auth()->user()->isSuperAdmin())
            <button class="btn btn-primary" onclick="openAddModal()">
                <span class="material-icons-round">add</span>
                <span>Tambah Barang</span>
            </button>
            @endif
        </div>

        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nomer Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori (Jenis)</th>
                        <th>Stok Terkini</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $barang)
                        <tr>
                            <td style="font-family: var(--font-heading); font-weight: 600; font-size: 15px; color: #c084fc;">
                                #{{ $barang->nomer_barang }}
                            </td>
                            <td style="font-weight: 500;">{{ $barang->nama_barang }}</td>
                            <td>
                                <span class="badge badge-info">{{ $barang->jenis_barang }}</span>
                            </td>
                            <td style="font-weight: 700; font-size: 16px; color: {{ $barang->jumlah_barang == 0 ? 'var(--danger)' : 'var(--text-primary)' }}">
                                {{ $barang->jumlah_barang }}
                            </td>
                            @if(auth()->user()->isSuperAdmin())
                            <td>
                                <div class="flex-gap-2">
                                    <button class="btn btn-secondary btn-sm" style="padding: 5px 10px; border-color: rgba(255, 255, 255, 0.1);" 
                                            onclick="openEditModal({{ json_encode($barang) }})">
                                        <span class="material-icons-round" style="font-size: 16px;">edit</span>
                                    </button>
                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px;">
                                            <span class="material-icons-round" style="font-size: 16px;">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isSuperAdmin() ? 5 : 4 }}" style="text-align: center; color: var(--text-secondary); padding: 40px 0;">
                                Belum ada barang di inventaris.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->isSuperAdmin())
    <!-- Add / Edit Modal Overlay -->
    <div class="modal-overlay" id="barang-modal">
        <div class="glass-card modal-content">
            <div class="flex-between" style="margin-bottom: 24px; border-bottom: 1px solid var(--border-glass); padding-bottom: 12px;">
                <h3 id="modal-title">Tambah Barang Baru</h3>
                <button class="btn btn-secondary btn-sm" onclick="closeModal()" style="padding: 4px; border-radius: 50%; border: none;">
                    <span class="material-icons-round">close</span>
                </button>
            </div>

            <form id="barang-form" action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div id="method-container"></div>
                
                <div class="form-group">
                    <label for="nomer_barang" class="form-label">Nomer Barang (Kode unik INT)</label>
                    <input type="number" id="nomer_barang" name="nomer_barang" class="form-control" placeholder="Contoh: 1005" required>
                    @error('nomer_barang')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" class="form-control" placeholder="Nama barang lengkap" required>
                    @error('nama_barang')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_barang" class="form-label">Jenis Barang (Kategori)</label>
                    <select id="jenis_barang" name="jenis_barang" class="form-control" required>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                        <option value="Pakaian">Pakaian</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="jumlah_barang" class="form-label">Jumlah Awal (Stok)</label>
                    <input type="number" id="jumlah_barang" name="jumlah_barang" class="form-control" placeholder="0" min="0" required>
                    @error('jumlah_barang')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex-gap-2" style="justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-submit-modal">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endsection

@section('scripts')
    @if(auth()->user()->isSuperAdmin())
    <script>
        const modal = document.getElementById('barang-modal');
        const form = document.getElementById('barang-form');
        const modalTitle = document.getElementById('modal-title');
        const methodContainer = document.getElementById('method-container');
        const btnSubmit = document.getElementById('btn-submit-modal');

        // Form Fields
        const inputNomer = document.getElementById('nomer_barang');
        const inputNama = document.getElementById('nama_barang');
        const inputJenis = document.getElementById('jenis_barang');
        const inputJumlah = document.getElementById('jumlah_barang');

        function openAddModal() {
            modalTitle.textContent = "Tambah Barang Baru";
            form.action = "{{ route('barang.store') }}";
            methodContainer.innerHTML = "";
            
            // Reset fields
            inputNomer.value = "";
            inputNomer.disabled = false;
            inputNama.value = "";
            inputJenis.value = "Elektronik";
            inputJumlah.value = "0";
            inputJumlah.disabled = false;
            
            modal.classList.add('active');
        }

        function openEditModal(barang) {
            modalTitle.textContent = "Edit Detail Barang";
            form.action = "/barang/" + barang.id;
            methodContainer.innerHTML = '@method("PUT")';
            
            // Populate fields
            inputNomer.value = barang.nomer_barang;
            inputNomer.disabled = false;
            inputNama.value = barang.nama_barang;
            inputJenis.value = barang.jenis_barang;
            inputJumlah.value = barang.jumlah_barang;
            // Kita izinkan edit stock, tapi transaksi log adalah cara yang direkomendasikan
            inputJumlah.disabled = false;
            
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
        }

        // Auto open modal if validation error occurs
        @if ($errors->has('nomer_barang') || $errors->has('nama_barang') || $errors->has('jumlah_barang'))
            modal.classList.add('active');
        @endif
    </script>
    @endif
@endsection
