@extends('layouts.user')
@section('title', 'Daftar Task')
@section('content')
<a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500"><i data-lucide="chevron-left" class="w-4 h-4"></i>Kembali</a>
<p class="label mt-3">Peluang penghasilan</p>
<h1 class="text-[28px] font-extrabold text-[#2d0b0e] leading-tight">Semua project</h1>
<p class="text-sm text-slate-500 mt-1">Klik Lihat untuk membuka link project &amp; mengajukan validasi admin.</p>

<div class="space-y-3 mt-5">
    @php $palette = ['bg-rose-100 text-rose-500', 'bg-emerald-100 text-emerald-600', 'bg-[#fde8d7] text-[#59171b]', 'bg-amber-100 text-amber-600']; @endphp
    @forelse($tasks as $idx => $t)
        @php
            $pal = $palette[$idx % count($palette)];
            $letter = strtoupper(mb_substr(trim($t->title), 0, 1)) ?: 'T';
            $stBadge = ['pending' => ['Menunggu validasi', 'text-amber-600'], 'approved' => ['Sudah diklaim', 'text-emerald-600'], 'rejected' => ['Ditolak', 'text-rose-500']][$t->claim_status] ?? null;
        @endphp
        <div class="card p-3.5 flex items-center gap-3 fade-up">
            @if($t->logo)
                <img src="{{ file_url($t->logo) }}" alt="{{ $t->title }}" class="w-12 h-12 object-contain shrink-0">
            @else
                <div class="w-12 h-12 rounded-2xl {{ $pal }} font-extrabold text-lg grid place-items-center shrink-0">{{ $letter }}</div>
            @endif
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2"><p class="font-bold text-[14.5px] text-[#2d0b0e] truncate">{{ $t->title }}</p><span class="pill bg-[#fff3e8] text-[#59171b] shrink-0">{{ $t->category }}</span></div>
                <p class="text-xs text-slate-500 mt-0.5" id="taskMeta-{{ $t->id }}">
                    @if($stBadge)<span class="font-bold {{ $stBadge[1] }}">{{ $stBadge[0] }}</span>@else<span>Klik lihat untuk mengerjakan</span>@endif
                </p>
            </div>
            <button type="button" onclick="goTask({{ $t->id }})" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#59171b] hover:text-white text-xs font-bold text-[#2d0b0e] transition shrink-0">Lihat</button>
        </div>
    @empty
        <div class="card p-8 text-center text-sm text-slate-400">Belum ada task tersedia.</div>
    @endforelse
</div>

@push('scripts')
<script>
    const TASKS = @json($tasks->keyBy('id'));
    async function goTask(id) {
        const t = TASKS[id]; if (!t) return;
        window.open(t.url, '_blank', 'noopener');
        if (t.claim_status === 'pending' || t.claim_status === 'approved') return;

        try {
            const res = await fetch(`{{ url('tugas') }}/${id}/klaim`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            const json = await res.json().catch(() => ({}));
            if (res.ok && json.ok) {
                t.claim_status = 'pending';
                const meta = document.getElementById('taskMeta-' + id);
                if (meta) {
                    meta.innerHTML = `<span class="font-bold text-amber-600">Menunggu validasi</span>`;
                }
                showToast(json.message || 'Klaim dikirim ke admin untuk validasi.', true);
            }
        } catch {}
    }
</script>
@endpush
@endsection
