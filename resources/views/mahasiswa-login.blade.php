<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa — SI HIMA Informatika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Caveat:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        script: ['Caveat', 'cursive'],
                    },
                    colors: {
                        maroon: { DEFAULT: '#6B1124', dark: '#4A0012', light: '#9B1C3A' },
                    },
                },
            },
        };
    </script>
    <style>
        .hero-bg {
            background:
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
<body class="font-sans min-h-screen page-bg md:flex md:items-center md:justify-center md:p-8">

    <div class="w-full md:max-w-5xl md:rounded-3xl md:overflow-hidden md:shadow-2xl md:shadow-maroon/20 md:flex bg-white">

        {{-- ============ PANEL KIRI / HEADER (mobile) ============ --}}
        <div class="hero-bg relative overflow-hidden text-white md:w-1/2 px-6 pt-10 pb-16 md:p-12 md:min-h-[640px] flex flex-col">

            {{-- dekorasi --}}
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/5"></div>
            <div class="absolute top-40 -right-10 w-40 h-40 rounded-full bg-white/5 hidden md:block"></div>
            <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-black/10"></div>

            {{-- logo + nama organisasi --}}
            <div class="relative flex items-center gap-3">
                <img src="{{ asset('images/logo-hima.png') }}" alt="Logo HIMA Informatika"
                     class="h-12 w-12 md:h-14 md:w-14 object-contain">
                <div class="leading-tight">
                    <p class="font-extrabold text-lg">HIMA<br>Informatika</p>
                    <p class="text-[11px] text-white/80 mt-1">Universitas La Tansa Mashiro</p>
                </div>
            </div>

            {{-- headline --}}
            <div class="relative mt-8 md:mt-16">
                <h2 class="font-extrabold leading-[1.05] text-4xl md:text-6xl">
                    Welcome<br class="hidden md:block"> Back!
                </h2>
                <div class="hidden md:block w-20 h-1.5 rounded-full bg-rose-500 mt-5"></div>
                <p class="mt-3 md:mt-5 text-sm md:text-lg text-white/90">
                    Satu Portal, Satu Keluarga Informatika.
                </p>
            </div>

            {{-- ilustrasi sederhana (desktop saja) --}}
            <div class="relative mt-auto hidden md:flex items-end justify-between pt-10">
                <div class="relative">
                    <div class="w-24 h-24 rounded-2xl bg-rose-500/80 rotate-6 flex items-center justify-center shadow-xl">
                        <span class="text-4xl font-bold">&lt;/&gt;</span>
                    </div>
                </div>
                <p class="font-script text-3xl -rotate-3 text-white/95">Innovate, Create, Impact!</p>
            </div>
        </div>

        {{-- ============ PANEL KANAN / FORM ============ --}}
        <div class="relative -mt-8 md:mt-0 rounded-t-[2rem] md:rounded-none bg-white md:w-1/2 px-6 pt-0 pb-8 md:p-12 flex flex-col justify-center">

            {{-- logo bulat/kotak --}}
            <div class="flex flex-col items-center text-center -mt-8 md:mt-0">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-rose-50 shadow-md md:shadow-none flex items-center justify-center">
                    <img src="{{ asset('images/logo-hima.png') }}" alt="Logo HIMA"
                         class="w-10 h-10 md:w-14 md:h-14 object-contain">
                </div>
                <h1 class="mt-3 text-xl md:text-3xl font-extrabold text-maroon">SI HIMA Informatika</h1>
                <p class="text-gray-500 text-sm">Portal Mahasiswa</p>
            </div>

            <div class="mt-6 md:mt-10">
                <h2 class="text-xl md:text-2xl font-extrabold text-maroon">Masuk ke Portal</h2>
                <p class="text-gray-500 text-sm mt-1">Silakan masuk menggunakan akun mahasiswa Anda.</p>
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

            <form method="POST" action="{{ route('mahasiswa.login.post') }}" class="mt-5">
                @csrf

                {{-- NIM --}}
                <div class="mb-4">
                    <label for="nim" class="block text-sm font-semibold text-gray-800 mb-1.5">NIM</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/>
                            </svg>
                        </span>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required autofocus
                               maxlength="10" inputmode="numeric" pattern="[0-9]*"
                               placeholder="Masukkan NIM"
                               class="w-full pl-12 pr-4 py-3 bg-gray-50 border rounded-xl text-sm font-mono tracking-wider
                                      focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent
                                      {{ $errors->has('nim') ? 'border-red-400' : 'border-gray-200' }}">
                    </div>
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
                                      focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent">
                        <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-maroon">
                            {{-- mata tertutup --}}
                            <svg id="eyeOff" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.22A10.48 10.48 0 001.93 12c1.29 4.1 5.11 7.05 9.57 7.05 1.6 0 3.12-.38 4.46-1.06M6.23 6.23A10.45 10.45 0 0112 4.95c4.46 0 8.28 2.95 9.57 7.05a10.5 10.5 0 01-4.29 5.48M6.23 6.23L3 3m3.23 3.23l3.65 3.65m7.89 7.89L21 21m-3.23-3.23l-3.65-3.65m0 0a3 3 0 10-4.24-4.24m4.24 4.24L9.88 9.88"/>
                            </svg>
                            {{-- mata terbuka --}}
                            <svg id="eyeOn" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 010-.64C3.42 7.51 7.36 4.5 12 4.5s8.58 3.01 9.96 7.18a1 1 0 010 .64C20.58 16.49 16.64 19.5 12 19.5s-8.58-3.01-9.96-7.18z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember + Lupa password --}}
                <div class="flex items-center justify-between mb-6">
                    <label for="remember" class="flex items-center text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-4 h-4 rounded border-gray-300 text-maroon focus:ring-maroon">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    {{-- Ganti href dengan route lupa password jika sudah ada --}}
                    <a href="#" class="text-sm text-maroon underline hover:text-maroon-dark">Lupa password?</a>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-maroon hover:bg-maroon-dark text-white font-bold text-sm
                               shadow-lg shadow-maroon/30 transition active:scale-[.98] flex items-center justify-center gap-2">
                    Masuk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </button>
            </form>

            {{-- Divider + link admin --}}
            <div class="flex items-center gap-3 mt-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <a href="{{ route('admin.login') }}" class="text-xs font-medium text-maroon hover:underline whitespace-nowrap">
                    Login sebagai admin →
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