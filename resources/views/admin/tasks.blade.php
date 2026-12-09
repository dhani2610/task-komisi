@extends('layouts.admin')
@section('title', 'Kelola Task')
@push('head')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
    <style>
        .note-editor.note-frame { border:1.5px solid #e2e8f0 !important; border-radius:12px !important; overflow:hidden; }
        .note-toolbar { background:#f8fafc !important; border-bottom:1px solid #e2e8f0 !important; }
        .note-editable { background:#fff !important; font-size:13.5px !important; text-align:left !important; }
    </style>
@endpush
@section('content')
<div class="panel">
    <div class="p-5 flex flex-wrap items-center gap-3 justify-between">
        <div><p class="font-extrabold text-[#2d0b0e]">Daftar task</p><p class="text-xs text-slate-500">Atur task, komisi, dan link tujuan redirect yang tampil di user.</p></div>
        <button type="button" class="abtn abtn-primary" onclick="openTaskModal()"><i data-lucide="plus" class="w-4 h-4"></i>Tambah task</button>
    </div>
    <table id="tbl" class="display"><thead><tr><th>#</th><th>Task</th><th>Redirect ke</th><th>Komisi</th><th>Status</th><th>Klaim</th><th>Aksi</th></tr></thead></table>
</div>
@push('scripts')
<script>
    const base = '{{ url('admin/task') }}';
    const dt = makeTable('#tbl', '{{ route('admin.tasks.data') }}', [
        { data: 'id', render: v => '#' + v },
        { data: 'title', render: (v, t, r) => `<div class="flex items-center gap-3">${r.logo ? `<img src="${esc(r.logo)}" class="w-9 h-9 object-contain shrink-0">` : ''}<div class="min-w-0"><p class="font-bold max-w-[230px] truncate">${esc(v)}</p><span class="badge badge-blue mt-1">${esc(r.category)}</span></div></div>` },
        { data: 'url', render: v => `<a href="${esc(v)}" target="_blank" rel="noopener" class="text-[#59171b] text-xs break-all inline-block max-w-[220px]">${esc(v)}</a>` },
        { data: 'commission', render: v => `<span class="font-extrabold text-emerald-600">${esc(v)}</span>` },
        { data: 'is_active', render: v => v ? '<span class="badge badge-emerald">Aktif</span>' : '<span class="badge badge-slate">Nonaktif</span>' },
        { data: 'claims', orderable: false },
        { data: null, orderable: false, render: (v, t, r) => `<div class="flex gap-2"><button type="button" class="abtn abtn-info" onclick="openTaskModal(${r.id})"><i data-lucide="pencil" class="w-3.5 h-3.5"></i>Edit</button>
            <button type="button" class="abtn abtn-no" onclick="delTask(${r.id})"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button></div>` },
    ]);

    function fmtRp(val) {
        const d = String(val ?? '').replace(/\D/g, '');
        return d ? Number(d).toLocaleString('id-ID') : '';
    }

    async function openTaskModal(id = null) {
        const t = id ? R[id] : { title: '', description: '', url: '', commission_raw: '', category: 'Marketplace', is_active: true };
        const { isConfirmed, value } = await Swal.fire({
            title: id ? 'Edit task' : 'Tambah task', showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal', confirmButtonColor: '#59171b', width: 640,
            html: `<div class="space-y-3">
                <div><label class="text-xs font-bold text-slate-500">Judul task</label><input id="f_title" class="fld mt-1" value="${esc(t.title)}"></div>
                <div><label class="text-xs font-bold text-slate-500 mb-1 block">Deskripsi / langkah</label><textarea id="f_desc"></textarea></div>
                <div><label class="text-xs font-bold text-slate-500">Link redirect</label><input id="f_url" class="fld mt-1" placeholder="https://..." value="${esc(t.url)}"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="text-xs font-bold text-slate-500">Komisi (Rp)</label><input id="f_com" type="text" inputmode="numeric" class="fld mt-1 font-bold" value="${fmtRp(t.commission_raw)}" placeholder="10.000"></div>
                    <div><label class="text-xs font-bold text-slate-500">Kategori</label><input id="f_cat" class="fld mt-1" list="cats" value="${esc(t.category)}"><datalist id="cats"><option>Marketplace<option>Sosial Media<option>Aplikasi</datalist></div></div>
                <div><label class="text-xs font-bold text-slate-500">Logo task (opsional, PNG/SVG/JPG)</label><input id="f_logo" type="file" accept="image/*" class="fld mt-1">
                    ${t.logo ? `<img src="${esc(t.logo)}" class="mt-2 h-10 object-contain">` : ''}</div>
                <label class="flex items-center gap-2 text-sm font-semibold"><input id="f_act" type="checkbox" ${t.is_active ? 'checked' : ''} class="w-4 h-4"> Task aktif (tampil di user)</label></div>`,
            didOpen: () => {
                $('#f_desc').summernote({
                    height: 170,
                    placeholder: 'Tulis langkah-langkah task di sini...',
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['codeview']]
                    ]
                });
                $('#f_desc').summernote('code', t.description || '');
                const c = document.getElementById('f_com');
                c.addEventListener('input', () => { c.value = fmtRp(c.value); });
            },
            willClose: () => {
                if ($('#f_desc').next('.note-editor').length) $('#f_desc').summernote('destroy');
            },
            preConfirm: async () => {
                const fd = new FormData();
                fd.append('title', f_title.value);
                fd.append('description', $('#f_desc').summernote('code'));
                fd.append('url', f_url.value);
                fd.append('commission', f_com.value.replace(/\D/g, ''));
                fd.append('category', f_cat.value);
                if (f_act.checked) fd.append('is_active', 1);
                if (f_logo.files[0]) fd.append('logo', f_logo.files[0]);
                const r = await api(id ? `${base}/${id}` : base, id ? 'PUT' : 'POST', fd);
                if (!r.ok) { Swal.showValidationMessage(r.message); return false; } return r;
            },
        });
        if (isConfirmed) { toast(value.message); dt.ajax.reload(null, false); }
    }

    async function delTask(id) {
        const c = await Swal.fire({ title: 'Hapus task?', text: R[id].title + ' beserta klaimnya akan dihapus.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal', confirmButtonColor: '#e11d48' });
        if (!c.isConfirmed) return;
        const r = await api(`${base}/${id}`, 'DELETE'); toast(r.message, r.ok); if (r.ok) dt.ajax.reload(null, false);
    }
</script>
@endpush
@endsection
