<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password - {{ config('app.name', 'Klinik Sehat') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F3F6FB]">

    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">

        <a href="/" class="flex items-center gap-3 mb-8">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-500 shadow-md shadow-blue-200">
                <svg viewBox="0 0 48 48" class="h-8 w-8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 8H28V20H40V28H28V40H20V28H8V20H20V8Z" fill="white"/>
                    <path d="M38 6L39.2 9.8L43 11L39.2 12.2L38 16L36.8 12.2L33 11L36.8 9.8L38 6Z" fill="white" fill-opacity="0.9"/>
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-2xl font-extrabold tracking-tight">
                    <span class="text-blue-700">KLINIK</span> <span class="text-emerald-500">SEHAT</span>
                </span>
                <span class="block text-sm text-slate-500">Sistem Informasi Klinik</span>
            </span>
        </a>

        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 px-8 py-9 sm:px-10 sm:py-10">

            <h1 class="text-2xl font-bold text-slate-900 text-center">Lupa Password</h1>
            <p class="mt-1 text-sm text-slate-500 text-center">
                Masukkan email Anda, kami akan kirimkan link untuk mengatur ulang password
            </p>

            @if (session('status'))
                <div class="mt-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0-.83.67-1.5 1.5-1.5h16.5c.83 0 1.5.67 1.5 1.5v10.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 8.15 6.11a1.5 1.5 0 0 0 1.8 0L21 7" />
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="Masukkan email Anda"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pl-11 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-blue-700 py-3.5 text-sm font-semibold text-white shadow-sm shadow-blue-200 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Kirim Link Reset Password
                </button>

                <p class="text-center text-sm text-slate-500 pt-1">
                    Ingat password Anda?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Kembali ke login</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>