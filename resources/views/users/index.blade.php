@extends('layouts.layout')

@section('title', 'Kelola Karyawan')
@section('header_title', 'Kelola Akun Pengguna')

@section('content')
    <div class="glass-card">
        <div class="card-header-action">
            <h3>Daftar Pengguna / Karyawan</h3>
            <button class="btn btn-primary" onclick="openAddModal()">
                <span class="material-icons-round">person_add</span>
                <span>Tambah Karyawan</span>
            </button>
        </div>

        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Alamat Email</th>
                        <th>Hak Akses (Role)</th>
                        <th>Tanggal Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td style="font-weight: 600;">
                                <div class="flex-gap-2">
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'superadmin' ? 'badge-warning' : 'badge-info' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="flex-gap-2">
                                    <button class="btn btn-secondary btn-sm" style="padding: 5px 10px; border-color: rgba(255, 255, 255, 0.1);" 
                                            onclick="openEditModal({{ json_encode($user) }})">
                                        <span class="material-icons-round" style="font-size: 16px;">edit</span>
                                    </button>
                                    
                                    @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 5px 10px;">
                                            <span class="material-icons-round" style="font-size: 16px;">delete</span>
                                        </button>
                                    </form>
                                    @else
                                    <span style="font-size: 11px; color: var(--text-secondary); font-style: italic;">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- User Add/Edit Modal Overlay -->
    <div class="modal-overlay" id="user-modal">
        <div class="glass-card modal-content">
            <div class="flex-between" style="margin-bottom: 24px; border-bottom: 1px solid var(--border-glass); padding-bottom: 12px;">
                <h3 id="modal-title">Tambah Karyawan Baru</h3>
                <button class="btn btn-secondary btn-sm" onclick="closeModal()" style="padding: 4px; border-radius: 50%; border: none;">
                    <span class="material-icons-round">close</span>
                </button>
            </div>

            <form id="user-form" action="{{ route('users.store') }}" method="POST">
                @csrf
                <div id="method-container"></div>
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nama lengkap karyawan" required>
                    @error('name')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="karyawan@email.com" required>
                    @error('email')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <p id="password-help" style="font-size: 11px; color: var(--text-secondary); margin-top: 6px; display: none;">
                        *Kosongkan password jika tidak ingin mengubahnya. Minimum 6 karakter.
                    </p>
                    @error('password')
                        <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="role" class="form-label">Hak Akses (Role)</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="karyawan">Karyawan (Staff)</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>

                <div class="flex-gap-2" style="justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const modal = document.getElementById('user-modal');
        const form = document.getElementById('user-form');
        const modalTitle = document.getElementById('modal-title');
        const methodContainer = document.getElementById('method-container');
        const passwordHelp = document.getElementById('password-help');
        const passwordInput = document.getElementById('password');

        // Form Fields
        const inputName = document.getElementById('name');
        const inputEmail = document.getElementById('email');
        const inputRole = document.getElementById('role');

        function openAddModal() {
            modalTitle.textContent = "Tambah Karyawan Baru";
            form.action = "{{ route('users.store') }}";
            methodContainer.innerHTML = "";
            passwordHelp.style.display = "none";
            passwordInput.required = true;
            passwordInput.placeholder = "••••••••";
            
            // Reset fields
            inputName.value = "";
            inputEmail.value = "";
            passwordInput.value = "";
            inputRole.value = "karyawan";
            
            modal.classList.add('active');
        }

        function openEditModal(user) {
            modalTitle.textContent = "Edit Detail Pengguna";
            form.action = "/users/" + user.id;
            methodContainer.innerHTML = '@method("PUT")';
            passwordHelp.style.display = "block";
            passwordInput.required = false;
            passwordInput.placeholder = "(Tidak berubah)";
            
            // Populate fields
            inputName.value = user.name;
            inputEmail.value = user.email;
            passwordInput.value = "";
            inputRole.value = user.role;
            
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
        }

        // Auto open modal if validation error occurs
        @if ($errors->has('name') || $errors->has('email') || $errors->has('password'))
            modal.classList.add('active');
        @endif
    </script>
@endsection
