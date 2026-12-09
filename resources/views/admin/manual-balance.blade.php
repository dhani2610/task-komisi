@extends('layouts.admin')
@section('title', 'Tambah Saldo')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div>
            <p class="font-extrabold text-[#2d0b0e]">Riwayat Tambah Saldo Manual</p>
            <p class="text-xs text-slate-500">Pilih user dan masukkan nominal untuk menambah saldo secara langsung.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                <span>Dari</span>
                <input type="date" data-filter="date_from" class="fld !w-auto !py-1.5 !text-xs">
                <span>s/d</span>
                <input type="date" data-filter="date_to" class="fld !w-auto !py-1.5 !text-xs">
            </div>
            <button type="button" class="abtn abtn-primary" onclick="openAddBalanceModal()"><i data-lucide="plus-circle" class="w-4 h-4"></i>Tambah saldo</button>
        </div>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>User</th><th>Nominal</th><th>Catatan</th><th>Oleh</th><th>Tanggal</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const dt = makeTable('#tbl', '{{ route('admin.manual-balance.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'user', orderable: false, render: (v, t, r) => `<p class="font-bold">${esc(v)}</p><p class="text-xs text-slate-400">${esc(r.phone || '-')}</p>` },
        { data: 'amount', render: v => `<span class="font-extrabold text-emerald-600">+${esc(v)}</span>` },
        { data: 'note', render: v => `<span class="text-xs text-slate-600">${esc(v)}</span>` },
        { data: 'admin', orderable: false, render: v => `<span class="badge badge-blue">${esc(v)}</span>` },
        { data: 'date' },
    ]);

    function fmtRp(val) {
        const d = String(val ?? '').replace(/\D/g, '');
        return d ? Number(d).toLocaleString('id-ID') : '';
    }

    function openAddBalanceModal() {
        let ts = null;
        Swal.fire({
            title: 'Tambah Saldo Manual', width: 480, showCancelButton: true, confirmButtonText: 'Tambahkan', cancelButtonText: 'Batal', confirmButtonColor: '#59171b',
            html: `<div class="space-y-3 text-sm">
                <div><label class="text-xs font-bold text-slate-500">Pilih User</label>
                <select id="mb_uid" data-no-ts class="mt-1"></select></div>
                <div><label class="text-xs font-bold text-slate-500">Jumlah Saldo (Rp)</label>
                <input id="mb_amt" type="text" inputmode="numeric" class="fld mt-1 font-extrabold text-base" placeholder="100.000"></div>
                <div><label class="text-xs font-bold text-slate-500">Catatan (opsional)</label>
                <input id="mb_note" class="fld mt-1" maxlength="200" placeholder="Bonus / Penyesuaian saldo"></div></div>`,
            didOpen: async () => {
                const amt = document.getElementById('mb_amt');
                amt.addEventListener('input', () => { amt.value = fmtRp(amt.value); });

                const r = await fetch('{{ route('admin.users.search') }}', { headers: { Accept: 'application/json' } });
                const list = await r.json();
                ts = new TomSelect('#mb_uid', {
                    valueField: 'id', labelField: 'member_code', searchField: ['member_code', 'id', 'phone', 'name'],
                    options: list,
                    placeholder: 'Cari ID Anggota (#KT-00002) atau No. HP...',
                    dropdownParent: 'body',
                    preload: true,
                    load: async (q, cb) => {
                        try {
                            const res = await fetch('{{ route('admin.users.search') }}?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                            cb(await res.json());
                        } catch { cb(); }
                    },
                    render: {
                        option: (d, e) => `<div class="py-1"><div class="font-bold text-slate-800">#${e(d.member_code)} · ${e(d.name)}</div><div class="text-xs text-slate-400">${e(d.phone || '-')} · Saldo: Rp ${Number(d.balance || 0).toLocaleString('id-ID')}</div></div>`,
                        item: (d, e) => `<div><span class="font-mono font-bold text-[#59171b]">#${e(d.member_code)}</span> · ${e(d.name)}</div>`
                    }
                });
            },
            preConfirm: async () => {
                const uid = ts ? ts.getValue() : '';
                if (!uid) { Swal.showValidationMessage('Pilih user terlebih dahulu.'); return false; }
                const r = await api('{{ route('admin.manual-balance.store') }}', 'POST', {
                    user_id: uid,
                    amount: mb_amt.value.replace(/\D/g, ''),
                    note: mb_note.value,
                });
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        }).then(x => { if (x.isConfirmed) { toast(x.value.message); dt.ajax.reload(null, false); } });
    }
</script>
@endpush
@endsection
