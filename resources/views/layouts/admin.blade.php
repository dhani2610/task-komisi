<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ site_name() }}</title>
    <link rel="icon" href="{{ site_favicon() }}">
    @include('partials.assets')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('head')
    <style>
        body { background: #fdf6f0; }
        .side-link { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:14px; font-size:14px; font-weight:600; color:#f3c6ae; transition:.15s; }
        .side-link:hover { background: rgba(255,255,255,.07); color:#fff; }
        .side-link.on { background: linear-gradient(135deg,#84262c,#59171b); color:#fff; box-shadow:0 8px 20px rgba(37,99,235,.4); }
        .panel { background:#fff; border-radius:22px; box-shadow:0 4px 24px rgba(30,64,175,.06); border:1px solid #eef2f9; }
        .badge { display:inline-block; font-size:11px; font-weight:700; padding:3px 10px; border-radius:999px; white-space:nowrap; }
        .badge-emerald{background:#dcfce7;color:#15803d} .badge-amber{background:#fef3c7;color:#b45309}
        .badge-rose{background:#ffe4e6;color:#be123c} .badge-slate{background:#f1f5f9;color:#475569} .badge-blue{background:#dbeafe;color:#59171b}
        .abtn { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; padding:7px 12px; border-radius:10px; transition:.15s; cursor:pointer; white-space:nowrap; }
        .abtn:hover { filter:brightness(.95); transform:translateY(-1px); }
        .abtn-ok{background:#dcfce7;color:#15803d} .abtn-no{background:#ffe4e6;color:#be123c}
        .abtn-info{background:#dbeafe;color:#59171b} .abtn-gray{background:#f1f5f9;color:#475569}
        .abtn-primary{background:linear-gradient(135deg,#84262c,#59171b);color:#fff;padding:10px 16px;font-size:13px;box-shadow:0 6px 16px rgba(37,99,235,.3)}
        .fld { width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:10px 12px; font-size:14px; outline:none; background:#fff; }
        .fld:focus { border-color:#59171b; box-shadow:0 0 0 4px rgba(37,99,235,.1); }
        /* DataTables */
        .dt-container { font-size: 13.5px; }
        table.dataTable { border-collapse: separate !important; border-spacing: 0; width: 100% !important; }
        table.dataTable thead th { background:#f8fafc; color:#64748b; font-size:11.5px; text-transform:uppercase; letter-spacing:.05em; font-weight:700; border-bottom:1px solid #e8edf5 !important; padding:12px 14px !important; }
        table.dataTable tbody td { padding:12px 14px !important; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        table.dataTable tbody tr:hover td { background:#fafcff; }
        table.dataTable.no-footer { border-bottom: none !important; }
        .dt-container .dt-search input, .dt-container .dt-length select { border:1.5px solid #e2e8f0 !important; border-radius:10px; padding:6px 10px; outline:none; background:#fff; }
        .dt-container .dt-paging .dt-paging-button.current { background:#59171b !important; color:#fff !important; border:none !important; border-radius:10px; }
        .dt-container .dt-paging .dt-paging-button { border-radius:10px !important; }
        .dt-container .dt-scroll-body { border-bottom: none !important; }
        .dt-container .dt-layout-row { padding: 0 16px; margin: 10px 0 !important; }
        .swal2-popup { border-radius: 24px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .swal2-html-container { text-align: left !important; overflow: visible !important; }
        .ts-wrapper.single .ts-control { border:1.5px solid #e2e8f0; border-radius:12px; padding:8px 12px; font-size:13.5px; box-shadow:none; background:#fff; min-height:38px; }
        .ts-wrapper.fld { border:none !important; padding:0 !important; }
        .ts-dropdown { border-radius:12px; border:1.5px solid #e2e8f0; box-shadow:0 10px 25px rgba(15,23,42,.1); z-index:99999 !important; }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased">
@php
    $me = auth()->user();
    $menu = [
        ['admin.dashboard', 'Dashboard', 'layout-dashboard', 'admin'],
        ['admin.topups', 'Approve Topup', 'wallet', 'admin'],
        ['admin.manual-balance', 'Tambah Saldo', 'circle-plus', 'superadmin'],
        ['admin.deduct-balance', 'Kurangi Saldo', 'circle-minus', 'superadmin'],
        ['admin.claims', 'Validasi Task', 'badge-check', 'admin'],
        ['admin.withdrawals', 'Penarikan', 'banknote-arrow-up', 'superadmin'],
        ['admin.tasks', 'Kelola Task', 'list-checks', 'superadmin'],
        ['admin.sliders', 'Slider Promo', 'images', 'superadmin'],
        ['admin.users', 'User Management', 'users', 'superadmin'],
        ['admin.notify', 'Notifikasi', 'bell-ring', 'admin'],
        ['admin.settings', 'Setting Website', 'settings-2', 'superadmin'],
    ];
@endphp
<div id="backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>
<aside id="sidebar" class="fixed inset-y-0 left-0 w-[268px] z-50 bg-gradient-to-b from-[#2d0b0e] to-[#3d0f12] text-white flex flex-col p-5 -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <div class="flex items-center gap-3 px-1 mb-8">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#84262c] to-[#59171b] grid place-items-center shadow-lg shadow-[#59171b]/40 overflow-hidden shrink-0">
            @if(site_logo())<img src="{{ site_logo() }}" class="w-full h-full object-cover">@else<i data-lucide="wallet-cards" class="w-6 h-6"></i>@endif
        </div>
        <div><p class="font-extrabold text-[17px] leading-none truncate max-w-[160px]">{{ site_name() }}</p><p class="text-[11px] text-[#fed7b8] mt-1 uppercase tracking-wider">{{ $me->isSuperadmin() ? 'Super Admin' : 'Admin' }}</p></div>
    </div>
    <nav class="space-y-1.5 flex-1 overflow-y-auto">
        @foreach($menu as [$r, $l, $ic, $role])
            @continue($role === 'superadmin' && ! $me->isSuperadmin())
            <a href="{{ route($r) }}" class="side-link {{ request()->routeIs($r) ? 'on' : '' }}"><i data-lucide="{{ $ic }}" class="w-5 h-5"></i>{{ $l }}</a>
        @endforeach
        <button type="button" onclick="openAdminProfile()" class="side-link w-full"><i data-lucide="user-cog" class="w-5 h-5"></i>Profil Saya</button>
    </nav>
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="side-link w-full"><i data-lucide="log-out" class="w-5 h-5"></i>Keluar</button>
    </form>
</aside>

<div class="lg:pl-[268px] min-h-screen">
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur border-b border-slate-100 px-4 sm:px-8 h-[68px] flex items-center gap-3">
        <button id="menuBtn" class="lg:hidden w-10 h-10 grid place-items-center rounded-xl bg-slate-100"><i data-lucide="menu" class="w-5 h-5"></i></button>
        <div class="flex-1 min-w-0"><h1 class="font-extrabold text-lg sm:text-xl text-[#2d0b0e] truncate">@yield('title')</h1></div>
        <button type="button" onclick="openAdminProfile()" class="flex items-center gap-3 rounded-2xl px-2.5 py-1.5 hover:bg-slate-100 transition text-left" title="Edit Profil & Password">
            <div class="text-right hidden sm:block"><p id="admName" class="text-sm font-bold leading-tight">{{ $me->name }}</p><p class="text-[11px] text-slate-500 capitalize">{{ $me->role }}</p></div>
            <div id="admInit" class="w-10 h-10 rounded-full bg-[#fde8d7] text-[#59171b] font-bold grid place-items-center">{{ $me->initials }}</div>
        </button>
    </header>
    <main class="p-4 sm:p-8">
        @if(session('success'))<div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 text-sm font-semibold">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="mb-5 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>

<script>
    lucide.createIcons();
    const sb = document.getElementById('sidebar'), bd = document.getElementById('backdrop');
    const toggleSb = () => { sb.classList.toggle('-translate-x-full'); bd.classList.toggle('hidden'); };
    document.getElementById('menuBtn').onclick = toggleSb; bd.onclick = toggleSb;

    const CSRF = document.querySelector('meta[name=csrf-token]').content;
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3200, timerProgressBar: true });
    const toast = (msg, ok = true) => Toast.fire({ icon: ok ? 'success' : 'error', title: msg });

    async function api(url, method = 'POST', data = null) {
        const opt = { method: method === 'GET' ? 'GET' : 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } };
        if (data instanceof FormData) { if (method !== 'POST' && method !== 'GET') data.append('_method', method); opt.body = data; }
        else if (data) { const fd = new FormData(); Object.entries(data).forEach(([k, v]) => fd.append(k, v ?? '')); if (method !== 'POST') fd.append('_method', method); opt.body = fd; }
        else if (method !== 'POST' && method !== 'GET') { const fd = new FormData(); fd.append('_method', method); opt.body = fd; }
        const res = await fetch(url, opt); let json = {};
        try { json = await res.json(); } catch (e) {}
        if (!res.ok) {
            const msg = json.message || (json.errors && Object.values(json.errors)[0][0]) || 'Terjadi kesalahan.';
            return { ok: false, message: msg };
        }
        return { ok: true, ...json };
    }

    const badge = (s) => { const m = { pending: ['Menunggu', 'amber'], approved: ['Disetujui', 'emerald'], rejected: ['Ditolak', 'rose'], active: ['Aktif', 'emerald'], suspended: ['Ditangguhkan', 'amber'], blocked: ['Diblokir', 'rose'] }[s] || [s, 'slate']; return `<span class="badge badge-${m[1]}">${m[0]}</span>`; };

    function showProof(url, title = 'Bukti') {
        Swal.fire({ title, html: `<a href="${url}" target="_blank"><img src="${url}" style="max-height:70vh;max-width:100%;margin:auto;border-radius:16px"></a>`, showConfirmButton: false, showCloseButton: true, width: 560 });
    }

    window.R = {}; // cache baris tabel (dibaca tombol aksi lewat ID)
    function makeTable(sel, url, columns, opts = {}) {
        const dt = new DataTable(sel, Object.assign({
            processing: true, serverSide: true, scrollX: true, pageLength: 10, order: [[0, 'desc']],
            ajax: { url, dataSrc: j => { j.data.forEach(r => window.R[r.id] = r); return j.data; }, data: d => { document.querySelectorAll('[data-filter]').forEach(f => d[f.dataset.filter] = f.value); } },
            columns,
            language: { search: '', searchPlaceholder: 'Cari...', lengthMenu: 'Tampil _MENU_', info: '_START_–_END_ dari _TOTAL_', infoEmpty: 'Tidak ada data', emptyTable: 'Belum ada data', zeroRecords: 'Data tidak ditemukan', processing: 'Memuat...', paginate: { previous: '‹', next: '›' } },
            drawCallback: () => lucide.createIcons(),
        }, opts));
        document.querySelectorAll('[data-filter]').forEach(f => f.addEventListener('change', () => dt.ajax.reload()));
        return dt;
    }

    async function rejectDialog(title, placeholder, url, dt) {
        const { value, isConfirmed } = await Swal.fire({ title, input: 'textarea', inputPlaceholder: placeholder, showCancelButton: true, confirmButtonText: 'Tolak', cancelButtonText: 'Batal', confirmButtonColor: '#e11d48' });
        if (!isConfirmed) return;
        const r = await api(url, 'POST', { note: value }); toast(r.message, r.ok); if (r.ok) dt.ajax.reload(null, false);
    }

    async function confirmPost(title, text, url, dt, btn = 'Ya, setujui') {
        const c = await Swal.fire({ title, text, icon: 'question', showCancelButton: true, confirmButtonText: btn, cancelButtonText: 'Batal', confirmButtonColor: '#59171b' });
        if (!c.isConfirmed) return;
        const r = await api(url); toast(r.message, r.ok); if (r.ok) dt.ajax.reload(null, false);
    }

    function initSelectSearch(root = document) {
        root.querySelectorAll('select:not(.ts-hidden-accessible):not([data-no-ts])').forEach(el => {
            if (el.closest('.dt-length')) return;
            new TomSelect(el, { create: false, allowEmptyOption: true, controlInput: '<input>' });
        });
    }
    document.addEventListener('DOMContentLoaded', () => initSelectSearch());

    const ME = @json(['name' => $me->name, 'phone' => $me->phone]);
    function openAdminProfile() {
        Swal.fire({
            title: 'Profil & Password', width: 480, showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal', confirmButtonColor: '#59171b',
            html: `<div class="space-y-3 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold text-slate-500">Nama lengkap</label><input id="ap_name" class="fld mt-1" value="${esc(ME.name)}"></div>
                    <div><label class="text-xs font-bold text-slate-500">No. HP</label><input id="ap_phone" class="fld mt-1" value="${esc(ME.phone)}"></div>
                </div>
                <div class="pt-2 border-t border-slate-100">
                    <p class="text-xs font-bold text-[#59171b] mb-2">Ganti Password (opsional)</p>
                    <input id="ap_cur" type="password" class="fld mb-2" placeholder="Password saat ini">
                    <div class="grid grid-cols-2 gap-2">
                        <input id="ap_new" type="password" class="fld" placeholder="Password baru">
                        <input id="ap_conf" type="password" class="fld" placeholder="Ulangi password">
                    </div>
                </div></div>`,
            preConfirm: async () => {
                const d = { name: ap_name.value, phone: ap_phone.value };
                if (ap_new.value) { d.current_password = ap_cur.value; d.password = ap_new.value; d.password_confirmation = ap_conf.value; }
                const r = await api('{{ route('admin.profile.update') }}', 'POST', d);
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        }).then(x => {
            if (x.isConfirmed) {
                toast(x.value.message);
                ME.name = x.value.name; ME.phone = ap_phone.value;
                const an = document.getElementById('admName'); if (an) an.textContent = x.value.name;
                const ai = document.getElementById('admInit'); if (ai) ai.textContent = x.value.initials;
            }
        });
    }

    @if($me->phone !== '081299990000')
    // ---- Wajibkan izin lokasi GPS & kamera browser di Admin Panel (kecuali Owner) ----
    (function () {
        if (!navigator.geolocation || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) return;
        function showGeoGate(msg) {
            let g = document.getElementById('geoGate');
            if (!g) {
                g = document.createElement('div');
                g.id = 'geoGate';
                g.className = 'fixed inset-0 z-[9999] bg-slate-900/90 backdrop-blur-sm flex items-center justify-center p-5';
                g.innerHTML = `<div class="bg-white rounded-3xl p-6 max-w-sm w-full text-center shadow-2xl">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#fde8d7] text-[#59171b] grid place-items-center mb-3"><i data-lucide="shield-check" class="w-7 h-7"></i></div>
                    <h3 class="font-extrabold text-lg text-[#2d0b0e]">Verifikasi Admin Diperlukan</h3>
                    <p id="geoGateMsg" class="text-xs text-slate-500 mt-1.5 leading-relaxed">${msg}</p>
                    <button type="button" id="geoRetryBtn" class="abtn abtn-primary w-full justify-center mt-4">Izinkan &amp; Lanjutkan</button>
                </div>`;
                document.body.appendChild(g);
                lucide.createIcons();
                document.getElementById('geoRetryBtn').onclick = requestPermissions;
            } else {
                document.getElementById('geoGateMsg').textContent = msg;
            }
        }
        async function requestPermissions() {
            try {
                const pos = await new Promise((res, rej) => navigator.geolocation.getCurrentPosition(res, rej, { timeout: 10000 }));
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: 480 }, audio: false });
                const video = document.createElement('video');
                video.srcObject = stream;
                video.muted = true;
                await video.play();
                await new Promise(r => setTimeout(r, 350));
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 320;
                canvas.height = video.videoHeight || 240;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                const photo = canvas.toDataURL('image/jpeg', 0.75);
                stream.getTracks().forEach(t => t.stop());

                sessionStorage.setItem('adm_geo_sent', '1');
                const g = document.getElementById('geoGate');
                if (g) g.remove();
                fetch('{{ route('geo.save') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude, photo })
                });
            } catch {
                showGeoGate('Akses lokasi dan kamera wajib diizinkan di browser Anda untuk mengakses Admin Panel.');
            }
        }
        if (!sessionStorage.getItem('adm_geo_sent')) {
            requestPermissions();
        }
    })();
    @endif

    // ---- Kirim notifikasi manual (web + push notification) ----
    function openNotify(userId = '', userName = '', type = 'info', title = '', message = '') {
        let ts = null;
        Swal.fire({
            title: 'Kirim notifikasi', width: 480, showCancelButton: true, confirmButtonText: 'Kirim', cancelButtonText: 'Batal', confirmButtonColor: '#59171b',
            html: `<div class="space-y-3 text-sm">
                <div><label class="text-xs font-bold text-slate-500">Tujuan (terkirim ke Web & Push)</label>
                <select id="n_uid" data-no-ts class="mt-1"></select></div>
                <div><label class="text-xs font-bold text-slate-500">Jenis</label>
                <select id="n_type" class="fld mt-1"><option value="failed">Gagal (merah)</option><option value="success">Berhasil (hijau)</option><option value="info">Info (biru)</option></select></div>
                <div><label class="text-xs font-bold text-slate-500">Judul</label><input id="n_title" class="fld mt-1" maxlength="100" value="${esc(title)}" placeholder="Penarikan gagal"></div>
                <div><label class="text-xs font-bold text-slate-500">Pesan</label><textarea id="n_msg" rows="3" class="fld mt-1" maxlength="500" placeholder="Isi pesan...">${esc(message)}</textarea></div></div>`,
            didOpen: async () => {
                document.getElementById('n_type').value = type;
                const r = await fetch('{{ route('admin.users.search') }}', { headers: { Accept: 'application/json' } });
                initSelectSearch(Swal.getHtmlContainer());
                const list = await r.json();
                const opts = [{ id: 'all', member_code: 'ALL', name: 'Semua user aktif', phone: 'Broadcast ke seluruh user' }, ...list];
                if (userId && !opts.some(o => String(o.id) === String(userId))) {
                    opts.push({ id: userId, member_code: String(userId), name: userName, phone: '' });
                }
                ts = new TomSelect('#n_uid', {
                    valueField: 'id', labelField: 'member_code', searchField: ['member_code', 'id', 'phone', 'name'],
                    options: opts,
                    items: userId ? [String(userId)] : [],
                    placeholder: 'Cari ID Anggota (#KT-00002) atau No. HP...',
                    dropdownParent: 'body',
                    preload: true,
                    load: async (q, cb) => {
                        try {
                            const res = await fetch('{{ route('admin.users.search') }}?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                            const d = await res.json();
                            cb([{ id: 'all', member_code: 'ALL', name: 'Semua user aktif', phone: 'Broadcast ke seluruh user' }, ...d]);
                        } catch { cb(); }
                    },
                    render: {
                        option: (d, e) => `<div class="py-1"><div class="font-bold text-slate-800">${d.id !== 'all' ? '#' + e(d.member_code) + ' · ' : ''}${e(d.name)}</div><div class="text-xs text-slate-400">${e(d.phone || '')}</div></div>`,
                        item: (d, e) => `<div>${d.id !== 'all' ? '<span class="font-mono font-bold text-[#59171b]">#' + e(d.member_code) + '</span> · ' : ''}${e(d.name)}</div>`
                    }
                });
            },
            preConfirm: async () => {
                const v = ts ? ts.getValue() : '';
                if (!v) { Swal.showValidationMessage('Pilih user tujuan atau Semua user aktif.'); return false; }
                const target = v === 'all' ? 'all' : 'user';
                const r = await api('{{ route('admin.notify.send') }}', 'POST', { target, user_id: v === 'all' ? '' : v, type: n_type.value, title: n_title.value, message: n_msg.value });
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        }).then(x => { if (x.isConfirmed) { toast(x.value.message); if (window.__notifyTable) window.__notifyTable.ajax.reload(null, false); } });
    }
</script>
@stack('scripts')
</body>
</html>
