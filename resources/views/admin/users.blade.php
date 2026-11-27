@extends('layouts.app')

@section('title', __('cargotrace.menu_users'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_users') }}</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/30 bg-sky-500/15 px-3 py-0.5 text-xs font-semibold text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    RBAC Console
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-300">
                Pusat manajemen hak akses pengguna (Role-Based Access Control) untuk Administrator, Operator Logistik, dan Klien Importir.
            </p>
        </div>
        <button type="button" onclick="document.getElementById('create-user-section').scrollIntoView({behavior: 'smooth'})" class="btn-electric text-xs">
            + Tambah Pengguna Baru
        </button>
    </div>

    {{-- 4 Role KPI Summary Cards --}}
    @php
        $totalUsers = $users->count();
        $adminCount = $users->where('role', 'ADMIN')->count();
        $operatorCount = $users->where('role', 'OPERATOR')->count();
        $customerCount = $users->where('role', 'CUSTOMER')->count();
    @endphp
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Total Akun Terdaftar</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-white">{{ $totalUsers }} <span class="text-xs font-normal text-slate-400">Akun</span></p>
            <span class="text-[11px] text-sky-400">Database MySQL Aktif</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Administrator (Sistem)</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-sky-300">{{ $adminCount }} <span class="text-xs font-normal text-slate-400">Supervisor</span></p>
            <span class="text-[11px] text-slate-300">Akses Penuh Seluruh Modul</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Petugas Lapangan (Operator)</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-amber-300">{{ $operatorCount }} <span class="text-xs font-normal text-slate-400">Staff</span></p>
            <span class="text-[11px] text-amber-300/80">Input Kargo, Tracking, & Exception</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Klien Importir (Customer)</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-emerald-300">{{ $customerCount }} <span class="text-xs font-normal text-slate-400">Mitra</span></p>
            <span class="text-[11px] text-emerald-300/80">Pelacakan Khusus Kargo Miliknya</span>
        </div>
    </div>

    {{-- Panduan Hak Akses Ramah Pengguna (Role Permission Guide) --}}
    <div class="glass-panel rounded-3xl p-5 border-l-4 border-l-sky-500">
        <h2 class="text-sm font-bold text-white flex items-center gap-2">
            <span>💡</span> Panduan Hak Akses & Peran (Role-Based Access Control)
        </h2>
        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-3 text-xs">
            <div class="rounded-xl border border-sky-400/20 bg-sky-950/40 p-3 space-y-1">
                <div class="flex items-center gap-1.5 font-bold text-sky-300">
                    <span>🛡️</span> <span>ADMINISTRATOR</span>
                </div>
                <p class="text-slate-300 leading-relaxed">
                    Bertanggung jawab atas tata kelola sistem secara penuh: mengelola akun, mengatur batas delay SLA, mempublikasikan analisis intelijen, memperbarui kamus sentimen, dan mengaudit rekaman aktivitas.
                </p>
            </div>
            <div class="rounded-xl border border-amber-400/20 bg-amber-950/40 p-3 space-y-1">
                <div class="flex items-center gap-1.5 font-bold text-amber-300">
                    <span>📋</span> <span>OPERATOR LOGISTIK</span>
                </div>
                <p class="text-slate-300 leading-relaxed">
                    Staf operasional pelabuhan/gudang: membuat resi pengiriman kargo baru, menambah riwayat checkpoint (daratan/laut/udara), serta mencatat kendala bea cukai / badai cuaca.
                </p>
            </div>
            <div class="rounded-xl border border-emerald-400/20 bg-emerald-950/40 p-3 space-y-1">
                <div class="flex items-center gap-1.5 font-bold text-emerald-300">
                    <span>🏢</span> <span>CUSTOMER (IMPORTIR)</span>
                </div>
                <p class="text-slate-300 leading-relaxed">
                    Klien pemilik barang: hanya memiliki akses baca terbatas (*scoped visibility*) untuk melacak kontainer milik perusahaannya sendiri dan menerima notifikasi update kedatangan.
                </p>
            </div>
        </div>
    </div>

    {{-- Quick Role Filter Tabs & Search --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-700/60 pb-3">
        <div class="flex flex-wrap items-center gap-2" id="user-role-filters">
            <button type="button" onclick="filterUserRole('ALL')" id="filter-all" class="user-role-tab active rounded-xl px-3.5 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm">
                Semua Akun ({{ $totalUsers }})
            </button>
            <button type="button" onclick="filterUserRole('ADMIN')" id="filter-admin" class="user-role-tab rounded-xl px-3.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition bg-ocean-950/60 border border-slate-700">
                🛡️ Administrator ({{ $adminCount }})
            </button>
            <button type="button" onclick="filterUserRole('OPERATOR')" id="filter-operator" class="user-role-tab rounded-xl px-3.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition bg-ocean-950/60 border border-slate-700">
                📋 Operator ({{ $operatorCount }})
            </button>
            <button type="button" onclick="filterUserRole('CUSTOMER')" id="filter-customer" class="user-role-tab rounded-xl px-3.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition bg-ocean-950/60 border border-slate-700">
                🏢 Customer ({{ $customerCount }})
            </button>
        </div>

        <div class="w-full sm:w-64">
            <input
                type="text"
                id="search-users-input"
                oninput="searchUsers(this.value)"
                placeholder="Cari nama, email, perusahaan..."
                class="navy-input py-1.5 text-xs"
            >
        </div>
    </div>

    {{-- Users Table --}}
    <div class="glass-panel rounded-3xl p-5">
        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr>
                        <th>Identitas Pengguna</th>
                        <th>Perusahaan / Mitra</th>
                        <th>Peran (Role)</th>
                        <th>Status Akun</th>
                        <th>Terdaftar Sejak</th>
                        <th class="text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody id="users-tbody">
                    @foreach ($users as $u)
                        @php
                            $roleBg = match($u->role) {
                                'ADMIN' => 'bg-sky-500/20 text-sky-300 border-sky-400/40',
                                'OPERATOR' => 'bg-amber-500/20 text-amber-300 border-amber-400/40',
                                default => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40',
                            };
                            $roleIcon = match($u->role) {
                                'ADMIN' => '🛡️ Admin',
                                'OPERATOR' => '📋 Operator',
                                default => '🏢 Customer',
                            };
                            $initials = strtoupper(substr($u->name, 0, 2));
                        @endphp
                        <tr class="user-row hover:bg-slate-800/30 transition" data-user-role="{{ $u->role }}" data-user-search="{{ strtolower($u->name.' '.$u->email.' '.($u->company_name ?? '')) }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-xl flex items-center justify-center font-bold text-xs bg-slate-800 text-sky-300 border border-slate-700 shadow-sm shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white text-sm">{{ $u->name }}</p>
                                        <p class="notranslate font-mono text-[11px] text-sky-400">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs">
                                <p class="font-semibold text-slate-200">{{ $u->company_name ?: 'Internal CargoTrace' }}</p>
                                <span class="text-[10px] text-slate-400 font-mono">Negara: {{ $u->country_code ?: 'ID' }}</span>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-xs font-bold {{ $roleBg }}">
                                    {{ $roleIcon }}
                                </span>
                            </td>
                            <td>
                                @if ($u->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-500/30 bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span> Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="notranslate text-xs text-slate-400">
                                {{ $u->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="text-right">
                                <button
                                    type="button"
                                    onclick="toggleUserEditModal({{ $u->id }})"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-600 bg-slate-800 px-3 py-1.5 text-xs font-semibold text-slate-200 shadow-sm hover:border-sky-400 hover:text-white transition"
                                >
                                    <span>✏️</span> Edit Akun
                                </button>
                            </td>
                        </tr>

                        {{-- Inline Edit Dropdown Drawer --}}
                        <tr id="user-edit-row-{{ $u->id }}" class="hidden bg-slate-900/90 border-t border-b border-sky-500/30">
                            <td colspan="6" class="p-5">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="space-y-4 max-w-4xl">
                                    @csrf
                                    @method('PUT')
                                    <div class="flex items-center justify-between border-b border-slate-700/60 pb-2">
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-sky-400">
                                            Perbarui Informasi Akun: {{ $u->name }} ({{ $u->email }})
                                        </h3>
                                        <button type="button" onclick="toggleUserEditModal({{ $u->id }})" class="text-xs text-slate-400 hover:text-white">✕ Tutup</button>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        <div>
                                            <label class="navy-label">Nama Lengkap</label>
                                            <input type="text" name="name" value="{{ $u->name }}" required class="navy-input text-xs">
                                        </div>
                                        <div>
                                            <label class="navy-label">Alamat Email</label>
                                            <input type="email" name="email" value="{{ $u->email }}" required class="navy-input notranslate text-xs">
                                        </div>
                                        <div>
                                            <label class="navy-label">Perusahaan / Entitas</label>
                                            <input type="text" name="company_name" value="{{ $u->company_name }}" class="navy-input text-xs">
                                        </div>
                                        <div>
                                            <label class="navy-label">Kode Negara (ISO-2)</label>
                                            <input type="text" name="country_code" value="{{ $u->country_code ?: 'ID' }}" maxlength="2" class="navy-input notranslate text-xs">
                                        </div>
                                        <div>
                                            <label class="navy-label">Peran Pengguna (Role)</label>
                                            <select name="role" required class="navy-input notranslate text-xs">
                                                <option value="ADMIN" @selected($u->role === 'ADMIN')>🛡️ ADMIN (Administrator)</option>
                                                <option value="OPERATOR" @selected($u->role === 'OPERATOR')>📋 OPERATOR (Staf Lapangan)</option>
                                                <option value="CUSTOMER" @selected($u->role === 'CUSTOMER')>🏢 CUSTOMER (Klien Importir)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="navy-label">Status Akun</label>
                                            <select name="is_active" required class="navy-input notranslate text-xs">
                                                <option value="1" @selected($u->is_active)>🟢 Aktif (Bisa Login)</option>
                                                <option value="0" @selected(! $u->is_active)>⚪ Non-Aktif (Blokir Akses)</option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="navy-label">Ganti Password (Kosongkan jika tidak diubah)</label>
                                            <input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter..." class="navy-input text-xs">
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-700/60">
                                        <button type="button" onclick="toggleUserEditModal({{ $u->id }})" class="btn-secondary py-1.5 px-3 text-xs">Batal</button>
                                        <button type="submit" class="btn-electric py-1.5 px-4 text-xs">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Create User Form Section --}}
    <div id="create-user-section" class="glass-panel rounded-3xl p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-700/60 pb-3">
            <div>
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <span>➕</span> Tambah Pengguna Baru (Provision New Account)
                </h2>
                <p class="text-xs text-slate-400">Daftarkan akun pengguna baru ke database MySQL lengkap dengan peran dan kredensial akses.</p>
            </div>
            <span class="rounded bg-sky-500/20 px-2 py-0.5 text-[10px] font-bold text-sky-300">Admin Privilege</span>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="navy-label">Nama Lengkap *</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Pratama" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Alamat Email *</label>
                    <input type="email" name="email" required placeholder="budi@perusahaan.co.id" class="navy-input notranslate text-xs">
                </div>
                <div>
                    <label class="navy-label">Password Sementara *</label>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter..." class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Peran Pengguna (Role) *</label>
                    <select name="role" required class="navy-input notranslate text-xs">
                        <option value="CUSTOMER">🏢 CUSTOMER (Klien Importir)</option>
                        <option value="OPERATOR">📋 OPERATOR (Staf Lapangan)</option>
                        <option value="ADMIN">🛡️ ADMIN (Administrator)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="navy-label">Nama Perusahaan / Organisasi</label>
                    <input type="text" name="company_name" placeholder="Contoh: PT Astra Auto Parts Indonesia" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Kode Negara Domisili</label>
                    <input type="text" name="country_code" value="ID" maxlength="2" placeholder="ID, SG, CN..." class="navy-input notranslate text-xs">
                </div>
                <div>
                    <label class="navy-label">Nomor Kontak / WhatsApp (Opsional)</label>
                    <input type="text" name="phone" placeholder="+62 812-xxxx-xxxx" class="navy-input notranslate text-xs">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="submit" class="btn-electric py-2 px-5 text-xs">
                    + Daftarkan Akun Pengguna
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function toggleUserEditModal(userId) {
        const row = document.getElementById(`user-edit-row-${userId}`);
        if (row) {
            row.classList.toggle('hidden');
        }
    }

    function filterUserRole(role) {
        document.querySelectorAll('.user-role-tab').forEach(t => {
            t.classList.remove('bg-sky-500', 'text-white', 'shadow-sm');
            t.classList.add('bg-ocean-950/60', 'text-slate-300');
        });

        const activeBtn = document.getElementById(`filter-${role.toLowerCase()}`);
        if (activeBtn) {
            activeBtn.classList.add('bg-sky-500', 'text-white', 'shadow-sm');
            activeBtn.classList.remove('bg-ocean-950/60', 'text-slate-300');
        }

        const rows = document.querySelectorAll('.user-row');
        rows.forEach(r => {
            const userRole = r.getAttribute('data-user-role');
            if (role === 'ALL' || userRole === role) {
                r.classList.remove('hidden');
            } else {
                r.classList.add('hidden');
            }
        });
    }

    function searchUsers(query) {
        query = (query || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.user-row');
        rows.forEach(r => {
            const text = r.getAttribute('data-user-search') || '';
            if (!query || text.includes(query)) {
                r.classList.remove('hidden');
            } else {
                r.classList.add('hidden');
            }
        });
    }
</script>
@endpush
