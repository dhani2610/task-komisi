@php
    $st = ['success' => ['Sukses', 'bg-emerald-50 text-emerald-600'], 'failed' => ['Gagal', 'bg-rose-50 text-rose-500'], 'pending' => ['Proses', 'bg-amber-50 text-amber-600']][$t->status];
    $ic = $t->status === 'failed' ? ['x', 'bg-rose-50 text-rose-500'] : ($t->status === 'pending' ? ['clock-3', 'bg-amber-50 text-amber-500'] : [['withdrawal' => 'arrow-up-right', 'topup' => 'arrow-down-left', 'task' => 'badge-check'][$t->type], 'bg-[#fff3e8] text-[#59171b]']);
    $neg = $t->amount < 0;
@endphp
<div class="card p-4 fade-up">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 shrink-0 rounded-full grid place-items-center {{ $ic[1] }}"><i data-lucide="{{ $ic[0] }}" class="w-5 h-5"></i></div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-[14px] leading-tight truncate">{{ $t->title }}</p>
            <span class="pill {{ $st[1] }} inline-block mt-1">{{ $st[0] }}</span>
        </div>
        <div class="text-right">
            <p class="font-extrabold text-[14px] {{ $t->status === 'failed' ? 'text-slate-800' : ($neg ? 'text-slate-800' : 'text-emerald-600') }}">{{ $neg ? '-' : '+' }}{{ rupiah(abs($t->amount)) }}</p>
        </div>
    </div>
    <p class="text-[11.5px] text-slate-400 mt-2.5 pl-[60px]">{{ $t->subtitle ? $t->subtitle . ' • ' : '' }}{{ tgl($t->created_at) }}</p>
    @if($t->status === 'failed' && $t->message)
        <p class="text-[11.5px] text-rose-500 mt-1.5 pl-[60px] flex gap-1.5 items-start"><i data-lucide="alert-circle" class="w-3.5 h-3.5 mt-0.5 shrink-0"></i>{{ $t->message }}</p>
    @endif
</div>
