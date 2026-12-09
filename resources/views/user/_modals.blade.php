{{-- Modal Tarik Saldo (persis video) --}}
<div id="withdrawModal" class="modal-bg" onclick="if(event.target===this) closeModal('withdrawModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="font-extrabold text-[18px] text-[#2d0b0e]">Tarik saldo</p>
                <p class="text-xs text-slate-500 mt-0.5">Dana diproses ke rekening utama kamu.</p>
            </div>
            <button type="button" onclick="closeModal('withdrawModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <div class="mt-4 rounded-2xl bg-[#fff3e8]/80 p-4 flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-500">Saldo tersedia</p>
                <p class="text-2xl font-extrabold text-[#59171b] mt-0.5">{{ rupiah($user->available) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Tujuan: {{ $user->bank_account_number ? $user->bank_name . ' ' . $user->masked_account : 'Belum diatur' }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white text-[#59171b] grid place-items-center shadow-sm"><i data-lucide="wallet" class="w-5 h-5"></i></div>
        </div>

        @if(! $user->bank_account_number)
            <div class="mt-4 text-center py-3">
                <p class="text-xs text-slate-500 mb-3">Atur rekening penarikan dulu sebelum menarik saldo.</p>
                <button type="button" onclick="closeModal('withdrawModal'); openModal('bankModal')" class="btn">Atur rekening sekarang</button>
            </div>
        @else
            <form id="wdForm" action="{{ route('withdraw.store') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { closeModal('withdrawModal'); setTimeout(() => location.reload(), 900); })">
                <div>
                    <label class="text-xs font-bold text-slate-700">Nominal penarikan</label>
                    <input name="amount" data-rupiah inputmode="numeric" required class="inp mt-1.5 !font-bold" placeholder="Contoh: 500.000">
                    <p class="text-[11px] text-slate-400 mt-1">Minimal {{ rupiah($minWithdraw) }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700">PIN keamanan</label>
                    <input type="password" name="pin" inputmode="numeric" maxlength="6" required class="inp mt-1.5" placeholder="6 digit PIN">
                    @if(! $user->withdrawal_pin)
                        <p class="text-[11px] text-amber-600 mt-1">Kamu belum mengatur PIN. <a href="{{ route('profile') }}" onclick="if(document.getElementById('pinModal')){event.preventDefault();closeModal('withdrawModal');openModal('pinModal');}" class="font-bold underline">Atur PIN sekarang</a></p>
                    @endif
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                    <span>Biaya admin</span><span class="font-bold text-[#59171b]">Rp0</span>
                </div>
                <button type="submit" class="btn">Ajukan penarikan</button>
                <p class="text-[11px] text-center text-slate-400">Dana diproses 1-2 hari kerja.</p>
            </form>
        @endif
    </div>
</div>

{{-- Modal Isi Ulang / Topup --}}
<div id="topupModal" class="modal-bg" onclick="if(event.target===this) closeModal('topupModal')">
    <div class="modal-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="font-extrabold text-[18px] text-[#2d0b0e]">Isi ulang saldo</p>
                <p class="text-xs text-slate-500 mt-0.5">Masukkan jumlah topup yang diinginkan.</p>
            </div>
            <button type="button" onclick="closeModal('topupModal')" class="w-8 h-8 grid place-items-center rounded-full text-slate-500 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <form action="{{ route('topup.store') }}" class="mt-4 space-y-3.5" onsubmit="event.preventDefault(); ajaxSubmit(this, () => { closeModal('topupModal'); setTimeout(() => location.reload(), 900); })">
            <div>
                <label class="text-xs font-bold text-slate-700">Jumlah topup</label>
                <div class="relative mt-1"><span class="absolute left-4 top-3.5 text-sm font-bold text-slate-400">Rp</span>
                    <input name="amount" data-rupiah inputmode="numeric" required class="inp !pl-11 !font-extrabold" placeholder="100.000"></div>
                <div class="flex gap-1.5 mt-2 flex-wrap">
                    @foreach([50000, 100000, 250000, 500000] as $q)
                        <button type="button" onclick="const i=this.closest('form').querySelector('[name=amount]'); i.value=({{ $q }}).toLocaleString('id-ID')" class="pill bg-[#fff3e8] text-[#59171b] !text-xs !px-2.5 !py-1">{{ number_format($q, 0, ',', '.') }}</button>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="btn">Ajukan topup</button>
        </form>
    </div>
</div>
