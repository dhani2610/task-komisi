@extends('layouts.user')
@section('title', 'Topup Saldo')
@section('content')
<a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500"><i data-lucide="chevron-left" class="w-4 h-4"></i>Kembali</a>
<p class="label mt-3">Isi saldo</p>
<h1 class="text-[28px] font-extrabold text-[#2d0b0e] leading-tight">Topup saldo</h1>
<p class="text-sm text-slate-500 mt-1">Masukkan jumlah topup yang diinginkan.</p>

<form method="POST" action="{{ route('topup.store') }}" class="card p-5 mt-5 space-y-4">
    @csrf
    <div>
        <label class="text-xs font-bold text-slate-600">Jumlah topup</label>
        <div class="relative mt-1.5"><span class="absolute left-4 top-3.5 text-sm font-bold text-slate-400">Rp</span>
            <input name="amount" data-rupiah inputmode="numeric" value="{{ old('amount') }}" required class="inp !pl-11 !font-extrabold" placeholder="0"></div>
        <p class="text-[11px] text-slate-400 mt-1">Minimal {{ rupiah($s['min']) }}</p>
        <div class="flex gap-2 mt-2 flex-wrap">
            @foreach([50000, 100000, 250000, 500000] as $q)
                <button type="button" onclick="const i=document.querySelector('[name=amount]'); i.value={{ $q }}.toLocaleString('id-ID')" class="pill bg-[#fff3e8] text-[#59171b] !text-xs !px-3 !py-1.5">{{ number_format($q, 0, ',', '.') }}</button>
            @endforeach
        </div>
        @error('amount')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <button class="btn">Ajukan topup</button>
</form>

@if($recent->count())
<p class="label mt-6 mb-2">Topup terakhir</p>
<div class="space-y-2">
    @foreach($recent as $r)
        @php $b = ['pending' => ['Menunggu', 'bg-amber-50 text-amber-600'], 'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-600'], 'rejected' => ['Ditolak', 'bg-rose-50 text-rose-500']][$r->status]; @endphp
        <div class="card px-4 py-3 flex items-center justify-between"><div><p class="font-bold text-sm">{{ rupiah($r->amount) }}</p><p class="text-[11px] text-slate-400">{{ tgl($r->created_at, true) }}</p></div><span class="pill {{ $b[1] }}">{{ $b[0] }}</span></div>
    @endforeach
</div>
@endif
@push('scripts')
<script>
    document.getElementById('proof').onchange = e => {
        const f = e.target.files[0]; if (!f) return;
        const p = document.getElementById('preview'); p.src = URL.createObjectURL(f); p.classList.remove('hidden'); document.getElementById('ph').classList.add('hidden');
    };
</script>
@endpush
@endsection
