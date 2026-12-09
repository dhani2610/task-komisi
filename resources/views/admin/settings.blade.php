@extends('layouts.admin')
@section('title', 'Setting Website')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    @csrf
    <div class="panel p-6 xl:col-span-2 space-y-6">
        <div class="pb-5 border-b border-slate-100 space-y-3">
            <div>
                <p class="font-extrabold text-[#2d0b0e] text-lg">Identitas Website</p>
                <p class="text-xs text-slate-500">Ubah nama web, logo, dan favicon yang tampil di browser & aplikasi.</p>
            </div>
            <div><label class="text-xs font-bold text-slate-500">Nama website</label><input name="site_name" value="{{ old('site_name', $s['site_name'] ?: config('app.name')) }}" required class="fld mt-1" placeholder="Komisi Task"></div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-bold text-slate-500">Logo website (opsional)</label>
                    <input type="file" name="site_logo" accept="image/*" class="fld mt-1">
                    @if($s['logo_url'])<img src="{{ $s['logo_url'] }}" class="mt-2 h-10 rounded-lg border p-1">@endif
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500">Favicon (PNG / ICO / SVG)</label>
                    <input type="file" name="site_favicon" accept="image/*,.ico" class="fld mt-1">
                    @if($s['favicon_url'])<img src="{{ $s['favicon_url'] }}" class="mt-2 h-8 w-8 rounded border p-0.5">@endif
                </div>
            </div>
        </div>
        <div>
            <p class="font-extrabold text-[#2d0b0e] text-lg">Metode pembayaran topup</p>
            <p class="text-xs text-slate-500">User akan melihat tujuan transfer sesuai pilihan di bawah.</p>
        </div>
        @php $m = old('topup_method', $s['topup_method'] ?? 'bank'); @endphp
        <div class="grid grid-cols-2 gap-3">
            @foreach(['bank' => ['Rekening Bank', 'landmark'], 'qris' => ['QRIS', 'qr-code']] as $v => [$l, $ic])
                <label class="cursor-pointer">
                    <input type="radio" name="topup_method" value="{{ $v }}" class="peer hidden" @checked($m === $v) onchange="sw()">
                    <div class="rounded-2xl border-2 border-slate-100 p-4 flex items-center gap-3 peer-checked:border-blue-500 peer-checked:bg-[#fff3e8] transition">
                        <div class="w-11 h-11 rounded-xl bg-[#fde8d7] text-[#59171b] grid place-items-center"><i data-lucide="{{ $ic }}" class="w-5 h-5"></i></div>
                        <p class="font-bold">{{ $l }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        <div id="box-bank" class="space-y-3">
            <div class="grid sm:grid-cols-2 gap-3">
                <div><label class="text-xs font-bold text-slate-500">Nama bank</label><input name="bank_name" value="{{ old('bank_name', $s['bank_name']) }}" class="fld mt-1" placeholder="BCA"></div>
                <div><label class="text-xs font-bold text-slate-500">Nomor rekening</label><input name="bank_account_number" value="{{ old('bank_account_number', $s['bank_account_number']) }}" class="fld mt-1" placeholder="1234567890"></div>
            </div>
            <div><label class="text-xs font-bold text-slate-500">Atas nama</label><input name="bank_account_name" value="{{ old('bank_account_name', $s['bank_account_name']) }}" class="fld mt-1"></div>
        </div>

        <div id="box-qris">
            <label class="text-xs font-bold text-slate-500">Gambar QRIS</label>
            <input type="file" name="qris_image" accept="image/*" class="fld mt-1" onchange="const p=document.getElementById('qp'); p.src=URL.createObjectURL(this.files[0]); p.classList.remove('hidden')">
            <img id="qp" src="{{ $s['qris_url'] }}" class="mt-3 max-h-64 rounded-2xl border border-slate-100 {{ $s['qris_url'] ? '' : 'hidden' }}">
        </div>

        <div class="grid sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
            <div><label class="text-xs font-bold text-slate-500">Minimal topup (Rp)</label><input name="min_topup" data-rupiah inputmode="numeric" value="{{ number_format((int) preg_replace('/\D/', '', (string) old('min_topup', $s['min_topup'] ?? 10000)), 0, ',', '.') }}" class="fld mt-1 font-bold"></div>
            <div><label class="text-xs font-bold text-slate-500">Minimal penarikan (Rp)</label><input name="min_withdraw" data-rupiah inputmode="numeric" value="{{ number_format((int) preg_replace('/\D/', '', (string) old('min_withdraw', $s['min_withdraw'] ?? 50000)), 0, ',', '.') }}" class="fld mt-1 font-bold"></div>
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
            <div><label class="text-xs font-bold text-slate-500">Nama CS</label><input name="cs_name" value="{{ old('cs_name', $s['cs_name'] ?: 'Nadia • Customer Success') }}" class="fld mt-1" placeholder="Nadia • Customer Success"></div>
            <div><label class="text-xs font-bold text-slate-500">Nomor WhatsApp CS</label><input name="cs_whatsapp" value="{{ old('cs_whatsapp', $s['cs_whatsapp'] ?? '') }}" class="fld mt-1" placeholder="6281234567890"></div>
        </div>
        <button class="abtn abtn-primary"><i data-lucide="save" class="w-4 h-4"></i>Simpan pengaturan</button>
    </div>

    <div class="panel p-6 h-fit">
        <p class="font-extrabold text-[#2d0b0e]">Tampilan di user</p>
        <p class="text-xs text-slate-500 mb-4">Contoh informasi yang dilihat user saat topup.</p>
        <div id="pv-bank" class="rounded-2xl bg-[#fff3e8] p-4"><p class="text-xs text-slate-500">Bank</p><p class="font-extrabold text-lg text-[#2d0b0e]">{{ $s['bank_name'] ?: '-' }}</p><p class="text-xs text-slate-500 mt-2">Nomor rekening</p><p class="font-extrabold text-xl tracking-wider text-[#59171b]">{{ $s['bank_account_number'] ?: '-' }}</p><p class="text-xs text-slate-500 mt-2">Atas nama</p><p class="font-bold">{{ $s['bank_account_name'] ?: '-' }}</p></div>
        <div id="pv-qris" class="text-center">@if($s['qris_url'])<img src="{{ $s['qris_url'] }}" class="mx-auto max-h-72 rounded-2xl border">@else<p class="text-sm text-slate-400">QRIS belum diupload.</p>@endif</div>
    </div>
</form>
@push('scripts')
<script>
    function sw() {
        const q = document.querySelector('[name=topup_method]:checked').value === 'qris';
        ['box-qris', 'pv-qris'].forEach(i => document.getElementById(i).style.display = q ? '' : 'none');
        ['box-bank', 'pv-bank'].forEach(i => document.getElementById(i).style.display = q ? 'none' : '');
    }
    sw();
    document.querySelectorAll('[data-rupiah]').forEach(el => el.addEventListener('input', () => {
        const d = el.value.replace(/\D/g, ''); el.value = d ? Number(d).toLocaleString('id-ID') : '';
    }));
</script>
@endpush
@endsection
