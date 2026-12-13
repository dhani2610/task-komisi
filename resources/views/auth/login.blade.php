@extends('layouts.guest')
@section('title', 'Masuk')
@section('heading', 'Selamat datang kembali')
@section('sub', 'Masuk untuk lanjut mengerjakan project & insentif')
@section('footer')
    Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-[#fed7b8] underline">Daftar sekarang</a>
@endsection
@section('content')
<form method="POST" action="{{ url('/login') }}" class="space-y-4">
    @csrf
    @if($errors->any())
        <div class="rounded-xl bg-rose-50 text-rose-600 text-sm px-3.5 py-2.5 border border-rose-100">{{ $errors->first() }}</div>
    @endif
    <div>
        <label class="text-xs font-bold text-slate-600">Nomor HP</label>
        <div class="relative mt-1.5"><i data-lucide="phone" class="w-[18px] h-[18px] absolute left-3.5 top-3.5 text-slate-400"></i>
            <input type="tel" name="phone" value="{{ old('phone') }}" required autofocus inputmode="tel" class="inp" placeholder="08123456789"></div>
    </div>
    <div>
        <label class="text-xs font-bold text-slate-600">Password</label>
        <div class="relative mt-1.5"><i data-lucide="lock" class="w-[18px] h-[18px] absolute left-3.5 top-3.5 text-slate-400"></i>
            <input type="password" name="password" required class="inp" placeholder="••••••••">
            <button type="button" data-toggle-pass class="absolute right-3.5 top-3.5 text-slate-400"><i data-lucide="eye" class="w-[18px] h-[18px]"></i></button></div>
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-500"><input type="checkbox" name="remember" class="rounded accent-[#59171b]"> Ingat saya</label>
    <button class="btn">Masuk</button>
</form>
@endsection
