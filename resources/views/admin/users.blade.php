@extends('layouts.admin')
@section('title', 'User Management')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Semua akun</p><p class="text-xs text-slate-500">Edit data, nonaktifkan akun agar tidak bisa login, atau hapus akun.</p></div>
        <div class="flex flex-wrap gap-2">
            <select data-filter="role" class="fld !w-auto"><option value="">Semua role</option><option value="user">User</option><option value="superadmin">Superadmin</option></select>
            <select data-filter="status" class="fld !w-auto"><option value="">Semua status</option><option value="active">Aktif</option><option value="suspended">Ditangguhkan</option><option value="blocked">Diblokir / Nonaktif</option></select>
            <button type="button" class="abtn abtn-primary" onclick="openUserModal()"><i data-lucide="user-plus" class="w-4 h-4"></i>Tambah akun</button>
        </div>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>Nama</th><th>No. HP</th><th>Role</th><th>Saldo</th><th>Dibekukan</th><th>Skor</th><th>Status</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/users') }}';
    const roleBadge = { user: 'badge-slate', admin: 'badge-blue', superadmin: 'badge-amber' };
    const tierBadge = { Bronze: 'bg-orange-50 text-orange-600', Silver: 'bg-slate-100 text-slate-600', Gold: 'bg-amber-50 text-amber-600', Platinum: 'bg-indigo-50 text-indigo-600' };
    const dt = makeTable('#tbl', '{{ route('admin.users.data') }}', [
        { data: 'id', render: (v, t, r) => `<span class="font-mono text-xs font-bold text-[#59171b]">#${esc(r.member_code)}</span>` },
        { data: 'name', render: (v, t, r) => `<div class="flex items-center gap-3"><div class="w-9 h-9 rounded-full bg-[#fde8d7] text-[#59171b] font-bold grid place-items-center text-xs shrink-0">${esc(r.initials)}</div>
            <div><p class="font-bold">${esc(v)} ${r.role === 'user' ? `<span class="badge ${tierBadge[r.tier] || 'badge-slate'} ml-1">${esc(r.tier)}</span>` : ''}</p><p class="text-xs text-slate-400">${esc(r.phone || '-')}</p></div></div>` },
        { data: 'phone', render: v => esc(v || '-') },
        { data: 'role', render: v => `<span class="badge ${roleBadge[v]} capitalize">${v}</span>` },
        { data: 'balance', render: v => `<span class="font-bold">${esc(v)}</span>` },
        { data: 'frozen', orderable: false, render: v => `<span class="text-xs font-semibold text-slate-600">${esc(v)}</span>` },
        { data: 'credit_score', orderable: false, render: v => `<span class="font-bold text-emerald-600">${esc(v)}<span class="text-slate-400 font-normal text-xs">/100</span></span>` },
        { data: 'status', render: v => badge(v) },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-1.5 flex-wrap">
            <button type="button" class="abtn abtn-info" onclick="openUserModal(${r.id})"><i data-lucide="pencil" class="w-3.5 h-3.5"></i>Edit</button>
            ${!r.is_self ? `<button type="button" class="abtn ${r.status === 'active' ? 'abtn-gray' : 'abtn-ok'}" onclick="toggleUser(${r.id})" title="${r.status === 'active' ? 'Nonaktifkan' : 'Aktifkan'}"><i data-lucide="${r.status === 'active' ? 'user-x' : 'user-check'}" class="w-3.5 h-3.5"></i>${r.status === 'active' ? 'Nonaktifkan' : 'Aktifkan'}</button>
            <button type="button" class="abtn abtn-no" onclick="delUser(${r.id})" title="Hapus permanen"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>` : ''}
            ${r.role === 'user' ? `<button type="button" class="abtn abtn-gray" onclick="notif(${r.id})" title="Kirim notifikasi"><i data-lucide="bell-ring" class="w-3.5 h-3.5"></i></button>` : ''}</div>` },
    ]);

    const notif = id => openNotify(R[id].id, R[id].name, 'info');

    async function toggleUser(id) {
        const u = R[id];
        const act = u.status === 'active';
        const c = await Swal.fire({
            title: act ? 'Nonaktifkan akun?' : 'Aktifkan kembali?',
            text: act ? `${u.name} tidak akan bisa login lagi.` : `${u.name} akan bisa login kembali.`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: act ? 'Ya, nonaktifkan' : 'Ya, aktifkan', cancelButtonText: 'Batal',
            confirmButtonColor: act ? '#e11d48' : '#16a34a'
        });
        if (!c.isConfirmed) return;
        const r = await api(`${base}/${id}/toggle-status`, 'POST');
        toast(r.message, r.ok);
        if (r.ok) dt.ajax.reload(null, false);
    }

    async function delUser(id) {
        const u = R[id];
        const c = await Swal.fire({
            title: 'Hapus akun permanen?',
            text: `${u.name} (${u.phone || '-'}) beserta seluruh riwayatnya akan dihapus.`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#e11d48'
        });
        if (!c.isConfirmed) return;
        const r = await api(`${base}/${id}`, 'DELETE');
        toast(r.message, r.ok);
        if (r.ok) dt.ajax.reload(null, false);
    }

    async function openUserModal(id = null) {
        const u = id ? R[id] : { name: '', phone: '', role: 'user', tier: 'Bronze', status: 'active', frozen_raw: 0 };
        const opt = (arr, cur) => arr.map(([v, l]) => `<option value="${v}" ${v === cur ? 'selected' : ''}>${l}</option>`).join('');
        const fmtRp = v => { const d = String(v ?? '').replace(/\D/g, ''); return d ? Number(d).toLocaleString('id-ID') : ''; };
        const { isConfirmed, value } = await Swal.fire({
            title: id ? 'Edit akun' : 'Tambah akun', showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal', confirmButtonColor: '#59171b', width: 520,
            html: `<div class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold text-slate-500">Nama</label><input id="u_name" class="fld mt-1" value="${esc(u.name)}"></div>
                    <div><label class="text-xs font-bold text-slate-500">No. HP</label><input id="u_phone" class="fld mt-1" value="${esc(u.phone)}" placeholder="08123456789"></div></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold text-slate-500">Role</label><select id="u_role" class="fld mt-1">${opt([['user', 'User'], ['superadmin', 'Superadmin']], u.role)}</select></div>
                    <div><label class="text-xs font-bold text-slate-500">Level / Tier</label><select id="u_tier" class="fld mt-1">${opt([['Bronze', 'Bronze'], ['Silver', 'Silver'], ['Gold', 'Gold'], ['Platinum', 'Platinum']], u.tier || 'Bronze')}</select></div>
                    ${id ? `<div><label class="text-xs font-bold text-slate-500">Status akun</label><select id="u_status" class="fld mt-1">${opt([['active', 'Aktif'], ['suspended', 'Ditangguhkan'], ['blocked', 'Diblokir / Nonaktif']], u.status)}</select></div>
                    <div><label class="text-xs font-bold text-slate-500">Skor kredit (0-100)</label><input id="u_score" type="number" min="0" max="100" class="fld mt-1 font-bold" value="${esc(u.credit_score ?? 80)}"></div>
                    <div class="col-span-2"><label class="text-xs font-bold text-slate-500">Dana dibekukan (Rp)</label><input id="u_frozen" type="text" inputmode="numeric" class="fld mt-1 font-bold" value="${fmtRp(u.frozen_raw || 0)}" placeholder="0"></div>` : ''}</div>
                <div><label class="text-xs font-bold text-slate-500">${id ? 'Password baru (kosongkan jika tidak diganti)' : 'Password'}</label><input id="u_pass" type="text" class="fld mt-1" placeholder="Minimal 6 karakter"></div></div>`,
            didOpen: () => {
                initSelectSearch(Swal.getHtmlContainer());
                const fr = document.getElementById('u_frozen');
                if (fr) fr.addEventListener('input', () => { fr.value = fmtRp(fr.value); });
            },
            preConfirm: async () => {
                const d = { name: u_name.value, phone: u_phone.value, role: u_role.value, tier: u_tier.value, password: u_pass.value };
                if (id) { d.status = u_status.value; d.frozen_balance = (u_frozen.value || '0').replace(/\D/g, ''); d.credit_score = u_score.value; }
                const r = await api(id ? `${base}/${id}` : base, id ? 'PUT' : 'POST', d);
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        });
        if (isConfirmed) { toast(value.message); dt.ajax.reload(null, false); }
    }
</script>
@endpush
@endsection
