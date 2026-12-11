@extends('layouts.admin')
@section('title', 'Approve Topup')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Daftar topup user</p><p class="text-xs text-slate-500">Setujui pengajuan topup agar saldo user otomatis bertambah.</p></div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="w-64"><select id="f_uid" data-filter="user_id" data-no-ts class="fld"></select></div>
            <select data-filter="status" class="fld !w-auto"><option value="" selected>Semua status</option><option value="pending">Menunggu</option><option value="approved">Disetujui</option><option value="rejected">Ditolak</option></select>
        </div>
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

    (async function () {
        const r = await fetch('{{ route('admin.users.search') }}', { headers: { Accept: 'application/json' } });
        const list = await r.json();
        new TomSelect('#f_uid', {
            valueField: 'id', labelField: 'member_code', searchField: ['member_code', 'id', 'phone', 'name'],
            options: [{ id: '', member_code: 'ALL', name: 'Semua User', phone: '' }, ...list],
            placeholder: 'Filter ID Anggota (#KT-00002)...',
            allowEmptyOption: true,
            preload: true,
            load: async (q, cb) => {
                try {
                    const res = await fetch('{{ route('admin.users.search') }}?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                    cb([{ id: '', member_code: 'ALL', name: 'Semua User', phone: '' }, ...await res.json()]);
                } catch { cb(); }
            },
            render: {
                option: (d, e) => d.id === '' ? `<div class="py-1 font-bold text-slate-700">Semua User</div>` : `<div class="py-1"><div class="font-bold text-slate-800">#${e(d.member_code)} · ${e(d.name)}</div><div class="text-xs text-slate-400">${e(d.phone || '-')}</div></div>`,
                item: (d, e) => d.id === '' ? `<div>Semua User</div>` : `<div><span class="font-mono font-bold text-[#59171b]">#${e(d.member_code)}</span> · ${e(d.name)}</div>`
            },
            onChange: () => dt.ajax.reload()
        });
    })();
</script>
@endpush
@endsection
