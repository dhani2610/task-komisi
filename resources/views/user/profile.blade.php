@extends('layouts.user')
@section('title', 'Profil')
@section('content')
@php $tierStyle = ['Bronze' => 'bg-orange-50 text-orange-600', 'Silver' => 'bg-slate-100 text-slate-500', 'Gold' => 'bg-amber-50 text-amber-600', 'Platinum' => 'bg-indigo-50 text-indigo-600'][$user->tier]; @endphp
<div class="flex items-start justify-between">
    <div>
        <p class="label">Pusat akun</p>
        <h1 class="text-[28px] font-extrabold text-[#2d0b0e] leading-tight">Profil saya</h1>
    </div>
    <button type="button" onclick="openModal('editProfileModal')" class="w-9 h-9 rounded-full bg-white shadow-sm grid place-items-center text-slate-600 mt-2" title="Edit Profil"><i data-lucide="menu" class="w-5 h-5"></i></button>
</div>

{{-- Card Profil (tanpa tulisan KYC terverifikasi) --}}
<div class="card p-5 mt-4 flex items-center gap-4 relative">
    <div class="w-[62px] h-[62px] rounded-full bg-[#fde8d7] text-[#59171b] font-extrabold text-xl grid place-items-center shrink-0">{{ $user->initials }}</div>
    <div class="flex-1 min-w-0">
        <p class="font-extrabold text-[17px] text-[#2d0b0e] truncate">{{ $user->name }}</p>
        <p class="text-xs text-slate-500 mt-0.5">ID Anggota #{{ $user->member_code }} · {{ $user->phone }}</p>
    </div>
    <span class="pill {{ $tierStyle }} shrink-0">{{ $user->tier }}</span>
</div>

{{-- Card Saldo --}}
<div class="card mt-3.5 overflow-hidden">
    <div class="p-5 flex items-start justify-between">
        <div><p class="text-xs text-slate-500">Saldo tersedia</p><p class="text-[28px] font-extrabold text-[#2d0b0e] mt-1">{{ rupiah($user->balance) }}</p></div>
        <button type="button" onclick="openModal('topupModal')" class="w-11 h-11 rounded-2xl bg-[#fff3e8] text-[#59171b] grid place-items-center"><i data-lucide="wallet" class="w-5 h-5"></i></button>
    </div>
    <div class="grid grid-cols-2 border-t border-slate-100">
        <div class="p-4 border-r border-slate-100"><p class="text-[11px] text-slate-500">Dana dibekukan</p><p class="font-extrabold text-sm mt-1">{{ rupiah($user->held) }}</p></div>
        <div class="p-4"><p class="text-[11px] text-slate-500">Skor kredit</p><p class="font-extrabold text-sm mt-1 text-emerald-600">{{ $user->credit_score }} <span class="text-slate-400 font-medium">/100</span> ✓</p></div>
    </div>
</div>

{{-- 2 Tombol Utama (persis video: + Isi ulang & ↗ Tarik saldo) --}}
<div class="grid grid-cols-2 gap-3 mt-3.5">
    <button type="button" onclick="openModal('topupModal')" class="card !rounded-2xl py-3.5 px-4 font-bold text-sm text-[#2d0b0e] flex items-center justify-center gap-2 hover:bg-slate-50"><i data-lucide="plus" class="w-4 h-4"></i>Isi ulang</button>
    <button type="button" onclick="openModal('withdrawModal')" class="btn !rounded-2xl !py-3.5"><i data-lucide="arrow-up-right" class="w-4 h-4"></i>Tarik saldo</button>
</div>

{{-- Pengaturan Akun (persis video) --}}
<div class="flex items-center justify-between mt-7 mb-2.5">
    <h2 class="text-[17px] font-extrabold text-[#2d0b0e]">Pengaturan akun</h2>
    <span class="text-[10px] font-bold tracking-wider text-slate-400">AMAN &amp; PRIVAT</span>
</div>
<div class="card divide-y divide-slate-100 overflow-hidden">
    <button type="button" onclick="openModal('bankModal')" class="w-full p-4 flex items-center gap-3.5 text-left hover:bg-slate-50 transition">
        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 grid place-items-center shrink-0"><i data-lucide="credit-card" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-sm text-[#2d0b0e]">Rekening penarikan</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $user->bank_account_number ? $user->bank_name . ' •••• ' . substr($user->bank_account_number, -4) : 'Belum diatur' }}</p>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
    </button>
    <button type="button" onclick="openModal('pinModal')" class="w-full p-4 flex items-center gap-3.5 text-left hover:bg-slate-50 transition">
        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 grid place-items-center shrink-0"><i data-lucide="lock" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-sm text-[#2d0b0e]">PIN penarikan</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $user->pin_updated_at ? 'Terakhir diubah ' . $user->pin_updated_at->locale('id')->translatedFormat('d M Y') : 'Atur PIN 6 digit untuk keamanan' }}</p>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
    </button>
    <button type="button" onclick="openModal('passModal')" class="w-full p-4 flex items-center gap-3.5 text-left hover:bg-slate-50 transition">
        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 grid place-items-center shrink-0"><i data-lucide="shield-check" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-sm text-[#2d0b0e]">Password akun</p>
            <p class="text-xs text-slate-400 mt-0.5">Jaga akun tetap aman</p>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
    </button>
</div>

{{-- Bantuan & Kebijakan (persis video) --}}
<h2 class="text-[17px] font-extrabold text-[#2d0b0e] mt-6 mb-2.5">Bantuan &amp; kebijakan</h2>
<div class="card divide-y divide-slate-100 overflow-hidden">
    <button type="button" onclick="openModal('csModal')" class="w-full p-4 flex items-center gap-3.5 text-left hover:bg-slate-50 transition">
        <div class="w-10 h-10 rounded-xl bg-[#fff3e8] text-[#59171b] grid place-items-center shrink-0"><i data-lucide="headphones" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-sm text-[#2d0b0e]">Hubungi CS</p>
            <p class="text-xs text-slate-400 mt-0.5">Online • balas kurang dari 5 menit</p>
        </div>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
    </button>
    <button type="button" onclick="openModal('termsModal')" class="w-full p-4 flex items-center gap-3.5 text-left hover:bg-slate-50 transition">
        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 grid place-items-center shrink-0"><i data-lucide="help-circle" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0"><p class="font-bold text-sm text-[#2d0b0e]">Syarat &amp; ketentuan layanan</p></div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
    </button>
</div>

<form method="POST" action="{{ route('logout') }}" class="mt-4" id="logoutForm">
    @csrf
    <button class="w-full card !rounded-2xl p-4 flex items-center justify-center gap-2 font-bold text-rose-500 hover:bg-rose-50 transition"><i data-lucide="log-out" class="w-[18px] h-[18px]"></i>Keluar akun</button>
</form>
<p class="text-center text-[11px] text-slate-400 mt-3">{{ site_name() }} • Versi 1.0.0</p>

{{-- Modal Rekening Penarikan (persis video) --}}
<div id="bankModal" class="modal-bg" onclick="if(event.target===this) closeModal('bankModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div><p class="font-extrabold text-[18px] text-[#2d0b0e]">Rekening penarikan</p><p class="text-xs text-slate-500 mt-0.5">Kelola pengaturan dengan aman di sini.</p></div>
            <button type="button" onclick="closeModal('bankModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('profile.bank') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { closeModal('bankModal'); setTimeout(() => location.reload(), 800); })">
            <div><label class="text-xs font-bold text-slate-700">Nama bank</label>
                <input name="bank_name" list="banks" value="{{ $user->bank_name }}" required class="inp mt-1.5" placeholder="BCA">
                <datalist id="banks">@foreach(['BCA','BRI','BNI','Mandiri','BSI','CIMB Niaga','Permata','BTN','Danamon','OCBC NISP','Maybank','SeaBank','Bank Jago'] as $b)<option value="{{ $b }}">@endforeach</datalist></div>
            <div><label class="text-xs font-bold text-slate-700">Nomor rekening</label>
                <input name="bank_account_number" inputmode="numeric" value="{{ $user->bank_account_number }}" required class="inp mt-1.5" placeholder="1234567890"></div>
            <div><label class="text-xs font-bold text-slate-700">Nama pemilik rekening</label>
                <input name="bank_account_name" value="{{ $user->bank_account_name }}" required class="inp mt-1.5" placeholder="Sesuai buku tabungan"></div>
            <button type="submit" class="btn">Simpan rekening</button>
        </form>
    </div>
</div>

{{-- Modal PIN Penarikan --}}
<div id="pinModal" class="modal-bg" onclick="if(event.target===this) closeModal('pinModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div><p class="font-extrabold text-[18px] text-[#2d0b0e]">PIN penarikan</p><p class="text-xs text-slate-500 mt-0.5">Kelola pengaturan dengan aman di sini.</p></div>
            <button type="button" onclick="closeModal('pinModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('profile.pin') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { closeModal('pinModal'); setTimeout(() => location.reload(), 800); })">
            <div><label class="text-xs font-bold text-slate-700">PIN baru (6 digit angka)</label>
                <input type="password" name="pin" inputmode="numeric" maxlength="6" required class="inp mt-1.5 tracking-[.3em] font-bold" placeholder="••••••"></div>
            <button type="submit" class="btn">Simpan PIN</button>
        </form>
    </div>
</div>

{{-- Modal Ubah Password Akun (persis video) --}}
<div id="passModal" class="modal-bg" onclick="if(event.target===this) closeModal('passModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div><p class="font-extrabold text-[18px] text-[#2d0b0e]">Ubah password akun</p><p class="text-xs text-slate-500 mt-0.5">Kelola pengaturan dengan aman di sini.</p></div>
            <button type="button" onclick="closeModal('passModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('profile.password') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { this.reset(); closeModal('passModal'); })">
            <div><label class="text-xs font-bold text-slate-700">Password saat ini</label>
                <input type="password" name="current_password" required class="inp mt-1.5"></div>
            <div><label class="text-xs font-bold text-slate-700">Password baru</label>
                <input type="password" name="password" required class="inp mt-1.5" placeholder="Minimal 6 karakter"></div>
            <button type="submit" class="btn">Simpan password</button>
        </form>
    </div>
</div>

{{-- Modal Edit Data Diri --}}
<div id="editProfileModal" class="modal-bg" onclick="if(event.target===this) closeModal('editProfileModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div><p class="font-extrabold text-[18px] text-[#2d0b0e]">Edit profil</p><p class="text-xs text-slate-500 mt-0.5">Perbarui nama dan nomor HP akun kamu.</p></div>
            <button type="button" onclick="closeModal('editProfileModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('profile.update') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { closeModal('editProfileModal'); setTimeout(() => location.reload(), 800); })">
            <div><label class="text-xs font-bold text-slate-700">Nama lengkap</label><input name="name" value="{{ $user->name }}" required class="inp mt-1.5"></div>
            <div><label class="text-xs font-bold text-slate-700">Nomor HP</label><input name="phone" value="{{ $user->phone }}" required class="inp mt-1.5"></div>
            <button type="submit" class="btn">Simpan perubahan</button>
        </form>
    </div>
</div>

{{-- Modal Bantuan CS 24/7 (persis video) --}}
<div id="csModal" class="modal-bg" onclick="if(event.target===this) closeModal('csModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div><p class="font-extrabold text-[18px] text-[#2d0b0e]">Bantuan CS 24/7</p><p class="text-xs text-slate-500 mt-0.5">Tim kami siap membantu setiap hari, 24 jam.</p></div>
            <button type="button" onclick="closeModal('csModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <div class="mt-4 rounded-2xl bg-slate-50 p-3.5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-[#fde8d7] text-[#59171b] font-bold grid place-items-center shrink-0">CS</div>
            <div>
                <p class="font-bold text-sm text-[#2d0b0e]">{{ $csName }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Online sekarang</p>
            </div>
        </div>

        <div id="csChat" class="mt-3 space-y-2 max-h-44 overflow-y-auto">
            <div class="rounded-2xl bg-slate-100 px-3.5 py-2.5 text-xs text-slate-700">Halo {{ explode(' ', $user->name)[0] }}, ada yang bisa kami bantu hari ini?</div>
        </div>

        <div class="flex gap-1.5 flex-wrap mt-3">
            @foreach(['Cek penarikan', 'Tugas saya', 'Skor kredit'] as $chip)
                <button type="button" onclick="document.getElementById('csInp').value='{{ $chip }}'; sendCs('{{ $chip }}')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-[#fff3e8] text-[11.5px] font-semibold text-slate-700">{{ $chip }}</button>
            @endforeach
        </div>

        <form class="mt-3 space-y-2.5" onsubmit="event.preventDefault(); const i=document.getElementById('csInp'); if(i.value.trim()){ sendCs(i.value.trim()); }">
            <input id="csInp" class="inp" placeholder="Tulis pesan..." required>
            <button type="submit" class="btn"><i data-lucide="message-circle" class="w-4 h-4"></i> Kirim pesan</button>
        </form>
    </div>
</div>

@include('user._modals')

@push('scripts')
<script>
    const CS_WA = @json($csWhatsapp);
    function sendCs(text) {
        if (!CS_WA) {
            showToast('Nomor WhatsApp CS belum diatur oleh admin.', false);
            return;
        }
        const box = document.getElementById('csChat');
        box.innerHTML += `<div class="rounded-2xl bg-[#59171b] text-white px-3.5 py-2.5 text-xs ml-8">${esc(text)}</div>`;
        box.scrollTop = box.scrollHeight;
        const msg = `Halo CS {{ site_name() }}, saya {{ $user->name }} (#{{ $user->member_code }}).\n\n${text}`;
        const url = `https://wa.me/${CS_WA}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank', 'noopener');
    }

    document.getElementById('logoutForm').addEventListener('submit', async e => {
        if (!('serviceWorker' in navigator)) return;
        e.preventDefault();
        try {
            const reg = await navigator.serviceWorker.getRegistration('/');
            const sub = reg && await reg.pushManager.getSubscription();
            if (sub) {
                await fetch('{{ route('push.unsubscribe') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ endpoint: sub.endpoint }) });
                await sub.unsubscribe();
            }
        } catch (err) {}
        e.target.submit();
    });
</script>
@endpush
@endsection
