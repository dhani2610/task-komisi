@extends('layouts.user')
@section('title', 'Beranda')
@push('head')
<style>
    .task-desc { overflow-wrap: anywhere; word-break: break-word; }
    .task-desc p { margin-bottom: .45rem; }
    .task-desc p:last-child { margin-bottom: 0; }
    .task-desc ul { list-style: disc; padding-left: 1.25rem; margin: .4rem 0; }
    .task-desc ol { list-style: decimal; padding-left: 1.25rem; margin: .4rem 0; }
    .task-desc a { color: #2563eb; text-decoration: underline; }
    .task-desc img { max-width: 100%; height: auto; border-radius: 10px; margin: .5rem 0; }
    .task-desc table { width: 100%; display: block; overflow-x: auto; border-collapse: collapse; }
</style>
@endpush
@section('content')
{{-- Slider Promo Akhir Pekan (aktif & bisa disetting superadmin) --}}
@if($sliders->count())
<div id="promoSlider" class="rounded-[26px] text-white relative overflow-hidden bg-gradient-to-br from-[#59171b] via-[#7c2228] to-[#b56556] shadow-xl shadow-[#59171b]/25">
    <div class="absolute -right-8 -top-8 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></div>
    <div class="absolute right-6 -bottom-10 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>
    <div id="sliderTrack" class="flex transition-transform duration-500 ease-out">
        @foreach($sliders as $sl)
            <div class="w-full shrink-0 p-5 relative min-h-[168px] flex flex-col justify-between" @if($sl->image) style="background:linear-gradient(120deg,rgba(29,78,216,.88),rgba(30,58,138,.78)),url('{{ file_url($sl->image) }}') center/cover" @endif>
                <div>
                    <p class="text-[11px] font-bold tracking-[.12em] text-blue-100 uppercase flex items-center gap-1.5"><i data-lucide="sparkles" class="w-3.5 h-3.5"></i> {{ $sl->badge }}</p>
                    <h1 class="text-[24px] font-extrabold leading-tight mt-2 max-w-[280px]">{{ $sl->title }}</h1>
                    @if($sl->subtitle)<p class="text-xs text-blue-100 mt-2 leading-relaxed max-w-[270px]">{{ $sl->subtitle }}</p>@endif
                </div>
            </div>
        @endforeach
    </div>
    @if($sliders->count() > 1)
        <div id="sliderDots" class="flex items-center gap-1.5 justify-end px-5 pb-4 -mt-3 relative z-10">
            @foreach($sliders as $i => $sl)
                <button type="button" onclick="goSlide({{ $i }})" class="h-1.5 rounded-full transition-all {{ $i === 0 ? 'w-5 bg-white' : 'w-1.5 bg-white/40' }}" aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- Card 3 Kolom Ringkasan (persis video) --}}
<div class="card mt-3.5 p-4 grid grid-cols-3 gap-2">
    <div class="pr-2 border-r border-slate-100">
        <p class="text-[11px] text-slate-500">Saldo dapat ditarik</p>
        <p class="font-extrabold text-[15px] text-[#2d0b0e] mt-1 truncate">{{ rupiah($user->available) }}</p>
        <button type="button" onclick="openModal('withdrawModal')" class="text-xs font-bold text-[#59171b] mt-1.5 inline-flex items-center gap-0.5">Tarik <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i></button>
    </div>
    <div class="px-2 border-r border-slate-100">
        <p class="text-[11px] text-slate-500">Insentif hari ini</p>
        <p class="font-extrabold text-[15px] text-emerald-600 mt-1 truncate">{{ rupiah($todayCommission) }}</p>
        <p class="text-[10.5px] font-semibold text-emerald-500 mt-1.5 leading-tight">+{{ $user->credit_score }}% skor</p>
    </div>
    <div class="pl-2">
        <p class="text-[11px] text-slate-500">Project selesai</p>
        <p class="font-extrabold text-[22px] text-[#2d0b0e] leading-tight mt-0.5">{{ $monthTasks }}</p>
        <p class="text-[11px] text-slate-400">bulan ini</p>
    </div>
</div>

{{-- Section Peluang Penghasilan --}}
<div class="flex items-end justify-between mt-7 mb-3">
    <div>
        <p class="label">Peluang penghasilan</p>
        <h2 class="text-xl font-extrabold text-[#2d0b0e]">Project Belanja Insentif</h2>
    </div>
    <button type="button" onclick="openModal('termsModal')" class="w-7 h-7 rounded-full border border-slate-200 text-slate-400 grid place-items-center" aria-label="Info"><i data-lucide="info" class="w-4 h-4"></i></button>
</div>

<div class="space-y-3">
    @php
        $palette = [
            ['bg-rose-100 text-rose-500'],
            ['bg-emerald-100 text-emerald-600'],
            ['bg-[#fde8d7] text-[#59171b]'],
            ['bg-amber-100 text-amber-600'],
        ];
    @endphp
    @forelse($tasks as $idx => $t)
        @php
            $pal = $palette[$idx % count($palette)][0];
            $letter = strtoupper(mb_substr(trim($t->title), 0, 1)) ?: 'T';
            $stBadge = ['pending' => ['Menunggu validasi', 'bg-amber-50 text-amber-600'], 'approved' => ['Sudah diklaim', 'bg-emerald-50 text-emerald-600'], 'rejected' => ['Ditolak', 'bg-rose-50 text-rose-500']][$t->claim_status] ?? null;
        @endphp
        <div class="card p-3.5 flex items-center gap-3 fade-up">
            @if($t->logo)
                <img src="{{ file_url($t->logo) }}" alt="{{ $t->title }}" class="w-12 h-12 object-contain shrink-0">
            @else
                <div class="w-12 h-12 rounded-2xl {{ $pal }} font-extrabold text-lg grid place-items-center shrink-0">{{ $letter }}</div>
            @endif
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="font-bold text-[14.5px] text-[#2d0b0e] truncate">{{ $t->title }}</p>
                    <span class="pill bg-[#fff3e8] text-[#59171b] shrink-0">{{ $t->category }}</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5" id="taskMeta-{{ $t->id }}">
                    @if($stBadge)<span class="font-bold {{ str_replace('bg-', 'text-', explode(' ', $stBadge[1])[1]) }}">{{ $stBadge[0] }}</span>@else<span>Klik lihat untuk mengerjakan</span>@endif
                </p>
            </div>
            <button type="button" onclick="goTask({{ $t->id }})" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#59171b] hover:text-white text-xs font-bold text-[#2d0b0e] transition shrink-0">Lihat</button>
        </div>
    @empty
        <div class="card p-8 text-center text-sm text-slate-400"><i data-lucide="clipboard-x" class="w-8 h-8 mx-auto mb-2"></i>Belum ada task tersedia.</div>
    @endforelse
</div>

@if($tasks->count() >= 4)
    <div class="mt-3 text-center"><a href="{{ route('tasks') }}" class="text-xs font-bold text-[#59171b]">Lihat semua task →</a></div>
@endif

{{-- Aktivitas terbaru --}}
<div class="flex items-end justify-between mt-7 mb-3">
    <h2 class="text-lg font-extrabold text-[#2d0b0e]">Aktivitas terbaru</h2>
    <a href="{{ route('history') }}" class="text-xs font-bold text-[#59171b]">Lihat semua</a>
</div>
<div class="space-y-2.5">
    @forelse($recent as $r)
        @php $neg = $r->amount < 0; @endphp
        <a href="{{ route('history') }}" class="card px-4 py-3.5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full {{ $r->status === 'failed' ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600' }} grid place-items-center shrink-0">
                <i data-lucide="{{ $neg ? 'arrow-up-right' : 'arrow-down' }}" class="w-4 h-4"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-[13.5px] truncate">{{ $r->title }}</p>
                <p class="text-[11px] text-slate-400">{{ $r->created_at->diffForHumans() }}</p>
            </div>
            <p class="font-extrabold text-[13.5px] {{ $neg ? 'text-slate-800' : 'text-emerald-600' }}">{{ $neg ? '-' : '+' }}{{ rupiah(abs($r->amount)) }}</p>
        </a>
    @empty
        <div class="card p-6 text-center text-xs text-slate-400">Belum ada aktivitas.</div>
    @endforelse
</div>

@include('user._modals')

@push('scripts')
<script>
    // ---- Slider aktif (auto-slide + klik dots + swipe) ----
    (function () {
        const track = document.getElementById('sliderTrack'), dots = document.querySelectorAll('#sliderDots button');
        if (!track || dots.length < 2) return;
        let idx = 0, total = dots.length, timer;
        window.goSlide = function (i) {
            idx = (i + total) % total;
            track.style.transform = `translateX(-${idx * 100}%)`;
            dots.forEach((d, k) => { d.className = `h-1.5 rounded-full transition-all ${k === idx ? 'w-5 bg-white' : 'w-1.5 bg-white/40'}`; });
            clearInterval(timer);
            timer = setInterval(() => goSlide(idx + 1), 4500);
        };
        let x0 = 0;
        track.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
        track.addEventListener('touchend', e => { const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) goSlide(idx + (dx < 0 ? 1 : -1)); });
        timer = setInterval(() => goSlide(idx + 1), 4500);
    })();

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
