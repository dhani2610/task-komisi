@extends('layouts.admin')
@section('title', 'Dashboard')
@push('head')<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>@endpush
@section('content')
@php
    $cards = [
        ['Topup menunggu', $stats['pending_topups'], 'wallet', 'from-amber-400 to-orange-500', route('admin.topups')],
        ['Task perlu validasi', $stats['pending_claims'], 'badge-check', 'from-[#59171b] to-[#84262c]', route('admin.claims')],
        ['Penarikan menunggu', $stats['pending_withdrawals'], 'banknote-arrow-up', 'from-rose-500 to-pink-600', auth()->user()->isSuperadmin() ? route('admin.withdrawals') : '#'],
        ['Total user', $stats['users'], 'users', 'from-emerald-500 to-teal-600', auth()->user()->isSuperadmin() ? route('admin.users') : '#'],
    ];
@endphp
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5">
    @foreach($cards as [$l, $v, $ic, $g, $href])
        <a href="{{ $href }}" class="relative overflow-hidden rounded-3xl p-4 sm:p-5 text-white bg-gradient-to-br {{ $g }} shadow-lg hover:-translate-y-0.5 transition">
            <i data-lucide="{{ $ic }}" class="absolute -right-3 -bottom-3 w-20 h-20 opacity-20"></i>
            <p class="text-[11px] sm:text-xs font-semibold opacity-90">{{ $l }}</p>
            <p class="text-3xl sm:text-4xl font-extrabold mt-1">{{ number_format($v, 0, ',', '.') }}</p>
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5 mt-5">
    @foreach([['Total saldo user', $stats['balance_total'], 'text-[#59171b]'], ['Topup disetujui', $stats['topup_total'], 'text-emerald-600'], ['Komisi dibayarkan', $stats['commission_paid'], 'text-indigo-600'], ['Penarikan dibayar', $stats['withdraw_total'], 'text-rose-600']] as [$l, $v, $c])
        <div class="panel p-5"><p class="text-xs font-semibold text-slate-500">{{ $l }}</p><p class="text-2xl font-extrabold mt-1 {{ $c }}">{{ rupiah($v) }}</p></div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mt-5">
    <div class="panel p-5 xl:col-span-2">
        <p class="font-extrabold text-[#2d0b0e]">Arus dana 7 hari terakhir</p>
        <div class="h-72 mt-3"><canvas id="chart"></canvas></div>
    </div>
    <div class="panel p-5">
        <p class="font-extrabold text-[#2d0b0e] mb-3">User terbaru</p>
        <div class="space-y-3">
            @forelse($latestUsers as $u)
                <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-[#fde8d7] text-[#59171b] font-bold grid place-items-center text-sm">{{ $u->initials }}</div>
                    <div class="min-w-0 flex-1"><p class="font-bold text-sm truncate">{{ $u->name }}</p><p class="text-xs text-slate-400 truncate">{{ $u->email }}</p></div>
                    <span class="text-[11px] text-slate-400">{{ $u->created_at->diffForHumans(null, true) }}</span></div>
            @empty <p class="text-sm text-slate-400">Belum ada user.</p> @endforelse
        </div>
    </div>
</div>
@push('scripts')
<script>
    const c = @json($chart);
    new Chart(document.getElementById('chart'), {
        type: 'bar',
        data: { labels: c.labels, datasets: [
            { label: 'Topup', data: c.topup, backgroundColor: '#84262c', borderRadius: 8 },
            { label: 'Komisi', data: c.commission, backgroundColor: '#10b981', borderRadius: 8 },
            { label: 'Penarikan', data: c.withdraw, backgroundColor: '#f43f5e', borderRadius: 8 },
        ] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } },
    });
</script>
@endpush
@endsection
