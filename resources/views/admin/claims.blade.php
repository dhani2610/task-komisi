@extends('layouts.admin')
@section('title', 'Validasi Task')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Klaim task user</p><p class="text-xs text-slate-500">Validasi pengajuan klaim task agar komisi masuk ke saldo user.</p></div>
        <select data-filter="status" class="fld !w-auto"><option value="">Semua status</option><option value="pending" selected>Menunggu</option><option value="approved">Valid</option><option value="rejected">Ditolak</option></select>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>User</th><th>Task</th><th>Komisi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/validasi-task') }}';
    const dt = makeTable('#tbl', '{{ route('admin.claims.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-400">${esc(r.phone || '-')}</p>` },
        { data: 'task', orderable: false, render: (v, t, r) => `<p class="font-semibold max-w-[220px]">${esc(v)}</p><a href="${esc(r.url)}" target="_blank" rel="noopener" class="text-xs text-[#7c2228] inline-flex items-center gap-1"><i data-lucide="external-link" class="w-3 h-3"></i>Link task</a>` },
        { data: 'commission', render: v => `<span class="font-extrabold text-emerald-600">${esc(v)}</span>` },
        { data: 'date' },
        { data: 'status', render: (v, t, r) => (v === 'approved' ? '<span class="badge badge-emerald">Valid</span>' : badge(v)) + (r.note ? `<p class="text-[11px] text-rose-500 mt-1 max-w-[180px]">${esc(r.note)}</p>` : '') },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-2">
            ${r.proof ? `<button class="abtn abtn-info" onclick="proof(${r.id})"><i data-lucide="image" class="w-3.5 h-3.5"></i>Bukti</button>` : ''}
            ${r.status === 'pending' ? `<button class="abtn abtn-ok" onclick="ok(${r.id})"><i data-lucide="check" class="w-3.5 h-3.5"></i>Valid</button>
            <button class="abtn abtn-no" onclick="no(${r.id})"><i data-lucide="x" class="w-3.5 h-3.5"></i>Tolak</button>` : ''}</div>` },
    ]);
    const proof = id => showProof(R[id].proof, 'Screenshot · ' + R[id].user);
    const ok = id => confirmPost('Bukti valid?', `Komisi ${R[id].commission} akan masuk ke saldo ${R[id].user}.`, `${base}/${id}/approve`, dt, 'Ya, valid');
    const no = id => rejectDialog('Tolak klaim', 'Alasan penolakan (opsional)', `${base}/${id}/reject`, dt);
</script>
@endpush
@endsection
