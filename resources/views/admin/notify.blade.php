@extends('layouts.admin')
@section('title', 'Notifikasi')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Notifikasi ke user</p><p class="text-xs text-slate-500">Kirim notifikasi manual (mis. penarikan gagal). Notifikasi otomatis dari approve/tolak juga tercatat di sini.</p></div>
        <button class="abtn abtn-primary" onclick="openNotify()"><i data-lucide="send" class="w-4 h-4"></i>Kirim notifikasi</button>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>Penerima</th><th>Jenis</th><th>Judul & pesan</th><th>Waktu</th><th>Dibaca</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const t = { success: ['Berhasil', 'emerald'], failed: ['Gagal', 'rose'], info: ['Info', 'blue'] };
    window.__notifyTable = makeTable('#tbl', '{{ route('admin.notify.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, tt, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-400">${esc(r.email)}</p>` },
        { data: 'type', render: v => `<span class="badge badge-${t[v][1]}">${t[v][0]}</span>` },
        { data: 'title', render: (v, tt, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-500 max-w-[320px] whitespace-normal">${esc(r.message)}</p>` },
        { data: 'date' },
        { data: 'read', orderable: false, render: v => v ? '<span class="badge badge-emerald">Sudah</span>' : '<span class="badge badge-slate">Belum</span>' },
    ]);
</script>
@endpush
@endsection
