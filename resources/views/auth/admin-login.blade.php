<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SI HIMA Informatika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('layouts._tema')
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .hero-bg {
            background:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px) 0 0 / 32px 32px,
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px) 0 0 / 32px 32px,
                radial-gradient(circle at 85% 8%, rgba(255,255,255,.10) 0, transparent 38%),
                radial-gradient(circle at 10% 100%, rgba(0,0,0,.30) 0, transparent 45%),
                linear-gradient(160deg, #7A1328 0%, #4A0012 100%);
        }
        .page-bg {
            background:
                radial-gradient(circle at 0% 0%, #fbe9ee 0, transparent 40%),
                radial-gradient(circle at 100% 100%, #f7dde4 0, transparent 40%),
                #fdf6f8;
        }
    </style>
</head>
<body class="min-h-screen page-bg flex items-center justify-center p-4 md:p-8">

    <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-xl shadow-red-900/10
                md:max-w-5xl md:flex md:shadow-2xl md:shadow-red-900/20">

        {{-- ============ PANEL KIRI / CARD INFO (desktop saja) ============ --}}
        <div class="hero-bg relative hidden md:flex overflow-hidden text-white md:w-1/2 md:p-10 flex-col justify-center">

            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-black/10"></div>

            <div class="relative">
                <h2 class="font-extrabold leading-tight text-4xl">
                    Panel Admin<br>SI HIMA
                </h2>

                <span class="inline-flex items-center gap-2 mt-4 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                    versi 1.0.0
                </span>

                <p class="mt-4 text-base text-white/90 leading-relaxed">
                    Panel pengelolaan resmi HIMA Informatika untuk mengatur data anggota, kegiatan, dan informasi organisasi secara terpusat, rapi, dan mudah dipantau oleh pengurus.
                </p>
            </div>
        </div>

        {{-- ============ PANEL KANAN / FORM ============ --}}
        <div class="bg-white md:w-1/2 px-6 py-8 md:p-10 flex flex-col justify-center">

            <div class="flex items-center gap-3 md:flex-col md:gap-0 md:text-center">
                <div class="w-14 h-14 md:w-16 md:h-16 shrink-0 rounded-2xl bg-rose-50 flex items-center justify-center">
                    <x-logo tinggi="h-9 md:h-11" />
                </div>
                <div class="md:mt-3">
                    <h1 class="text-lg md:text-2xl font-extrabold text-[#6B1124] leading-tight">SI HIMA Informatika</h1>
                    <p class="text-gray-500 text-sm">Panel Admin</p>
                </div>
            </div>

            <div class="mt-6">
                <h2 class="text-xl md:text-2xl font-extrabold text-[#6B1124]">Masuk sebagai Admin</h2>
                <p class="text-gray-500 text-sm mt-1">Silakan masuk menggunakan akun admin Anda.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mt-4 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mt-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="mt-5">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-gray-800 mb-1.5">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.24a2.25 2.25 0 01-1.07 1.92l-7.5 4.62a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.92V6.75"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="Masukkan email"
                               class="w-full pl-12 pr-4 py-3 bg-gray-50 border rounded-xl text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#6B1124] focus:border-transparent
                                      {{ $errors->has('email') ? 'border-red-400' : 'border-gray-200' }}">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-gray-800 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3A5.25 5.25 0 0012 1.5zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" required
                               placeholder="Masukkan password"
                               class="w-full pl-12 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#6B1124] focus:border-transparent">
                        <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-[#6B1124]">
                            <svg id="eyeOff" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.22A10.48 10.48 0 001.93 12c1.29 4.1 5.11 7.05 9.57 7.05 1.6 0 3.12-.38 4.46-1.06M6.23 6.23A10.45 10.45 0 0112 4.95c4.46 0 8.28 2.95 9.57 7.05a10.5 10.5 0 01-4.29 5.48M6.23 6.23L3 3m3.23 3.23l3.65 3.65m7.89 7.89L21 21m-3.23-3.23l-3.65-3.65m0 0a3 3 0 10-4.24-4.24m4.24 4.24L9.88 9.88"/>
                            </svg>
                            <svg id="eyeOn" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 010-.64C3.42 7.51 7.36 4.5 12 4.5s8.58 3.01 9.96 7.18a1 1 0 010 .64C20.58 16.49 16.64 19.5 12 19.5s-8.58-3.01-9.96-7.18z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center mb-6">
                    <label for="remember" class="flex items-center text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-4 h-4 rounded border-gray-300 text-[#6B1124] focus:ring-[#6B1124]">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-[#6B1124] hover:bg-[#4A0012] text-white font-bold text-sm
                               shadow-lg shadow-red-900/30 transition active:scale-[.98] flex items-center justify-center gap-2">
                    Masuk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </button>
            </form>

            <div class="flex items-center gap-3 mt-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <a href="{{ route('mahasiswa.login') }}" class="text-xs font-medium text-[#6B1124] hover:underline whitespace-nowrap">
                    Login sebagai mahasiswa →
                </a>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <p class="text-center text-[11px] text-gray-500 mt-8">
                Universitas La Tansa Mashiro <span class="mx-1">•</span> HIMA Informatika
            </p>
        </div>
    </div>

    <script>
        const pwd = document.getElementById('password');
        const btn = document.getElementById('togglePassword');
        const eyeOn = document.getElementById('eyeOn');
        const eyeOff = document.getElementById('eyeOff');

        btn.addEventListener('click', () => {
            const show = pwd.type === 'password';
            pwd.type = show ? 'text' : 'password';
            eyeOn.classList.toggle('hidden', !show);
            eyeOff.classList.toggle('hidden', show);
        });
    </script>
</body>
</html>