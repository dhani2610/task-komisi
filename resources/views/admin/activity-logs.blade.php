@extends('layouts.admin')
@section('title', 'Log Aktivitas')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div>
            <p class="font-extrabold text-[#2d0b0e]">Log Aktivitas, IP &amp; Lokasi</p>
            <p class="text-xs text-slate-500">Mencatat setiap aksi user &amp; superadmin beserta alamat IP dan koordinat lokasi (Lat/Long).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <select data-filter="role" class="fld !w-auto">
                <option value="">Semua role</option>
                <option value="user">User</option>
                <option value="superadmin">Superadmin</option>
            </select>
        </div>
    </div>
    <table id="tbl" class="display">
        <thead>
            <tr>
                <th>#</th>
                <th>Akun</th>
                <th>Aksi</th>
                <th>IP Address</th>
                <th>Lokasi (Lat / Long)</th>
                <th>Foto</th>
                <th>Waktu</th>
            </tr>
        </thead>
    </table>
</div>
@push('scripts')
<script>
    makeTable('#tbl', '{{ route('admin.activity-logs.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)} <span class="badge ${r.role === 'superadmin' ? 'badge-amber' : 'badge-slate'}">${esc(r.role)}</span></p><p class="text-xs text-slate-400">${r.member_code ? '#' + esc(r.member_code) + ' · ' : ''}${esc(r.phone)}</p>` },
        { data: 'action', render: v => `<span class="font-mono text-xs text-slate-700">${esc(v)}</span>` },
        { data: 'ip', render: v => `<span class="font-mono text-xs font-bold text-[#59171b]">${esc(v)}</span>` },
        { data: null, orderable: false, render: (v, t, r) => {
            const coord = (r.lat !== null && r.lng !== null)
                ? `<a href="https://maps.google.com/?q=${r.lat},${r.lng}" target="_blank" rel="noopener" class="text-xs font-bold text-[#59171b] underline">${r.lat}, ${r.lng}</a>`
                : '<span class="text-xs text-slate-400">-</span>';
            return `<div>${coord}<p class="text-[11px] text-slate-500">${esc(r.location)}</p></div>`;
        } },
        { data: null, orderable: false, render: (v, t, r) => r.photo ? `<img src="${esc(r.photo)}" class="w-10 h-10 rounded-lg object-cover border cursor-pointer" onclick="showProof('${esc(r.photo)}','Foto Verifikasi · ${esc(r.user)}')">` : '<span class="text-xs text-slate-400">-</span>' },
        { data: 'date' },
    ]);
</script>
@endpush
@endsection
