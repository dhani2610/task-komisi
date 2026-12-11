@extends('layouts.admin')
@section('title', 'Penarikan Dana')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Pengajuan penarikan</p><p class="text-xs text-slate-500">Saldo user sudah dikurangi saat pengajuan. Jika ditolak, saldo dikembalikan otomatis.</p></div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="w-64"><select id="f_uid" data-filter="user_id" data-no-ts class="fld"></select></div>
            <select data-filter="status" class="fld !w-auto"><option value="" selected>Semua status</option><option value="pending">Menunggu</option><option value="approved">Disetujui</option><option value="rejected">Ditolak</option></select>
        </div>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>User</th><th>Nominal</th><th>Saldo user</th><th>Rekening tujuan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/penarikan') }}';
    const dt = makeTable('#tbl', '{{ route('admin.withdrawals.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-400">${esc(r.email)}</p>` },
        { data: 'amount', render: v => `<span class="font-extrabold text-rose-600">${esc(v)}</span>` },
        { data: 'balance', orderable: false, render: (v, t, r) => `<span class="font-bold ${r.enough ? 'text-emerald-600' : 'text-rose-600'}">${esc(v)}</span><p class="text-[11px] ${r.enough ? 'text-emerald-500' : 'text-rose-500'}">${r.enough ? 'Saldo cukup' : 'Saldo tidak cukup'}</p>` },
        { data: 'bank', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)} · ${esc(r.account)}</p><p class="text-xs text-slate-400">a.n ${esc(r.holder)}</p>` },
        { data: 'date' },
        { data: 'status', render: (v, t, r) => badge(v) + (r.note ? `<p class="text-[11px] text-rose-500 mt-1 max-w-[180px]">${esc(r.note)}</p>` : '') },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-2">
            ${r.proof ? `<button class="abtn abtn-info" onclick="proof(${r.id})"><i data-lucide="image" class="w-3.5 h-3.5"></i>Bukti</button>` : ''}
            ${r.status === 'pending' ? `<button class="abtn abtn-ok" onclick="approveW(${r.id})"><i data-lucide="check" class="w-3.5 h-3.5"></i>Approve</button>
            <button class="abtn abtn-no" onclick="no(${r.id})"><i data-lucide="x" class="w-3.5 h-3.5"></i>Tolak</button>` : ''}
            <button class="abtn abtn-gray" onclick="notif(${r.id})"><i data-lucide="bell-ring" class="w-3.5 h-3.5"></i>Notif</button></div>` },
    ]);
    const proof = id => showProof(R[id].proof, 'Bukti transfer');
    const no = id => rejectDialog('Tolak penarikan', 'Alasan (mis. rekening salah / saldo tidak cukup)', `${base}/${id}/reject`, dt);
    const notif = id => openNotify(R[id].user_id, R[id].user, 'failed', 'Penarikan gagal', `Penarikan sebesar ${R[id].amount} gagal. Silakan coba lagi.`);

    async function approveW(id) {
        const w = R[id];
        const { isConfirmed, value } = await Swal.fire({
            title: 'Setujui penarikan?', showCancelButton: true, confirmButtonText: 'Approve', cancelButtonText: 'Batal', confirmButtonColor: '#16a34a',
            html: `<p class="text-sm text-slate-600 mb-3">Transfer <b>${esc(w.amount)}</b> ke <b>${esc(w.user)}</b> (${esc(w.bank)} ${esc(w.account)}).</p>
                   <label class="text-xs font-bold text-slate-500">Upload bukti transfer (opsional)</label><input id="wproof" type="file" accept="image/*" class="fld mt-1">`,
            preConfirm: () => { const f = document.getElementById('wproof').files[0]; const fd = new FormData(); if (f) fd.append('proof', f); return fd; },
        });
        if (!isConfirmed) return;
        const r = await api(`${base}/${id}/approve`, 'POST', value);
        toast(r.message, r.ok); if (r.ok) dt.ajax.reload(null, false);
    }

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
