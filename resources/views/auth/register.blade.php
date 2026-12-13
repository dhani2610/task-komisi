@extends('layouts.guest')
@section('title', 'Daftar')
@section('heading', 'Buat akun baru')
@section('sub', 'Daftar gratis dan mulai dapat insentif dari project')
@section('footer')
    Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#fed7b8] underline">Masuk</a>
@endsection
@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    @foreach([['name','Nama lengkap','user-round','text','Raka Adinata'],['phone','Nomor HP','phone','tel','08123456789']] as [$f,$l,$ic,$t,$ph])
    <div>
        <label class="text-xs font-bold text-slate-600">{{ $l }}</label>
        <div class="relative mt-1.5"><i data-lucide="{{ $ic }}" class="w-[18px] h-[18px] absolute left-3.5 top-3.5 text-slate-400"></i>
            <input type="{{ $t }}" name="{{ $f }}" value="{{ old($f) }}" required class="inp" placeholder="{{ $ph }}"></div>
        @error($f)<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
    </div>
    @endforeach
    <div>
        <label class="text-xs font-bold text-slate-600">Password</label>
        <div class="relative mt-1.5"><i data-lucide="lock" class="w-[18px] h-[18px] absolute left-3.5 top-3.5 text-slate-400"></i>
            <input type="password" name="password" required class="inp" placeholder="Minimal 6 karakter"></div>
        @error('password')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="text-xs font-bold text-slate-600">Ulangi password</label>
        <div class="relative mt-1.5"><i data-lucide="shield-check" class="w-[18px] h-[18px] absolute left-3.5 top-3.5 text-slate-400"></i>
            <input type="password" name="password_confirmation" required class="inp" placeholder="Ulangi password"></div>
    </div>
    <button class="btn">Daftar</button>
</form>
@endsection
