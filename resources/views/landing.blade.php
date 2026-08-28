<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="Semarak HUT Republik Indonesia ke-80. Rayakan kemerdekaan dengan berbagai perlombaan dan kegiatan bersama warga.">

    <title>Semarak HUT RI 80 — Bumi Hijau Asri</title>

    <link rel="icon" type="image/png" href="{{ asset('img/1-removebg-preview.png') }}">

    {{-- Tailwind --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #fafafa;
        }

        /* =========================
           RUNNING TEXT
        ========================== */

        .marquee-wrapper {
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 22s linear infinite;
        }

        @keyframes marquee {

            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100%);
            }

        }

        /* =========================
           FLOATING INDONESIA
        ========================== */

        .floating {
            animation: floating 4s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

        }

        /* =========================
           HERO ORNAMENT
        ========================== */

        .hero-pattern {
            background-image:
                radial-gradient(circle at 20% 20%, rgba(220, 38, 38, .15) 0 2px, transparent 2px),
                radial-gradient(circle at 80% 80%, rgba(220, 38, 38, .1) 0 2px, transparent 2px);

            background-size: 40px 40px;
        }

        /* =========================
           GLASS
        ========================== */

        .glass {
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        /* =========================
           MODAL
        ========================== */

        .modal {
            opacity: 0;
            pointer-events: none;
            transition: .25s ease;
        }

        .modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            transform: translateY(20px) scale(.97);
            transition: .25s ease;
        }

        .modal.active .modal-content {
            transform: translateY(0) scale(1);
        }

        /* =========================
           Alert Success
        ========================== */

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }

        .animate-slide-out {
            animation: slideOut 0.5s ease-in forwards;
        }

        /* =========================
           Alert Error
        ========================== */

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }

        .animate-slide-out {
            animation: slideOut 0.5s ease-in forwards;
        }
    </style>

</head>


<body class="text-slate-800">


    {{-- =========================================================
     NAVBAR
========================================================= --}}

    <header id="navbar" class="fixed top-0 left-0 z-50 w-full transition-all duration-300">

        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div id="navbar-inner"
                class="mt-4 flex h-16 items-center justify-between rounded-2xl border border-white/20 bg-white/80 px-4 shadow-lg shadow-black/5 backdrop-blur-xl lg:px-6">

                {{-- LOGO --}}
                <a href="#home" class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl shadow-sm">

                        <div class="flex h-full w-full flex-col">

                            <div class="h-1/2 bg-red-600"></div>

                            <div class="h-1/2 bg-white"></div>

                        </div>

                    </div>

                    <div>

                        <h1 class="text-base font-extrabold tracking-tight text-slate-900">
                            SEMARAK
                        </h1>

                        <p class="text-[10px] font-medium uppercase tracking-[.18em] text-slate-500">
                            HUT RI 80
                        </p>

                    </div>

                </a>


                {{-- DESKTOP MENU --}}
                <div class="hidden items-center gap-8 md:flex">

                    <a href="#home" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Beranda
                    </a>

                    <a href="#lomba" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Perlombaan
                    </a>

                    <a href="#jadwal" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Jadwal
                    </a>

                    <a href="#galeri" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Galeri
                    </a>

                    <a href="#kontak" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Kontak
                    </a>

                    <a href="#status" class="text-sm font-semibold text-slate-700 transition hover:text-red-600">
                        Status
                    </a>

                </div>


                {{-- CTA --}}
                <div class="hidden md:block">

                    <a href="{{ route('pendaftaran') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:-translate-y-0.5 hover:bg-red-700">

                        Daftar Sekarang

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />

                        </svg>

                    </a>

                </div>


                {{-- MOBILE BUTTON --}}
                <button id="menu-toggle" class="rounded-xl p-2 text-slate-700 transition hover:bg-slate-100 md:hidden">

                    <svg id="menu-open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                    </svg>

                    <svg id="menu-close" class="hidden h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>


            {{-- MOBILE MENU --}}
            <div id="mobile-menu"
                class="mt-2 hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-xl md:hidden">

                <div class="space-y-1">

                    <a href="#home"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        Beranda
                    </a>

                    <a href="#lomba"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        Perlombaan
                    </a>

                    <a href="#jadwal"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        Jadwal
                    </a>

                    <a href="#galeri"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        Galeri
                    </a>

                    <a href="#kontak"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        Kontak
                    </a>

                    <a href="#status"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-red-50 hover:text-red-600">
                        status
                    </a>

                    <a href="{{ route('pendaftaran') }}"
                        class="mt-3 block rounded-xl bg-red-600 px-4 py-3 text-center text-sm font-bold text-white">
                        Daftar Sekarang
                    </a>

                </div>

            </div>

        </nav>

    </header>



    {{-- =========================================================
     HERO
========================================================= --}}

    <section id="home" class="hero-pattern relative overflow-hidden pt-36 pb-20 sm:pt-44 lg:pb-28">

        {{-- Decorative red circle --}}
        <div class="absolute -right-32 top-24 h-96 w-96 rounded-full bg-red-100 blur-3xl">
        </div>

        <div class="absolute -left-32 bottom-0 h-96 w-96 rounded-full bg-red-50 blur-3xl">
        </div>


        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid items-center gap-14 lg:grid-cols-2">

                @if (isset($success))
                    <div id="successAlert"
                        class="fixed top-6 right-6 z-50 w-[350px] bg-white border border-green-200 rounded-2xl shadow-xl p-4 flex items-start gap-3 animate-slide-in">
                        {{-- icon --}}
                        <div
                            class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                            ✓</div>
                        {{-- text --}}
                        <div class="flex-1">
                            <h class="font-semibold text-gray-900">Berhasil!</h>
                            <p class="text-sm text-gray-600 mt-1"> {{ $success }}</p>
                        </div>
                        {{-- close --}}
                        <button onclick="closeAlert()" class="text-gray-400 hover:text-gray-700 text-xl">×</button>
                    </div>
                @endif

                @if (isset($error))
                    <div id="errorAlert"
                        class="fixed top-6 right-6 z-50 w-[350px] bg-white border border-red-200 rounded-2xl shadow-xl p-4 flex items-start gap-3 animate-slide-in">
                        {{-- icon --}}
                        <div
                            class="flex-shrink-0 w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        {{-- text --}}
                        <div class="flex-1">
                            <h class="font-semibold text-gray-900">Gagal!</h>
                            <p class="text-sm text-gray-600 mt-1"> {{ $error }}</p>
                        </div>
                        {{-- close --}}
                        <button onclick="closeAlert()" class="text-gray-400 hover:text-gray-700 text-xl">×</button>
                    </div>
                @endif

                {{-- LEFT --}}
                <div>

                    @if (session('success'))
                        <div id="successAlert"
                            class="fixed top-6 right-6 z-50 w-[350px] bg-white border border-green-200 rounded-2xl shadow-xl p-4 flex items-start gap-3 animate-slide-in">
                            {{-- icon --}}
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                ✓</div>
                            {{-- text --}}
                            <div class="flex-1">
                                <h class="font-semibold text-gray-900">Berhasil!</h>
                                <p class="text-sm text-gray-600 mt-1"> {{ session('success') }}</p>
                            </div>
                            {{-- close --}}
                            <button onclick="closeAlert()"
                                class="text-gray-400 hover:text-gray-700 text-xl">×</button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <br><br>

                    {{-- Badge --}}
                    <div
                        class="mb-6 inline-flex items-center gap-2 rounded-full border border-red-100 bg-red-50 px-4 py-2">

                        <span class="flex h-2 w-2 rounded-full bg-red-600"></span>

                        <span class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Dirgahayu Republik Indonesia
                        </span>

                    </div>


                    <h1
                        class="max-w-3xl text-4xl font-extrabold leading-tight tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">

                        Rayakan
                        <span class="text-red-600">
                            Kemerdekaan
                        </span>

                        <br>

                        dengan Semangat Kebersamaan.

                    </h1>


                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">

                        Mari semarakkan HUT Republik Indonesia ke-80 melalui
                        berbagai perlombaan seru, penuh kebersamaan, sportivitas,
                        dan semangat gotong royong.

                    </p>


                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                        <a href="{{ route('pendaftaran') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3.5 text-sm font-bold text-white shadow-xl shadow-red-600/20 transition hover:-translate-y-1 hover:bg-red-700">

                            Ikuti Perlombaan

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />

                            </svg>

                        </a>


                        <a href="#lomba"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                            Lihat Perlombaan

                        </a>

                    </div>


                    {{-- MINI STATS --}}
                    <div class="mt-12 grid max-w-lg grid-cols-3 gap-6 border-t border-slate-200 pt-7">

                        <div>

                            <p class="text-2xl font-extrabold text-slate-900">
                                6+
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Jenis Lomba
                            </p>

                        </div>


                        <div>

                            <p class="text-2xl font-extrabold text-slate-900">
                                80
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                HUT RI
                            </p>

                        </div>


                        <div>

                            <p class="text-2xl font-extrabold text-slate-900">
                                2025
                            </p>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Tahun
                            </p>

                        </div>

                    </div>

                </div>


                {{-- RIGHT VISUAL --}}
                <div class="relative">

                    <div class="relative mx-auto max-w-md">


                        {{-- Main card --}}
                        <div
                            class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-3 shadow-2xl shadow-red-900/10">

                            <div
                                class="relative flex min-h-[420px] flex-col justify-between overflow-hidden rounded-[1.5rem] bg-slate-950 p-7">

                                {{-- red background --}}
                                <div
                                    class="absolute right-[-80px] top-[-80px] h-72 w-72 rounded-full bg-red-600/30 blur-2xl">
                                </div>

                                <div
                                    class="absolute bottom-[-100px] left-[-80px] h-72 w-72 rounded-full bg-red-600/20 blur-2xl">
                                </div>


                                {{-- Top --}}
                                <div class="relative">

                                    <div class="flex items-center justify-between">

                                        <span
                                            class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-white backdrop-blur">
                                            17 AGUSTUS
                                        </span>

                                        <span class="text-2xl">
                                            🇮🇩
                                        </span>

                                    </div>

                                </div>


                                {{-- Center --}}
                                <div class="relative text-center">

                                    <p class="text-sm font-semibold uppercase tracking-[.3em] text-red-400">
                                        Dirgahayu
                                    </p>

                                    <h2 class="mt-3 text-7xl font-black tracking-tight text-white">
                                        80
                                    </h2>

                                    <p class="mt-2 text-lg font-bold text-white">
                                        INDONESIA
                                    </p>

                                    <p class="mt-3 text-sm text-slate-400">
                                        Merdeka • Bersatu • Berkarya
                                    </p>

                                </div>


                                {{-- Bottom --}}
                                <div class="relative">

                                    <div class="h-px bg-white/10"></div>

                                    <div class="mt-5 flex items-center justify-between">

                                        <div>

                                            <p class="text-xs text-slate-500">
                                                Lokasi
                                            </p>

                                            <p class="mt-1 text-sm font-semibold text-white">
                                                Bumi Hijau Asri
                                            </p>

                                        </div>


                                        <div class="text-right">

                                            <p class="text-xs text-slate-500">
                                                Semarak
                                            </p>

                                            <p class="mt-1 text-sm font-semibold text-red-400">
                                                HUT RI 80
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Floating card --}}
                        <div
                            class="floating absolute -bottom-7 -left-5 rounded-2xl border border-white bg-white p-4 shadow-xl sm:-left-10">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl">
                                    🏆
                                </div>

                                <div>

                                    <p class="text-xs text-slate-500">
                                        Total Perlombaan
                                    </p>

                                    <p class="font-extrabold text-slate-900">
                                        6 Cabang Lomba
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- Floating flag --}}
                        <div
                            class="floating absolute -right-4 top-10 hidden rounded-2xl border border-white bg-white p-4 shadow-xl sm:block">

                            <span class="text-3xl">
                                🇮🇩
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
     RUNNING TEXT
========================================================= --}}

    <div class="border-y border-red-700 bg-red-600 py-3 text-white">

        <div class="marquee-wrapper">

            <div class="marquee text-sm font-bold">

                🇮🇩 DIRGAHAYU REPUBLIK INDONESIA KE-80
                &nbsp;&nbsp;&nbsp; • &nbsp;&nbsp;&nbsp;
                SEMARAK HUT RI
                &nbsp;&nbsp;&nbsp; • &nbsp;&nbsp;&nbsp;
                MERDEKA!
                &nbsp;&nbsp;&nbsp; • &nbsp;&nbsp;&nbsp;
                RAYAKAN KEMERDEKAAN DENGAN SEMANGAT KEBERSAMAAN
                &nbsp;&nbsp;&nbsp; • &nbsp;&nbsp;&nbsp;
                🇮🇩

            </div>

        </div>

    </div>



    {{-- =========================================================
     LOMBA
========================================================= --}}

    <section id="lomba" class="scroll-mt-24 bg-white py-24">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            {{-- HEADER --}}
            <div class="mx-auto max-w-2xl text-center">

                <span
                    class="inline-flex rounded-full bg-red-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-red-600">

                    Kompetisi

                </span>

                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">

                    Pilih Perlombaanmu

                </h2>

                <p class="mt-4 leading-7 text-slate-500">

                    Ikuti berbagai perlombaan menarik dan jadilah bagian
                    dari kemeriahan HUT Republik Indonesia ke-80.

                </p>

            </div>


            {{-- CARDS --}}
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">


                {{-- CARD 1 --}}
                <button onclick="openModal('modalLomba1')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl transition group-hover:bg-red-600 group-hover:grayscale">

                            ⚽

                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            Lomba Futsal
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Kompetisi futsal penuh semangat dan sportivitas.
                        </p>

                        <div class="mt-6 flex items-center gap-2 text-sm font-bold text-red-600">

                            Lihat detail

                            <span class="transition group-hover:translate-x-1">
                                →
                            </span>

                        </div>

                    </div>

                </button>


                {{-- CARD 2 --}}
                <button onclick="openModal('modalLomba2')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl">
                            🏐
                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            Lomba Voli
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Adu kekompakan dan strategi bersama tim.
                        </p>

                        <div class="mt-6 text-sm font-bold text-red-600">
                            Lihat detail →
                        </div>

                    </div>

                </button>


                {{-- CARD 3 --}}
                <button onclick="openModal('modalLomba3')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl">
                            🏸
                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            Badminton
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Pertandingan seru untuk menguji kemampuan dan ketangkasan.
                        </p>

                        <div class="mt-6 text-sm font-bold text-red-600">
                            Lihat detail →
                        </div>

                    </div>

                </button>


                {{-- CARD 4 --}}
                <button onclick="openModal('modalLomba4')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl">
                            🎮
                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            E-Sport
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Kompetisi gaming untuk para generasi digital.
                        </p>

                        <div class="mt-6 text-sm font-bold text-red-600">
                            Lihat detail →
                        </div>

                    </div>

                </button>


                {{-- CARD 5 --}}
                <button onclick="openModal('modalLomba5')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl">
                            🍘
                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            Lomba Kerupuk
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Permainan klasik yang selalu menghadirkan tawa.
                        </p>

                        <div class="mt-6 text-sm font-bold text-red-600">
                            Lihat detail →
                        </div>

                    </div>

                </button>


                {{-- CARD 6 --}}
                <button onclick="openModal('modalLomba6')" class="group text-left">

                    <div
                        class="h-full rounded-3xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-2 hover:border-red-100 hover:shadow-2xl hover:shadow-red-900/10">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-2xl">
                            💧
                        </div>

                        <h3 class="mt-6 text-xl font-extrabold text-slate-900">
                            Estafet Air
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Tantangan kekompakan dan kecepatan antar anggota tim.
                        </p>

                        <div class="mt-6 text-sm font-bold text-red-600">
                            Lihat detail →
                        </div>

                    </div>

                </button>

            </div>

        </div>

    </section>



    {{-- =========================
    CEK STATUS PENDAFTARAN
========================= --}}
    <section id="status" class="relative py-20 overflow-hidden bg-white">



        {{-- Decorative background --}}
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-red-100 rounded-full blur-3xl opacity-60"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-red-50 rounded-full blur-3xl opacity-70"></div>

        <div class="relative max-w-6xl mx-auto px-6">

            {{-- Heading --}}
            <div class="text-center max-w-2xl mx-auto mb-10">

                <span
                    class="inline-flex items-center gap-2 px-4 py-2
                         bg-red-50 text-red-700 rounded-full
                         text-sm font-semibold mb-4">

                    🇮🇩 Pendaftaran Peserta
                </span>

                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                    Cek Status Pendaftaran
                </h2>

                <p class="mt-4 text-gray-600 leading-relaxed">
                    Sudah mendaftar lomba? Cek status pendaftaran kamu
                    dengan memasukkan email atau nomor HP yang digunakan
                    saat melakukan pendaftaran.
                </p>

            </div>


            {{-- Card --}}
            <div class="max-w-2xl mx-auto">

                <div
                    class="bg-white border border-gray-100
                        rounded-3xl shadow-xl
                        p-6 sm:p-8">

                    {{-- Icon --}}
                    <div class="flex justify-center mb-6">

                        <div
                            class="w-16 h-16 rounded-2xl
                                bg-red-50 text-red-600
                                flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">

                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />

                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9
                                   4.03-9 9-9 9 4.03 9 9Z" />

                            </svg>

                        </div>

                    </div>


                    {{-- Form --}}
                    <form action="{{ route('cek_status') }}" method="GET">

                        <div class="mb-5">

                            <label for="status_identifier" class="block text-sm font-semibold text-gray-800 mb-2">

                                Email atau Nomor HP

                            </label>

                            <div class="relative">

                                <div
                                    class="absolute inset-y-0 left-0
                                        flex items-center pl-4
                                        pointer-events-none">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 1 1-8 0
                                           4 4 0 0 1 8 0Z" />

                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c4.418 0 8 1.79 8 4
                                           v1H4v-1c0-2.21 3.582-4 8-4Z" />

                                    </svg>

                                </div>

                                <input type="text" name="identifier" id="status_identifier"
                                    placeholder="Masukkan email atau nomor HP"
                                    class="w-full pl-12 pr-4 py-3.5
                                       rounded-xl
                                       border border-gray-200
                                       bg-gray-50
                                       text-gray-900
                                       placeholder-gray-400
                                       outline-none
                                       transition
                                       focus:bg-white
                                       focus:border-red-500
                                       focus:ring-4
                                       focus:ring-red-100">

                            </div>

                            <p class="mt-2 text-xs text-gray-500">
                                Gunakan data yang sama dengan saat kamu mendaftar.
                            </p>

                        </div>


                        {{-- Button --}}
                        <button type="submit"
                            class="w-full inline-flex items-center
                               justify-center gap-2
                               px-5 py-3.5
                               rounded-xl
                               bg-red-600
                               hover:bg-red-700
                               active:bg-red-800
                               text-white
                               font-semibold
                               shadow-lg shadow-red-200
                               transition-all duration-200
                               hover:-translate-y-0.5">

                            <span>Cek Status Pendaftaran</span>

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0-5 5m5-5H6" />

                            </svg>

                        </button>

                    </form>


                    @if (isset($pendaftaran))
                        <div class="mb-8 bg-white border border-gray-100 rounded-3xl shadow-xl overflow-hidden">

                            {{-- Header --}}
                            <div
                                class="bg-gradient-to-r from-green-50 to-white px-6 sm:px-8 py-6 border-b border-gray-100">

                                <div class="flex items-center gap-4">

                                    <div
                                        class="w-12 h-12 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />

                                        </svg>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900">
                                            Pendaftaran Ditemukan
                                        </h3>

                                        <p class="text-sm text-gray-500">
                                            Data pendaftaran berhasil ditemukan.
                                        </p>
                                    </div>

                                </div>

                            </div>


                            {{-- Detail Peserta --}}
                            <div class="p-6 sm:p-8">

                                <div class="grid sm:grid-cols-2 gap-6">

                                    {{-- Nama --}}
                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                            Nama Lengkap
                                        </p>

                                        <p class="mt-1 text-gray-900 font-semibold">
                                            {{ $pendaftaran->nama }}
                                        </p>
                                    </div>


                                    {{-- Email --}}
                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                            Email
                                        </p>

                                        <p class="mt-1 text-gray-900 font-semibold">
                                            {{ $pendaftaran->email }}
                                        </p>
                                    </div>


                                    {{-- Telepon --}}
                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                            Nomor HP
                                        </p>

                                        <p class="mt-1 text-gray-900 font-semibold">
                                            {{ $pendaftaran->telepon }}
                                        </p>
                                    </div>


                                    {{-- Lomba --}}
                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                            Jenis Lomba
                                        </p>

                                        <p class="mt-1 text-gray-900 font-semibold">
                                            {{ $pendaftaran->lomba }}
                                        </p>
                                    </div>

                                </div>


                                {{-- Divider --}}
                                <div class="my-7 border-t border-gray-100"></div>


                                {{-- Status --}}
                                <div>

                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                                        Status Pendaftaran
                                    </p>

                                    <div class="flex items-center gap-3">

                                        <span
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full  text-yellow-700 text-sm font-semibold">

                                            {{-- <span class="w-2 h-2 rounded-full bg-yellow-500"></span> --}}

                                            @if (isset($pendaftaran))
                                                @if ($pendaftaran->status == 'menunggu')
                                                    <span
                                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-yellow-50 text-yellow-700 text-sm font-semibold">
                                                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                                        Menunggu
                                                    </span>
                                                @elseif ($pendaftaran->status == 'diverifikasi')
                                                    <span
                                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-50 text-green-700 text-sm font-semibold">
                                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                        Diverifikasi
                                                    </span>
                                                @elseif ($pendaftaran->status == 'ditolak')
                                                    <span
                                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 text-red-700 text-sm font-semibold">
                                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                        Ditolak
                                                    </span>
                                                @endif

                                            @endif

                                        </span>

                                    </div>

                                    @if (isset($pendaftaran))
                                        @if (isset($pendaftaran) && $pendaftaran->pesan_admin)
                                            <p class="mt-3 text-sm text-gray-500">
                                                {{ $pendaftaran->pesan_admin ?? 'BELUM ADA PESAN' }}
                                            </p>
                                        @endif
                                        <br>
                                        <p class="text-sm text-gray-500">
                                            Diperbarui
                                            {{ $pendaftaran->updated_at->translatedFormat('d F Y, H:i') }}
                                        </p>
                                    @else
                                        <p class="text-red-600">DATA PENDAFTARAN TIDAK ADA</p>
                                    @endif
                                </div>

                            </div>

                        </div>
                    @endif


                    {{-- Info --}}
                    <div
                        class="mt-6 flex items-start gap-3
                            bg-gray-50 border border-gray-100
                            rounded-xl p-4">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 flex-shrink-0 mt-0.5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 21
                               a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />

                        </svg>

                        <p class="text-sm text-gray-600 leading-relaxed">
                            Data pendaftaran digunakan hanya untuk keperluan
                            verifikasi peserta perlombaan.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
     JADWAL
========================================================= --}}

    <section id="jadwal" class="scroll-mt-24 bg-slate-50 py-24">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">


            <div class="mx-auto max-w-2xl text-center">

                <span
                    class="inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-red-600 shadow-sm">

                    Agenda

                </span>

                <h2 class="mt-5 text-3xl font-extrabold text-slate-950 sm:text-4xl">
                    Jadwal Perlombaan
                </h2>

                <p class="mt-4 text-slate-500">
                    Catat tanggalnya dan jangan sampai ketinggalan keseruannya.
                </p>

            </div>


            <div class="mt-14 space-y-5">


                {{-- JADWAL --}}
                <div
                    class="group flex flex-col gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-red-100 hover:shadow-xl sm:flex-row sm:items-center">

                    <div
                        class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-red-50 text-red-600">

                        <span class="text-xs font-bold uppercase">
                            Agustus
                        </span>

                        <span class="text-2xl font-black">
                            17
                        </span>

                    </div>


                    <div class="flex-1">

                        <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                            10:00 — 12:00 WIB
                        </p>

                        <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                            Lomba Futsal
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Lapangan Bumi Hijau Asri
                        </p>

                    </div>


                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                        Terjadwal
                    </span>

                </div>


                <div
                    class="group flex flex-col gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-red-100 hover:shadow-xl sm:flex-row sm:items-center">

                    <div
                        class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-red-50 text-red-600">

                        <span class="text-xs font-bold uppercase">
                            Agustus
                        </span>

                        <span class="text-2xl font-black">
                            18
                        </span>

                    </div>


                    <div class="flex-1">

                        <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                            14:00 — 16:00 WIB
                        </p>

                        <h3 class="mt-1 text-lg font-extrabold text-slate-900">
                            Lomba Voli
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Lapangan Bumi Hijau Asri
                        </p>

                    </div>


                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                        Terjadwal
                    </span>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
     GALERI
========================================================= --}}

    <section id="galeri" class="scroll-mt-24 bg-white py-24">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>

                    <span class="text-sm font-bold uppercase tracking-widest text-red-600">
                        Dokumentasi
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold text-slate-950 sm:text-4xl">
                        Momen Kebersamaan
                    </h2>

                </div>

                <p class="max-w-md text-sm leading-6 text-slate-500">
                    Kumpulan momen keseruan warga dalam memeriahkan
                    perayaan kemerdekaan Indonesia.
                </p>

            </div>


            <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-4">


                <div class="group overflow-hidden rounded-3xl">

                    <img src="{{ asset('img/IMG_9299.JPG') }}" alt="Galeri perlombaan"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105">

                </div>


                <div class="group overflow-hidden rounded-3xl">

                    <img src="{{ asset('img/IMG_9312.JPG') }}" alt="Galeri perlombaan"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105">

                </div>


                <div class="group overflow-hidden rounded-3xl">

                    <img src="{{ asset('img/IMG_9320.JPG') }}" alt="Galeri perlombaan"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105">

                </div>


                <div class="group overflow-hidden rounded-3xl">

                    <img src="{{ asset('img/IMG_9316.JPG') }}" alt="Galeri perlombaan"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105">

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
     CTA
========================================================= --}}

    <section class="relative overflow-hidden bg-slate-950 py-24">

        <div class="absolute right-0 top-0 h-96 w-96 rounded-full bg-red-600/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">

            <span class="text-5xl">
                🇮🇩
            </span>

            <h2 class="mt-6 text-3xl font-extrabold text-white sm:text-4xl">
                Siap ikut memeriahkan?
            </h2>

            <p class="mx-auto mt-4 max-w-xl leading-7 text-slate-400">
                Jangan hanya menjadi penonton. Ayo ikut berpartisipasi,
                bersenang-senang, dan mempererat kebersamaan antarwarga.
            </p>

            <a href="{{ route('pendaftaran') }}"
                class="mt-8 inline-flex items-center gap-2 rounded-xl bg-red-600 px-7 py-4 text-sm font-bold text-white shadow-xl shadow-red-600/20 transition hover:-translate-y-1 hover:bg-red-700">

                Daftar Sekarang

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />

                </svg>

            </a>

        </div>

    </section>



    {{-- =========================================================
     KONTAK
========================================================= --}}

    <section id="kontak" class="scroll-mt-24 bg-slate-50 py-24">

        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <div class="grid gap-10 lg:grid-cols-2">


                <div>

                    <span class="text-sm font-bold uppercase tracking-widest text-red-600">
                        Hubungi Panitia
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold text-slate-950 sm:text-4xl">
                        Ada pertanyaan?
                    </h2>

                    <p class="mt-5 max-w-md leading-7 text-slate-500">
                        Jangan ragu untuk menghubungi panitia apabila
                        membutuhkan informasi mengenai perlombaan,
                        jadwal, atau pendaftaran.
                    </p>


                    <div class="mt-8 space-y-4">

                        <div class="flex items-center gap-4">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50">
                                📍
                            </div>

                            <div>

                                <p class="text-xs font-semibold text-slate-400">
                                    Lokasi
                                </p>

                                <p class="font-bold text-slate-800">
                                    Perumahan Bumi Hijau Asri
                                </p>

                            </div>

                        </div>


                        <div class="flex items-center gap-4">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50">
                                📱
                            </div>

                            <div>

                                <p class="text-xs font-semibold text-slate-400">
                                    Panitia
                                </p>

                                <p class="font-bold text-slate-800">
                                    Informasi & Pendaftaran
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">

                    <form>

                        <div class="grid gap-5 sm:grid-cols-2">

                            <div class="sm:col-span-2">

                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Nama
                                </label>

                                <input type="text" placeholder="Nama lengkap"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10">

                            </div>


                            <div class="sm:col-span-2">

                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Email
                                </label>

                                <input type="email" placeholder="nama@email.com"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10">

                            </div>


                            <div class="sm:col-span-2">

                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Pesan
                                </label>

                                <textarea rows="5" placeholder="Tulis pesan kamu..."
                                    class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10"></textarea>

                            </div>

                        </div>


                        <button type="submit"
                            class="mt-5 w-full rounded-xl bg-red-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-red-700">

                            Kirim Pesan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
     FOOTER
========================================================= --}}

    <footer class="bg-slate-950 text-white">

        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">

            <div class="grid gap-10 md:grid-cols-3">


                <div>

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 flex-col overflow-hidden rounded-lg">

                            <div class="h-1/2 bg-red-600"></div>

                            <div class="h-1/2 bg-white"></div>

                        </div>

                        <div>

                            <p class="font-extrabold">
                                SEMARAK
                            </p>

                            <p class="text-xs text-slate-500">
                                HUT RI 80
                            </p>

                        </div>

                    </div>


                    <p class="mt-5 max-w-sm text-sm leading-7 text-slate-400">

                        Merayakan kemerdekaan dengan semangat kebersamaan,
                        sportivitas, dan gotong royong.

                    </p>

                </div>


                <div>

                    <h3 class="font-bold">
                        Navigasi
                    </h3>

                    <div class="mt-4 space-y-2 text-sm text-slate-400">

                        <a href="#home" class="block hover:text-white">
                            Beranda
                        </a>

                        <a href="#lomba" class="block hover:text-white">
                            Perlombaan
                        </a>

                        <a href="#jadwal" class="block hover:text-white">
                            Jadwal
                        </a>

                        <a href="#galeri" class="block hover:text-white">
                            Galeri
                        </a>

                    </div>

                </div>


                <div>

                    <h3 class="font-bold">
                        Identitas
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-400">

                        🇮🇩 Republik Indonesia

                        <br>

                        HUT Kemerdekaan ke-80

                        <br>

                        Perumahan Bumi Hijau Asri

                    </p>

                </div>

            </div>


            <div class="mt-12 border-t border-white/10 pt-6 text-center text-xs text-slate-500">

                © 2025 Semarak HUT RI 80.
                Dibuat dengan semangat kemerdekaan 🇮🇩

            </div>

        </div>

    </footer>



    {{-- =========================================================
     MODALS
========================================================= --}}

    <div id="modalLomba1"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div
            class="modal-content max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">

            <div class="flex items-start justify-between">

                <div>

                    <span class="text-4xl">⚽</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        Lomba Futsal
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba1')"
                    class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-800">

                    ✕

                </button>

            </div>


            <div class="mt-6 space-y-4 text-sm leading-7 text-slate-600">

                <p>
                    Lomba futsal merupakan ajang kompetisi olahraga
                    untuk mempererat kebersamaan dan menjunjung tinggi
                    sportivitas.
                </p>

                <div class="rounded-2xl bg-red-50 p-5">

                    <p class="font-bold text-red-700">
                        Peraturan Umum
                    </p>

                    <ul class="mt-3 list-disc space-y-1 pl-5 text-red-800">

                        <li>5 pemain inti dan maksimal 3 cadangan.</li>

                        <li>Pertandingan 2 × 15 menit.</li>

                        <li>Peserta wajib hadir 30 menit sebelumnya.</li>

                        <li>Keputusan wasit bersifat mutlak.</li>

                    </ul>

                </div>

            </div>


            <a href="{{ route('pendaftaran') }}"
                class="mt-7 block rounded-xl bg-red-600 px-5 py-3.5 text-center text-sm font-bold text-white hover:bg-red-700">

                Daftar Perlombaan

            </a>

        </div>

    </div>



    <div id="modalLomba2"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-8">

            <div class="flex justify-between">

                <div>

                    <span class="text-4xl">🏐</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        Lomba Voli
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba2')" class="text-xl text-slate-400">
                    ✕
                </button>

            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Kompetisi bola voli untuk menguji kekompakan,
                strategi, dan semangat sportivitas antar peserta.
            </p>

            <a href="{{ route('pendaftaran') }}"
                class="mt-7 block rounded-xl bg-red-600 px-5 py-3 text-center text-sm font-bold text-white">
                Daftar Perlombaan
            </a>

        </div>

    </div>



    <div id="modalLomba3"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-8">

            <div class="flex justify-between">

                <div>

                    <span class="text-4xl">🏸</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        Badminton
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba3')" class="text-xl text-slate-400">
                    ✕
                </button>

            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Pertandingan badminton yang mengutamakan
                kemampuan, ketangkasan, dan sportivitas.
            </p>

        </div>

    </div>



    <div id="modalLomba4"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-8">

            <div class="flex justify-between">

                <div>

                    <span class="text-4xl">🎮</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        E-Sport
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba4')" class="text-xl text-slate-400">
                    ✕
                </button>

            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Kompetisi e-sport bagi para peserta yang ingin
                menunjukkan kemampuan bermain secara kompetitif.
            </p>

        </div>

    </div>



    <div id="modalLomba5"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-8">

            <div class="flex justify-between">

                <div>

                    <span class="text-4xl">🍘</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        Lomba Kerupuk
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba5')" class="text-xl text-slate-400">
                    ✕
                </button>

            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Permainan khas perayaan kemerdekaan yang
                menghadirkan keseruan dan tawa bersama.
            </p>

        </div>

    </div>



    <div id="modalLomba6"
        class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">

        <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-8">

            <div class="flex justify-between">

                <div>

                    <span class="text-4xl">💧</span>

                    <h2 class="mt-4 text-2xl font-extrabold">
                        Estafet Air
                    </h2>

                </div>

                <button onclick="closeModal('modalLomba6')" class="text-xl text-slate-400">
                    ✕
                </button>

            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Tantangan kelompok yang menguji kekompakan,
                kecepatan, dan koordinasi setiap peserta.
            </p>

        </div>

    </div>



    {{-- =========================================================
     JAVASCRIPT
========================================================= --}}

    <script>
        /* =========================
                                                                                           MOBILE MENU
                                                                                        ========================== */

        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        const menuOpen = document.getElementById('menu-open');
        const menuClose = document.getElementById('menu-close');

        menuToggle.addEventListener('click', () => {

            mobileMenu.classList.toggle('hidden');

            menuOpen.classList.toggle('hidden');
            menuClose.classList.toggle('hidden');

        });


        /* Close mobile menu */

        document.querySelectorAll('#mobile-menu a').forEach(link => {

            link.addEventListener('click', () => {

                mobileMenu.classList.add('hidden');

                menuOpen.classList.remove('hidden');
                menuClose.classList.add('hidden');

            });

        });


        /* =========================
           NAVBAR SCROLL
        ========================== */

        const navbarInner = document.getElementById('navbar-inner');

        window.addEventListener('scroll', () => {

            if (window.scrollY > 30) {

                navbarInner.classList.add(
                    'bg-white',
                    'shadow-xl'
                );

            } else {

                navbarInner.classList.remove(
                    'bg-white',
                    'shadow-xl'
                );

            }

        });


        /* =========================
           MODAL
        ========================== */

        function openModal(id) {

            const modal = document.getElementById(id);

            modal.classList.add('active');

            document.body.classList.add('overflow-hidden');

        }


        function closeModal(id) {

            const modal = document.getElementById(id);

            modal.classList.remove('active');

            document.body.classList.remove('overflow-hidden');

        }


        /* Close when click background */

        document.querySelectorAll('.modal').forEach(modal => {

            modal.addEventListener('click', function(e) {

                if (e.target === modal) {

                    modal.classList.remove('active');

                    document.body.classList.remove('overflow-hidden');

                }

            });

        });


        /* Close ESC */

        document.addEventListener('keydown', function(e) {

            if (e.key === 'Escape') {

                document.querySelectorAll('.modal.active').forEach(modal => {

                    modal.classList.remove('active');

                });

                document.body.classList.remove('overflow-hidden');

            }

        });


        // Close Alert Success

        setTimeout(() => {
            closeAlert();
        }, 4000);

        function closeAlert() {
            const alert = document.getElementById('successAlert');

            if (alert) {
                alert.classList.remove('animate-slide-in');
                alert.classList.add('animate-slide-out');

                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
        };


        //close Alert Error

        setTimeout(() => {
            closeAlert();
        }, 4000);

        function closeAlert() {
            const alert = document.getElementById('errorAlert');

            if (alert) {
                alert.classList.remove('animate-slide-in');
                alert.classList.add('animate-slide-out');

                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
        };
    </script>


</body>

</html>
