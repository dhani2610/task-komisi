@extends('layouts.admin')
@section('title', 'Approve Topup')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Daftar topup user</p><p class="text-xs text-slate-500">Setujui pengajuan topup agar saldo user otomatis bertambah.</p></div>
        <select data-filter="status" class="fld !w-auto"><option value="">Semua status</option><option value="pending" selected>Menunggu</option><option value="approved">Disetujui</option><option value="rejected">Ditolak</option></select>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>User</th><th>Nominal</th><th>Metode</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/topup') }}';
    const dt = makeTable('#tbl', '{{ route('admin.topups.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-400">${esc(r.phone || '-')}</p>` },
        { data: 'amount', render: v => `<span class="font-extrabold text-emerald-600">${esc(v)}</span>` },
        { data: 'method' },
        { data: 'date' },
        { data: 'status', render: (v, t, r) => badge(v) + (r.note ? `<p class="text-[11px] text-rose-500 mt-1 max-w-[180px]">${esc(r.note)}</p>` : '') },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-2">
            ${r.proof ? `<button class="abtn abtn-info" onclick="proof(${r.id})"><i data-lucide="image" class="w-3.5 h-3.5"></i>Bukti</button>` : ''}
            ${r.status === 'pending' ? `<button class="abtn abtn-ok" onclick="ok(${r.id})"><i data-lucide="check" class="w-3.5 h-3.5"></i>Approve</button>
            <button class="abtn abtn-no" onclick="no(${r.id})"><i data-lucide="x" class="w-3.5 h-3.5"></i>Tolak</button>` : ''}
            <button class="abtn abtn-gray" onclick="notif(${r.id})"><i data-lucide="bell-ring" class="w-3.5 h-3.5"></i></button></div>` },
    ]);
    const proof = id => showProof(R[id].proof, 'Bukti pembayaran · ' + R[id].amount);
    const ok = id => confirmPost('Setujui topup?', `Saldo ${R[id].user} akan bertambah ${R[id].amount}.`, `${base}/${id}/approve`, dt);
    const no = id => rejectDialog('Tolak topup', 'Alasan penolakan (opsional)', `${base}/${id}/reject`, dt);
    const notif = id => openNotify(R[id].user_id, R[id].user, 'info');
</script>
@endpush
@endsection
