@extends('layouts.admin')
@section('title', 'Slider Promo')
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Slider Beranda User</p><p class="text-xs text-slate-500">Atur banner promo yang tampil bergantian di halaman Beranda user.</p></div>
        <button type="button" class="abtn abtn-primary" onclick="openSliderModal()"><i data-lucide="plus" class="w-4 h-4"></i>Tambah slider</button>
    </div>
    <table id="tbl" class="display"><thead><tr><th>Urutan</th><th>Judul &amp; Badge</th><th>Subjudul</th><th>Gambar</th><th>Status</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/slider') }}';
    const dt = makeTable('#tbl', '{{ route('admin.sliders.data') }}', [
        { data: 'sort_order', render: v => '#' + v },
        { data: 'title', render: (v, t, r) => `<span class="badge badge-blue mb-1">${esc(r.badge)}</span><p class="font-bold max-w-[240px]">${esc(v)}</p>` },
        { data: 'subtitle', render: v => `<p class="text-xs text-slate-500 max-w-[260px]">${esc(v || '-')}</p>` },
        { data: 'image', orderable: false, render: v => v ? `<img src="${esc(v)}" class="h-10 w-16 object-cover rounded-lg border cursor-pointer" onclick="showProof('${esc(v)}','Background Slider')">` : '<span class="text-xs text-slate-400">Gradient biru</span>' },
        { data: 'is_active', render: v => v ? '<span class="badge badge-emerald">Aktif</span>' : '<span class="badge badge-slate">Nonaktif</span>' },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-2">
            <button type="button" class="abtn abtn-info" onclick="openSliderModal(${r.id})"><i data-lucide="pencil" class="w-3.5 h-3.5"></i>Edit</button>
            <button type="button" class="abtn abtn-no" onclick="delSlider(${r.id})"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button></div>` },
    ], { order: [[0, 'asc']] });

    async function openSliderModal(id = null) {
        const s = id ? R[id] : { badge: 'PROMO', title: '', subtitle: '', sort_order: 0, is_active: true };
        const { isConfirmed, value } = await Swal.fire({
            title: id ? 'Edit slider' : 'Tambah slider', showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal', confirmButtonColor: '#59171b', width: 520,
            html: `<div class="space-y-3">
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2"><label class="text-xs font-bold text-slate-500">Badge kecil</label><input id="s_badge" class="fld mt-1" value="${esc(s.badge)}" placeholder="PROMO AKHIR PEKAN"></div>
                    <div><label class="text-xs font-bold text-slate-500">Urutan</label><input id="s_ord" type="number" min="0" class="fld mt-1" value="${esc(s.sort_order)}"></div>
                </div>
                <div><label class="text-xs font-bold text-slate-500">Judul utama</label><input id="s_title" class="fld mt-1" value="${esc(s.title)}" placeholder="Komisi ekstra hingga +35%"></div>
                <div><label class="text-xs font-bold text-slate-500">Subjudul</label><textarea id="s_sub" rows="2" class="fld mt-1">${esc(s.subtitle)}</textarea></div>
                <div><label class="text-xs font-bold text-slate-500">Gambar latar (opsional, default gradient biru)</label><input id="s_img" type="file" accept="image/*" class="fld mt-1"></div>
                <label class="flex items-center gap-2 text-sm font-semibold"><input id="s_act" type="checkbox" ${s.is_active ? 'checked' : ''} class="w-4 h-4"> Aktif (tampil di beranda user)</label></div>`,
            preConfirm: async () => {
                const fd = new FormData();
                fd.append('badge', s_badge.value);
                fd.append('title', s_title.value);
                fd.append('subtitle', s_sub.value);
                fd.append('sort_order', s_ord.value || 0);
                if (s_act.checked) fd.append('is_active', 1);
                if (s_img.files[0]) fd.append('image', s_img.files[0]);
                const r = await api(id ? `${base}/${id}` : base, id ? 'PUT' : 'POST', fd);
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        });
        if (isConfirmed) { toast(value.message); dt.ajax.reload(null, false); }
    }

    async function delSlider(id) {
        const c = await Swal.fire({ title: 'Hapus slider?', text: R[id].title, icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal', confirmButtonColor: '#e11d48' });
        if (!c.isConfirmed) return;
        const r = await api(`${base}/${id}`, 'DELETE'); toast(r.message, r.ok); if (r.ok) dt.ajax.reload(null, false);
    }
</script>
@endpush
@endsection
