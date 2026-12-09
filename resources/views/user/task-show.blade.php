@extends('layouts.user')
@section('title', $task->title)
@push('head')
<style>
    .task-desc { overflow-wrap: anywhere; word-break: break-word; }
    .task-desc p { margin-bottom: .45rem; }
    .task-desc ul { list-style: disc; padding-left: 1.25rem; margin: .4rem 0; }
    .task-desc ol { list-style: decimal; padding-left: 1.25rem; margin: .4rem 0; }
    .task-desc a { color: #2563eb; text-decoration: underline; }
    .task-desc img { max-width: 100%; height: auto; border-radius: 10px; margin: .5rem 0; }
</style>
@endpush
@section('content')
<a href="{{ route('tasks') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500"><i data-lucide="chevron-left" class="w-4 h-4"></i>Daftar task</a>

<div class="card p-5 mt-3">
    <span class="pill bg-[#fff3e8] text-[#59171b]">{{ $task->category }}</span>
    <h1 class="text-xl font-extrabold text-[#2d0b0e] leading-snug mt-2">{{ $task->title }}</h1>
    <div class="text-sm text-slate-500 mt-2 leading-relaxed task-desc">{!! $task->description ?: 'Selesaikan task sesuai link, lalu upload screenshot sebagai bukti.' !!}</div>
    <div class="mt-4 flex items-center justify-between bg-emerald-50 rounded-2xl px-4 py-3">
        <span class="text-xs font-bold text-emerald-700">KOMISI</span>
        <span class="text-xl font-extrabold text-emerald-600">{{ rupiah($task->commission) }}</span>
    </div>
    <a href="{{ $task->url }}" target="_blank" rel="noopener" class="btn mt-4"><i data-lucide="external-link" class="w-4 h-4"></i> Kerjakan task sekarang</a>
</div>

@php $locked = $claim && in_array($claim->status, ['pending', 'approved']); @endphp
@if($claim)
    @php $s = ['pending' => ['Menunggu validasi admin', 'bg-amber-50 text-amber-700 border-amber-100', 'clock-3'], 'approved' => ['Valid! Komisi sudah masuk ke saldo', 'bg-emerald-50 text-emerald-700 border-emerald-100', 'check-circle-2'], 'rejected' => ['Klaim ditolak. Kirim ulang bukti yang benar.', 'bg-rose-50 text-rose-600 border-rose-100', 'x-circle']][$claim->status]; @endphp
    <div class="mt-4 rounded-2xl border p-4 flex gap-3 {{ $s[1] }}">
        <i data-lucide="{{ $s[2] }}" class="w-5 h-5 shrink-0 mt-0.5"></i>
        <div class="text-sm"><p class="font-bold">{{ $s[0] }}</p>@if($claim->note && $claim->status === 'rejected')<p class="text-xs mt-1">Alasan: {{ $claim->note }}</p>@endif</div>
    </div>
@endif

@unless($locked)
<form method="POST" action="{{ route('tasks.claim', $task) }}" class="card p-5 mt-4 space-y-4">
    @csrf
    <div>
        <p class="font-extrabold text-[15px] text-[#2d0b0e]">Ajukan klaim komisi</p>
        <p class="text-xs text-slate-500 mt-0.5">Klik tombol di bawah setelah selesai menjalankan task.</p>
    </div>
    <button class="btn">Klaim komisi</button>
</form>
@endunless
@endsection
