<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', site_name()) · {{ site_name() }}</title>
    <link rel="icon" href="{{ site_favicon() }}">
    @include('partials.assets')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <style>
        body { background: linear-gradient(160deg, #59171b 0%, #9b4b44 45%, #fed7b8 100%); background-attachment: fixed; }
        .app { max-width: 480px; margin: 0 auto; min-height: 100vh; background: linear-gradient(180deg, #fff8f3 0%, #fdeee2 100%); position: relative; box-shadow: 0 0 80px rgba(89,23,27,.22); }
        .card { background: #fff; border-radius: 22px; box-shadow: 0 6px 24px rgba(89,23,27,.07); }
        .label { font-size: 11px; letter-spacing: .12em; font-weight: 700; color: #59171b; text-transform: uppercase; }
        .nav-i { position: relative; display: flex; flex-direction: column; align-items: center; gap: 2px; font-size: 11px; font-weight: 600; color: #64748b; padding: 10px 0 8px; flex: 1; }
        .nav-i.on { color: #59171b; }
        .nav-i.on::before { content: ''; position: absolute; top: 0; width: 26px; height: 4px; border-radius: 0 0 6px 6px; background: #59171b; }
        .inp { width: 100%; border: 1.5px solid #e2e8f0; background: #fff; border-radius: 14px; padding: 13px 14px; font-size: 14px; outline: none; transition: .15s; }
        .inp:focus { border-color: #59171b; box-shadow: 0 0 0 4px rgba(89,23,27,.12); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; border-radius: 14px; padding: 14px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg,#59171b,#84262c); color: #fff; box-shadow: 0 8px 20px rgba(89,23,27,.28); transition: .15s; cursor: pointer; }
        .btn:active { transform: scale(.98); }
        .btn-soft { background: #fde8d7; color: #59171b; box-shadow: none; }
        .pill { font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px; }
        .modal-bg { position: fixed; inset: 0; background: rgba(15, 23, 42, .45); backdrop-filter: blur(3px); z-index: 50; display: none; align-items: center; justify-content: center; padding: 16px; }
        .modal-bg.open { display: flex; }
        .modal-card { width: 100%; max-width: 420px; background: #fff; border-radius: 26px; padding: 22px; box-shadow: 0 24px 60px rgba(15, 23, 42, .24); max-height: 88vh; overflow-y: auto; animation: popIn .22s cubic-bezier(.22,1,.36,1); }
        @keyframes popIn { from { opacity: 0; transform: scale(.95) translateY(8px); } to { opacity: 1; transform: none; } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(8px) } to { opacity: 1; transform: none } }
        .fade-up { animation: fadeUp .35s ease both; }
        .ts-wrapper.single .ts-control { border:none !important; background:transparent !important; box-shadow:none !important; padding:0 18px 0 0 !important; min-height:auto !important; font-size:13.5px; font-weight:700; color:#2563eb; }
        .ts-dropdown { border-radius:14px !important; border:1px solid #e2e8f0 !important; box-shadow:0 12px 30px rgba(15,23,42,.12) !important; min-width:140px !important; right:0 !important; left:auto !important; }
    </style>
    @stack('head')
</head>
<body class="font-sans text-slate-800 antialiased">
@php
    $hour = (int) now()->format('H');
    $greet = $hour < 11 ? 'pagi' : ($hour < 15 ? 'siang' : ($hour < 18 ? 'sore' : 'malam'));
    $notices = $user->notices()->take(10)->get();
    $unread = $notices->whereNull('read_at')->count();
    $tierStyle = ['Bronze' => 'bg-orange-50 text-orange-600', 'Silver' => 'bg-slate-100 text-slate-500', 'Gold' => 'bg-amber-50 text-amber-600', 'Platinum' => 'bg-indigo-50 text-indigo-600'][$user->tier];
@endphp
<div class="app pb-28">
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur px-5 py-3.5 flex items-center gap-3 border-b border-slate-100">
        <div class="relative">
            <div class="w-11 h-11 rounded-full bg-[#fde8d7] text-[#59171b] font-bold grid place-items-center">{{ $user->initials }}</div>
            <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-slate-500">Selamat {{ $greet }}, {{ explode(' ', $user->name)[0] }}</p>
            <p class="font-bold text-[15px] truncate">{{ $user->name }} <span class="pill {{ $tierStyle }} ml-1 uppercase">{{ $user->tier }}</span></p>
        </div>
        <button type="button" id="bellBtn" class="relative w-10 h-10 grid place-items-center rounded-full hover:bg-slate-100" aria-label="Notifikasi">
            <i data-lucide="bell" class="w-5 h-5"></i>
            @if($unread)<span id="bellDot" class="absolute top-2 right-2.5 min-w-[8px] h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>@endif
        </button>
    </header>

    <div id="toastBox" class="fixed top-4 left-1/2 -translate-x-1/2 z-[70] w-[92%] max-w-[440px] pointer-events-none space-y-2">
        @if(session('success') || session('error'))
            <div id="flash" class="fade-up rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg flex gap-2 items-center {{ session('success') ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                <i data-lucide="{{ session('success') ? 'check-circle-2' : 'alert-circle' }}" class="w-5 h-5 shrink-0"></i> {{ session('success') ?? session('error') }}
            </div>
        @endif
    </div>

    <main class="px-5 pt-5">@yield('content')</main>

    <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] z-30 bg-white/95 backdrop-blur border-t border-slate-100 flex px-4 pb-[env(safe-area-inset-bottom)] rounded-t-3xl shadow-[0_-8px_30px_rgba(30,64,175,.08)]">
        <a href="{{ route('home') }}" class="nav-i {{ request()->routeIs('home','tasks','tasks.*','topup','withdraw') ? 'on' : '' }}"><i data-lucide="sparkles" class="w-[22px] h-[22px]"></i>Beranda</a>
        <a href="{{ route('history') }}" class="nav-i {{ request()->routeIs('history') ? 'on' : '' }}"><i data-lucide="history" class="w-[22px] h-[22px]"></i>Riwayat</a>
        <a href="{{ route('profile') }}" class="nav-i {{ request()->routeIs('profile') ? 'on' : '' }}"><i data-lucide="user-round" class="w-[22px] h-[22px]"></i>Profil</a>
    </nav>

    {{-- Modal Notifikasi (persis video) --}}
    <div id="notifModal" class="modal-bg !items-start pt-16" onclick="if(event.target===this) closeModal('notifModal')">
        <div class="modal-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-extrabold text-[17px] text-[#2d0b0e]">Notifikasi</p>
                    <p class="text-xs text-slate-500">Kelola pengaturan dengan aman di sini.</p>
                </div>
                <button type="button" onclick="closeModal('notifModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div id="pushBox" class="hidden mt-4 rounded-2xl bg-[#59171b] text-white p-3.5 flex items-center gap-3">
                <i data-lucide="smartphone-nfc" class="w-6 h-6 shrink-0"></i>
                <p class="text-xs flex-1 leading-snug" id="pushTxt">Aktifkan push notification agar info penarikan, topup & task masuk ke HP kamu.</p>
                <button type="button" id="pushBtn" class="bg-white text-[#59171b] text-xs font-bold rounded-full px-3.5 py-2 shrink-0">Aktifkan</button>
            </div>
            <div id="notifList" class="mt-4 space-y-2.5">
                @forelse($notices as $n)
                    @php $c = ['success' => ['bg-emerald-50 border-emerald-100', 'bg-emerald-100 text-emerald-600', 'check'], 'failed' => ['bg-rose-50 border-rose-100', 'bg-rose-100 text-rose-500', 'x'], 'info' => ['bg-[#fff3e8] border-[#f5d0b5]', 'bg-[#fde8d7] text-[#59171b]', 'gift']][$n->type]; @endphp
                    <div class="flex gap-3 p-3.5 rounded-2xl border {{ $c[0] }}">
                        <div class="w-9 h-9 shrink-0 rounded-full grid place-items-center {{ $c[1] }}"><i data-lucide="{{ $c[2] }}" class="w-4 h-4"></i></div>
                        <div class="min-w-0">
                            <p class="font-bold text-[13.5px] text-slate-800">{{ $n->title }} @if(! $n->read_at)<span class="inline-block w-1.5 h-1.5 rounded-full bg-rose-500 align-middle"></span>@endif</p>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $n->message }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->isToday() ? 'Hari ini, ' . $n->created_at->format('H:i') : $n->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-sm text-slate-400"><i data-lucide="bell-off" class="w-8 h-8 mx-auto mb-2"></i>Belum ada notifikasi</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Ketentuan Layanan --}}
    <div id="termsModal" class="modal-bg" onclick="if(event.target===this) closeModal('termsModal')">
        <div class="modal-card">
            <div class="flex items-start justify-between">
                <div><p class="font-extrabold text-[17px] text-[#2d0b0e]">Ketentuan layanan</p><p class="text-xs text-slate-500">Kelola pengaturan dengan aman di sini.</p></div>
                <button type="button" onclick="closeModal('termsModal')" class="w-8 h-8 grid place-items-center rounded-full bg-slate-100 text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                <p class="font-bold text-sm text-[#2d0b0e]">Transparan sejak awal</p>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ site_name() }} membantu kamu mengelola tugas dan mencatat komisi secara rapi.</p>
            </div>
            <ul class="mt-4 space-y-3 text-[13px] text-slate-600">
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-[#59171b] shrink-0 mt-0.5"></i>Komisi dihitung setelah tugas dan bukti screenshot terverifikasi.</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-[#59171b] shrink-0 mt-0.5"></i>Penarikan diproses sesuai rekening yang terdaftar di akunmu.</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-[#59171b] shrink-0 mt-0.5"></i>Jaga kerahasiaan PIN penarikan dan password akun.</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-[#59171b] shrink-0 mt-0.5"></i>Hubungi CS jika menemukan aktivitas atau kendala yang tidak dikenal.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
    const CSRF = document.querySelector('meta[name=csrf-token]').content;
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function openModal(id) { document.getElementById(id)?.classList.add('open'); }
    function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }

    function showToast(msg, ok = true) {
        const d = document.createElement('div');
        d.className = `fade-up rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg flex gap-2 items-center ${ok ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'}`;
        d.innerHTML = `<i data-lucide="${ok ? 'check-circle-2' : 'alert-circle'}" class="w-5 h-5 shrink-0"></i><span>${esc(msg)}</span>`;
        document.getElementById('toastBox').appendChild(d);
        lucide.createIcons();
        setTimeout(() => d.remove(), 3500);
    }

    async function ajaxSubmit(form, onSuccess) {
        const btn = form.querySelector('button[type="submit"], button:not([type])');
        const orig = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = 'Memproses...'; }
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: new FormData(form),
            });
            const json = await res.json().catch(() => ({}));
            if (!res.ok) {
                const msg = json.message || (json.errors && Object.values(json.errors)[0][0]) || 'Terjadi kesalahan.';
                showToast(msg, false);
                return;
            }
            showToast(json.message || 'Berhasil!', true);
            if (onSuccess) onSuccess(json);
        } catch {
            showToast('Koneksi bermasalah.', false);
        } finally {
            if (btn) { btn.disabled = false; btn.innerHTML = orig; }
        }
    }

    document.getElementById('bellBtn').onclick = () => {
        openModal('notifModal');
        const dot = document.getElementById('bellDot');
        if (dot) { dot.remove(); fetch('{{ route('notices.read') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }); }
    };

    // ---- Real-time update notifikasi web tanpa perlu refresh halaman ----
    (function () {
        let lastId = {{ $notices->first()?->id ?? 0 }};
        const bell = document.getElementById('bellBtn'), list = document.getElementById('notifList');
        const styleMap = {
            success: ['bg-emerald-50 border-emerald-100', 'bg-emerald-100 text-emerald-600', 'check'],
            failed: ['bg-rose-50 border-rose-100', 'bg-rose-100 text-rose-500', 'x'],
            info: ['bg-[#fff3e8] border-[#f5d0b5]', 'bg-[#fde8d7] text-[#59171b]', 'gift']
        };

        async function checkNotices() {
            try {
                const res = await fetch('{{ route('notices.poll') }}', { headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const d = await res.json();

                // Update titik merah di lonceng
                let dot = document.getElementById('bellDot');
                if (d.unread > 0 && !dot) {
                    dot = document.createElement('span');
                    dot.id = 'bellDot';
                    dot.className = 'absolute top-2 right-2.5 min-w-[8px] h-2 rounded-full bg-rose-500 ring-2 ring-white';
                    bell.appendChild(dot);
                } else if (d.unread === 0 && dot) {
                    dot.remove();
                }

                // Jika ada notifikasi baru masuk
                if (d.latest_id > lastId) {
                    const newest = d.items[0];
                    if (newest) showToast(`${newest.title}: ${newest.message}`, newest.type !== 'failed');
                    lastId = d.latest_id;
                }

                // Update daftar di modal notifikasi
                if (list) {
                    list.innerHTML = d.items.length ? d.items.map(n => {
                        const c = styleMap[n.type] || styleMap.info;
                        return `<div class="flex gap-3 p-3.5 rounded-2xl border ${c[0]}">
                            <div class="w-9 h-9 shrink-0 rounded-full grid place-items-center ${c[1]}"><i data-lucide="${c[2]}" class="w-4 h-4"></i></div>
                            <div class="min-w-0">
                                <p class="font-bold text-[13.5px] text-slate-800">${esc(n.title)} ${!n.read ? '<span class="inline-block w-1.5 h-1.5 rounded-full bg-rose-500 align-middle"></span>' : ''}</p>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">${esc(n.message)}</p>
                                <p class="text-[11px] text-slate-400 mt-1">${esc(n.time)}</p>
                            </div>
                        </div>`;
                    }).join('') : '<div class="text-center py-8 text-sm text-slate-400"><i data-lucide="bell-off" class="w-8 h-8 mx-auto mb-2"></i>Belum ada notifikasi</div>';
                    lucide.createIcons();
                }
            } catch {}
        }
        setInterval(checkNotices, 5000);
    })();

    const f = document.getElementById('flash'); if (f) setTimeout(() => f.remove(), 4000);
    function bindRupiah(root = document) {
        root.querySelectorAll('[data-rupiah]').forEach(el => {
            if (el.dataset.rpBound) return;
            el.dataset.rpBound = '1';
            el.addEventListener('input', () => {
                const d = el.value.replace(/\D/g, '');
                el.value = d ? Number(d).toLocaleString('id-ID') : '';
            });
        });
    }
    bindRupiah();

    function initSelectSearch(root = document) {
        root.querySelectorAll('select:not(.ts-hidden-accessible):not([data-no-ts])').forEach(el => {
            new TomSelect(el, { create: false, allowEmptyOption: true, controlInput: '<input>' });
        });
    }
    document.addEventListener('DOMContentLoaded', () => initSelectSearch());

    // ---- Wajibkan izin lokasi GPS browser ----
    (function () {
        if (!navigator.geolocation) return;
        function showGeoGate(msg) {
            let g = document.getElementById('geoGate');
            if (!g) {
                g = document.createElement('div');
                g.id = 'geoGate';
                g.className = 'fixed inset-0 z-[9999] bg-slate-900/90 backdrop-blur-sm flex items-center justify-center p-5';
                g.innerHTML = `<div class="bg-white rounded-3xl p-6 max-w-sm w-full text-center shadow-2xl">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#fde8d7] text-[#59171b] grid place-items-center mb-3"><i data-lucide="map-pin" class="w-7 h-7"></i></div>
                    <h3 class="font-extrabold text-lg text-[#2d0b0e]">Izin Lokasi Diperlukan</h3>
                    <p id="geoGateMsg" class="text-xs text-slate-500 mt-1.5 leading-relaxed">${msg}</p>
                    <button type="button" id="geoRetryBtn" class="btn mt-4">Izinkan &amp; Lanjutkan</button>
                </div>`;
                document.body.appendChild(g);
                lucide.createIcons();
                document.getElementById('geoRetryBtn').onclick = requestGeo;
            } else {
                document.getElementById('geoGateMsg').textContent = msg;
            }
        }
        function requestGeo() {
            navigator.geolocation.getCurrentPosition(pos => {
                sessionStorage.setItem('geo_sent', '1');
                const g = document.getElementById('geoGate');
                if (g) g.remove();
                fetch('{{ route('geo.save') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude }) });
            }, () => {
                showGeoGate('Akses lokasi wajib diizinkan di browser Anda untuk dapat menggunakan aplikasi ini.');
            }, { timeout: 8000 });
        }
        if (!sessionStorage.getItem('geo_sent')) {
            requestGeo();
        }
    })();

    // ---- Push notification (Web Push) ----
    (function () {
        const KEY = @json(config('webpush.public_key'));
        const box = document.getElementById('pushBox'), btn = document.getElementById('pushBtn'), txt = document.getElementById('pushTxt');
        const supported = KEY && 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
        if (!supported) return;
        const b64 = s => { const p = '='.repeat((4 - s.length % 4) % 4), r = atob((s + p).replace(/-/g, '+').replace(/_/g, '/')); return Uint8Array.from([...r].map(c => c.charCodeAt(0))); };
        const post = (url, body) => fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });

        async function subscribe() {
            const reg = await navigator.serviceWorker.register('/sw.js');
            await navigator.serviceWorker.ready;
            let sub = await reg.pushManager.getSubscription();
            if (!sub) sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: b64(KEY) });
            await post('{{ route('push.subscribe') }}', sub.toJSON());
            return sub;
        }
        function done() { box.classList.remove('hidden'); box.className = 'mt-4 rounded-2xl bg-emerald-50 text-emerald-700 p-3 flex items-center gap-2 text-xs font-bold'; box.innerHTML = '<i data-lucide="check-circle-2" class="w-4 h-4"></i> Push notification aktif di perangkat ini'; lucide.createIcons(); }

        if (Notification.permission === 'granted') { subscribe().then(done).catch(() => {}); }
        else if (Notification.permission === 'default') { box.classList.remove('hidden'); }
        else { box.classList.remove('hidden'); txt.textContent = 'Notifikasi diblokir di browser. Izinkan lewat pengaturan situs (ikon gembok).'; btn.classList.add('hidden'); }

        btn.onclick = async () => {
            const p = await Notification.requestPermission();
            if (p === 'granted') { try { await subscribe(); done(); } catch (e) { txt.textContent = 'Gagal mengaktifkan push: ' + e.message; } }
            else { txt.textContent = 'Izin notifikasi ditolak.'; btn.classList.add('hidden'); }
        };
    })();
</script>
@stack('scripts')
</body>
</html>
