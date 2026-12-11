@extends('layouts.user')
@section('title', 'Riwayat')
@section('content')
<div class="flex items-start justify-between">
    <div>
        <p class="label">Performa akun</p>
        <h1 class="text-[28px] font-extrabold text-[#2d0b0e] leading-tight">Riwayat aktivitas</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau semua penarikan dana kamu.</p>
    </div>
    <button type="button" onclick="openModal('termsModal')" class="w-9 h-9 rounded-full bg-white shadow-sm grid place-items-center text-slate-500 mt-2"><i data-lucide="more-horizontal" class="w-5 h-5"></i></button>
</div>

<div class="grid grid-cols-3 gap-2.5 mt-5">
    @foreach([['Total diperoleh', $stats['earned'], 'text-[#59171b]'], ['Total ditarik', $stats['withdrawn'], 'text-[#2d0b0e]'], ['Dalam proses', $stats['process'], 'text-amber-500']] as [$l, $v, $c])
        <div class="card p-3"><p class="text-[10.5px] text-slate-500 leading-tight">{{ $l }}</p><p class="font-extrabold text-[13px] mt-1.5 {{ $c }}">{{ rupiah($v) }}</p></div>
    @endforeach
</div>

<div class="flex gap-2 mt-4">
    <span class="px-4 py-2.5 rounded-full text-[13px] font-semibold bg-[#59171b] text-white shadow-md shadow-[#59171b]/30">Penarikan dana</span>
</div>

<div id="txList" class="space-y-3 mt-3 min-h-[120px]"></div>
<div id="txPager" class="mt-4 flex justify-between text-sm font-bold"></div>

<div class="mt-4 rounded-[22px] border border-[#f5d0b5] bg-[#fff3e8]/60 p-4 flex gap-3">
    <div class="w-11 h-11 rounded-xl bg-[#fde8d7] text-[#59171b] grid place-items-center shrink-0"><i data-lucide="sparkles" class="w-5 h-5"></i></div>
    <div><p class="font-bold text-sm text-[#2d0b0e]">Tips performa</p><p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Selesaikan tugas secara konsisten untuk menjaga Skor Kredit {{ $user->credit_score }} kamu tetap prima.</p></div>
</div>

@push('scripts')
<script>
    async function loadHistory(page = 1) {
        const box = document.getElementById('txList');
        box.innerHTML = '<div class="card p-6 text-center text-xs text-slate-400">Memuat riwayat...</div>';
        const res = await fetch(`{{ route('history.data') }}?page=${page}`, { headers: { Accept: 'application/json' } });
        const data = await res.json();

        if (!data.items.length) {
            box.innerHTML = '<div class="card p-10 text-center text-sm text-slate-400"><i data-lucide="inbox" class="w-9 h-9 mx-auto mb-2"></i>Belum ada riwayat penarikan dana.</div>';
            document.getElementById('txPager').innerHTML = '';
            lucide.createIcons();
            return;
        }

        box.innerHTML = data.items.map(t => {
            const st = { success: ['Sukses', 'bg-emerald-50 text-emerald-600'], failed: ['Gagal', 'bg-rose-50 text-rose-500'] }[t.status] || ['Proses', 'bg-amber-50 text-amber-600'];
            const ic = t.status === 'failed' ? ['x', 'bg-rose-50 text-rose-500'] : ['arrow-up-right', 'bg-emerald-50 text-emerald-600'];
            return `<div class="card p-4 fade-up">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 shrink-0 rounded-full grid place-items-center ${ic[1]}"><i data-lucide="${ic[0]}" class="w-5 h-5"></i></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2"><p class="font-bold text-[14px] leading-tight truncate">${esc(t.title)}</p><span class="pill ${st[1]} shrink-0">${st[0]}</span></div>
                        <p class="text-[11.5px] text-slate-400 mt-1">${t.subtitle ? esc(t.subtitle) + ' • ' : ''}${esc(t.date)}</p>
                    </div>
                    <p class="font-extrabold text-[14px] shrink-0 text-slate-800">${esc(t.amount_fmt)}</p>
                </div>
                ${t.status === 'failed' && t.message ? `<p class="text-[11.5px] text-rose-500 mt-2 pl-[56px] flex gap-1.5 items-start"><i data-lucide="alert-circle" class="w-3.5 h-3.5 mt-0.5 shrink-0"></i>${esc(t.message)}</p>` : ''}
            </div>`;
        }).join('');

        document.getElementById('txPager').innerHTML = `
            ${data.page > 1 ? `<button type="button" onclick="loadHistory(${data.page - 1})" class="text-[#59171b]">← Sebelumnya</button>` : '<span></span>'}
            ${data.page < data.last_page ? `<button type="button" onclick="loadHistory(${data.page + 1})" class="text-[#59171b]">Berikutnya →</button>` : '<span></span>'}
        `;
        lucide.createIcons();
    }

    loadHistory(1);
</script>
@endpush
@endsection
