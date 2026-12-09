@php
    $icons = ['Sosial Media' => 'share-2', 'Marketplace' => 'shopping-bag', 'Aplikasi' => 'smartphone'];
    $state = ['pending' => ['Menunggu validasi', 'bg-amber-50 text-amber-600'], 'approved' => ['Selesai', 'bg-emerald-50 text-emerald-600'], 'rejected' => ['Ditolak - kirim ulang', 'bg-rose-50 text-rose-500']][$t->claim_status] ?? null;
@endphp
<a href="{{ route('tasks.show', $t) }}" class="card p-4 flex items-center gap-3.5 fade-up active:scale-[.99] transition">
    <div class="w-12 h-12 rounded-2xl bg-[#fff3e8] text-[#59171b] grid place-items-center shrink-0"><i data-lucide="{{ $icons[$t->category] ?? 'sparkles' }}" class="w-5 h-5"></i></div>
    <div class="flex-1 min-w-0">
        <p class="font-bold text-[14px] leading-snug">{{ $t->title }}</p>
        <div class="flex items-center gap-2 mt-1.5 flex-wrap">
            <span class="pill bg-slate-100 text-slate-500">{{ $t->category }}</span>
            @if($state)<span class="pill {{ $state[1] }}">{{ $state[0] }}</span>@endif
        </div>
    </div>
    <div class="text-right shrink-0">
        <p class="text-[10px] text-slate-400 font-semibold">KOMISI</p>
        <p class="font-extrabold text-emerald-600 text-[15px]">{{ rupiah($t->commission) }}</p>
    </div>
</a>
