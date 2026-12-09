@extends('layouts.user')
@section('title', 'Tarik Dana')
@section('content')
<a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500"><i data-lucide="chevron-left" class="w-4 h-4"></i>Kembali</a>
<p class="label mt-3">Penarikan</p>
<h1 class="text-[28px] font-extrabold text-[#2d0b0e] leading-tight">Tarik dana</h1>
<p class="text-sm text-slate-500 mt-1">Ajukan penarikan ke rekening kamu.</p>

<div class="card p-5 mt-5">
    <p class="text-xs text-slate-500">Saldo tersedia</p>
    <p class="text-3xl font-extrabold text-[#2d0b0e]">{{ rupiah($user->available) }}</p>
    @if($user->held)<p class="text-xs text-amber-600 mt-1">{{ rupiah($user->held) }} sedang diproses</p>@endif
</div>

@if(! $user->bank_account_number)
    <div class="card p-5 mt-4 text-center">
        <i data-lucide="landmark" class="w-9 h-9 mx-auto text-blue-500"></i>
        <p class="font-bold mt-2">Rekening belum diatur</p>
        <p class="text-xs text-slate-500 mt-1 mb-4">Isi nomor rekening kamu dulu di pengaturan profil.</p>
        <a href="{{ route('profile') }}#rekening" class="btn">Atur rekening</a>
    </div>
@else
    <form method="POST" action="{{ route('withdraw.store') }}" class="card p-5 mt-4 space-y-4">
        @csrf
        <div class="rounded-2xl bg-[#fff3e8] p-4 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white text-[#59171b] grid place-items-center"><i data-lucide="landmark" class="w-5 h-5"></i></div>
            <div class="flex-1 min-w-0"><p class="font-bold text-sm">{{ $user->bank_name }} · {{ $user->masked_account }}</p><p class="text-xs text-slate-500 truncate">{{ $user->bank_account_name }}</p></div>
            <a href="{{ route('profile') }}#rekening" class="text-xs font-bold text-[#59171b]">Ubah</a>
        </div>
        <div>
            <label class="text-xs font-bold text-slate-600">Nominal penarikan</label>
            <div class="relative mt-1.5"><span class="absolute left-4 top-3.5 text-sm font-bold text-slate-400">Rp</span>
                <input name="amount" data-rupiah inputmode="numeric" required value="{{ old('amount') }}" class="inp !pl-11 !font-extrabold" placeholder="0"></div>
            <p class="text-[11px] text-slate-400 mt-1">Minimal {{ rupiah($min) }}</p>
            @error('amount')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
            <button type="button" onclick="document.querySelector('[name=amount]').value={{ $user->available }}.toLocaleString('id-ID')" class="text-xs font-bold text-[#59171b] mt-2">Tarik semua saldo</button>
        </div>
        <div>
            <label class="text-xs font-bold text-slate-600">PIN keamanan</label>
            <input type="password" name="pin" inputmode="numeric" maxlength="6" required class="inp mt-1.5" placeholder="6 digit PIN">
            @error('pin')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
        </div>
        <button class="btn">Ajukan penarikan</button>
    </form>
@endif
@endsection
