<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ site_name() }}</title>
    <link rel="icon" href="{{ site_favicon() }}">
    @include('partials.assets')
    <style>
        body { background: radial-gradient(1000px 600px at 50% -10%, #cfdcff 0%, #eef2ff 50%, #f4f6fb 100%); }
        .inp { width: 100%; border: 1.5px solid #e2e8f0; background: #fff; border-radius: 14px; padding: 13px 14px 13px 44px; font-size: 14px; outline: none; transition: .15s; }
        .inp:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.1); }
        .btn { width: 100%; border-radius: 14px; padding: 14px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg,#2563eb,#1d4ed8); color: #fff; box-shadow: 0 8px 20px rgba(37,99,235,.3); transition: .15s; }
        .btn:active { transform: scale(.98); }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 min-h-screen grid place-items-center p-5">
<div class="w-full max-w-[420px]">
    <div class="text-center mb-6">
        <div class="w-16 h-16 mx-auto rounded-3xl bg-gradient-to-br from-blue-500 to-blue-700 grid place-items-center shadow-xl shadow-blue-500/30 text-white overflow-hidden">
            @if(site_logo())<img src="{{ site_logo() }}" class="w-full h-full object-cover">@else<i data-lucide="wallet-cards" class="w-8 h-8"></i>@endif
        </div>
        <p class="mt-4 text-[11px] font-bold tracking-[.14em] text-blue-600 uppercase">{{ site_name() }}</p>
        <h1 class="text-2xl font-extrabold text-[#0f1b4d] mt-1">@yield('heading')</h1>
        <p class="text-sm text-slate-500 mt-1">@yield('sub')</p>
    </div>
    <div class="bg-white rounded-[26px] p-6 shadow-[0_10px_40px_rgba(30,64,175,.1)]">
        @yield('content')
    </div>
    <p class="text-center text-sm text-slate-500 mt-5">@yield('footer')</p>
</div>
<script>
    lucide.createIcons();
    document.querySelectorAll('[data-toggle-pass]').forEach(b => b.onclick = () => { const i = b.parentElement.querySelector('input'); i.type = i.type === 'password' ? 'text' : 'password'; });
</script>
</body>
</html>
