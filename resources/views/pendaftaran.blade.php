<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" sizes="256x256"
        href="{{ asset('img/1-removebg-preview.png') }}">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Pendaftaran Lomba | Semarak HUT RI</title>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(220, 38, 38, 0.08), transparent 30%),
                radial-gradient(circle at bottom right, rgba(220, 38, 38, 0.06), transparent 30%),
                #f8fafc;
        }

        .indonesia-pattern {
            background-image:
                linear-gradient(135deg, rgba(255,255,255,.08) 25%, transparent 25%),
                linear-gradient(225deg, rgba(255,255,255,.08) 25%, transparent 25%);
            background-size: 32px 32px;
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <header class="relative overflow-hidden bg-gradient-to-br from-red-700 via-red-600 to-red-800">

        <div class="absolute inset-0 indonesia-pattern opacity-30"></div>

        {{-- Ornamen --}}
        <div class="absolute -top-20 -right-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-red-400/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 py-5 sm:px-6">

            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <a href="{{ route('landing') }}"
                    class="group flex items-center gap-3 text-white">

                    <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-white shadow-lg">
                        <img src="{{ asset('img/2-removebg-preview.png') }}"
                            class="h-9 w-9 object-contain"
                            alt="Logo Semarak">
                    </div>

                    <div>
                        <p class="text-lg font-extrabold tracking-tight">
                            Semarak
                        </p>

                        <p class="text-xs font-medium text-red-100">
                            HUT Kemerdekaan RI
                        </p>
                    </div>

                </a>

                {{-- Back --}}
                <a href="{{ route('landing') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-white/20
                           bg-white/10 px-4 py-2.5 text-sm font-semibold text-white
                           backdrop-blur transition hover:bg-white hover:text-red-700">

                    <svg class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>

                    Kembali
                </a>

            </div>

        </div>

        {{-- Header title --}}
        <div class="relative mx-auto max-w-6xl px-5 pb-14 pt-8 sm:px-6">

            <div class="max-w-3xl">

                <div class="mb-4 inline-flex items-center gap-2 rounded-full
                            border border-white/20 bg-white/10 px-4 py-2
                            text-sm font-medium text-white backdrop-blur">

                    <span class="h-2 w-2 rounded-full bg-white"></span>

                    Pendaftaran Peserta
                </div>

                <h1 class="text-3xl font-black tracking-tight text-white sm:text-5xl">
                    Mari Meriahkan
                    <span class="text-red-100">
                        HUT Kemerdekaan RI
                    </span>
                </h1>

                <p class="mt-4 max-w-2xl text-sm leading-7 text-red-50 sm:text-base">
                    Daftarkan diri kamu dan ikut berpartisipasi dalam berbagai
                    perlombaan seru bersama warga Perumahan Bumi Hijau Asri.
                </p>

            </div>

        </div>

    </header>


    {{-- ========================================================= --}}
    {{-- MAIN --}}
    {{-- ========================================================= --}}

    <main class="mx-auto max-w-6xl px-5 py-10 sm:px-6 lg:py-14">

        {{-- SUCCESS --}}
        @if (session('success'))

            <div id="successAlert"
                class="mb-8 flex items-start gap-4 rounded-2xl border border-green-200
                       bg-green-50 p-5 text-green-800 shadow-sm">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100">

                    <svg class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7" />

                    </svg>

                </div>

                <div>
                    <p class="font-bold">
                        Pendaftaran berhasil!
                    </p>

                    <p class="mt-1 text-sm text-green-700">
                        {{ session('success') }}
                    </p>
                </div>

            </div>

            <script>
                setTimeout(() => {
                    const alert = document.getElementById('successAlert');

                    if (alert) {
                        alert.style.opacity = '0';

                        setTimeout(() => {
                            alert.remove();
                        }, 300);
                    }
                }, 4000);
            </script>

        @endif


        <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">


            {{-- ================================================= --}}
            {{-- LEFT INFORMATION --}}
            {{-- ================================================= --}}

            <aside class="space-y-5">

                {{-- Event card --}}
                <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">

                    <div class="bg-gradient-to-br from-red-600 to-red-700 p-6 text-white">

                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15">

                            <svg class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 3v18m9-9H3M5.5 5.5l13 13m0-13l-13 13" />

                            </svg>

                        </div>

                        <p class="text-sm font-semibold text-red-100">
                            SEMARAK KEMERDEKAAN
                        </p>

                        <h2 class="mt-2 text-2xl font-black">
                            HUT Republik Indonesia
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-red-100">
                            Bersama-sama merayakan semangat kemerdekaan
                            melalui olahraga, permainan dan kebersamaan.
                        </p>

                    </div>

                    <div class="space-y-4 p-6">

                        {{-- Location --}}
                        <div class="flex gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">

                                <svg class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17.657 16.657L13.414 21a2 2 0 01-2.828 0l-4.243-4.343a8 8 0 1111.314 0z" />

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                                </svg>

                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    Lokasi
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Perumahan Bumi Hijau Asri
                                </p>
                            </div>

                        </div>


                        {{-- Participants --}}
                        <div class="flex gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">

                                <svg class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m8-5a4 4 0 11-8 0 4 4 0 018 0z" />

                                </svg>

                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    Peserta
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Terbuka untuk warga
                                </p>
                            </div>

                        </div>


                        {{-- Spirit --}}
                        <div class="rounded-2xl bg-slate-50 p-4">

                            <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                                Semangat Kemerdekaan
                            </p>

                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                "Bersatu, bergembira, dan rayakan kemerdekaan
                                bersama!"
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Steps --}}
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

                    <h3 class="font-bold text-slate-900">
                        Cara Pendaftaran
                    </h3>

                    <div class="mt-5 space-y-5">

                        <div class="flex gap-4">

                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">
                                1
                            </div>

                            <div>
                                <p class="text-sm font-semibold">
                                    Isi data peserta
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Masukkan nama, email dan nomor HP dengan benar.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">
                                2
                            </div>

                            <div>
                                <p class="text-sm font-semibold">
                                    Pilih perlombaan
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Pilih lomba yang ingin kamu ikuti.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">
                                3
                            </div>

                            <div>
                                <p class="text-sm font-semibold">
                                    Kirim pendaftaran
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Periksa kembali data sebelum mengirim.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </aside>


            {{-- ================================================= --}}
            {{-- FORM --}}
            {{-- ================================================= --}}

            <section>

                <div class="rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">

                    {{-- Form header --}}
                    <div class="border-b border-slate-100 px-6 py-6 sm:px-8">

                        <p class="text-sm font-semibold text-red-600">
                            FORMULIR PESERTA
                        </p>

                        <h2 class="mt-1 text-2xl font-black text-slate-900">
                            Daftar Perlombaan
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Lengkapi data berikut untuk mengikuti perlombaan.
                            Pastikan informasi yang diberikan sudah benar.
                        </p>

                    </div>


                    {{-- Form --}}
                    <form action="{{ route('pendaftaran.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-7 p-6 sm:p-8">

                        @csrf


                        {{-- ======================================= --}}
                        {{-- DATA PESERTA --}}
                        {{-- ======================================= --}}

                        <div>

                            <div class="mb-5 flex items-center gap-3">

                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600">

                                    <svg class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />

                                    </svg>

                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-900">
                                        Data Peserta
                                    </h3>

                                    <p class="text-xs text-slate-500">
                                        Informasi pribadi peserta
                                    </p>
                                </div>

                            </div>


                            <div class="grid gap-5 sm:grid-cols-2">

                                {{-- Nama --}}
                                <div class="sm:col-span-2">

                                    <label for="nama"
                                        class="mb-2 block text-sm font-semibold text-slate-700">

                                        Nama Lengkap
                                        <span class="text-red-500">*</span>

                                    </label>

                                    <input type="text"
                                        name="nama"
                                        id="nama"
                                        value="{{ old('nama') }}"
                                        required
                                        placeholder="Contoh: Rahmat Saputra"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                                               px-4 py-3 text-sm text-slate-900 outline-none
                                               transition placeholder:text-slate-400
                                               focus:border-red-500 focus:bg-white
                                               focus:ring-4 focus:ring-red-500/10">

                                    @error('nama')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>


                                {{-- Email --}}
                                <div>

                                    <label for="email"
                                        class="mb-2 block text-sm font-semibold text-slate-700">

                                        Email
                                        <span class="text-red-500">*</span>

                                    </label>

                                    <input type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email') }}"
                                        required
                                        placeholder="nama@email.com"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                                               px-4 py-3 text-sm text-slate-900 outline-none
                                               transition placeholder:text-slate-400
                                               focus:border-red-500 focus:bg-white
                                               focus:ring-4 focus:ring-red-500/10">

                                    @error('email')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>


                                {{-- Telepon --}}
                                <div>

                                    <label for="telepon"
                                        class="mb-2 block text-sm font-semibold text-slate-700">

                                        Nomor HP
                                        <span class="text-red-500">*</span>

                                    </label>

                                    <input type="text"
                                        name="telepon"
                                        id="telepon"
                                        value="{{ old('telepon') }}"
                                        required
                                        placeholder="08xxxxxxxxxx"
                                        inputmode="numeric"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                                               px-4 py-3 text-sm text-slate-900 outline-none
                                               transition placeholder:text-slate-400
                                               focus:border-red-500 focus:bg-white
                                               focus:ring-4 focus:ring-red-500/10">

                                    @error('telepon')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>


                                {{-- Blok Rumah --}}
                                <div>

                                    <label for="telepon"
                                        class="mb-2 block text-sm font-semibold text-slate-700">

                                        Blok Rumah
                                        <span class="text-red-500">*</span>

                                    </label>

                                    <input type="text"
                                        name="blok_rumah"
                                        id="blok_rumah"
                                        value="{{ old('blok_rumah') }}"
                                        required
                                        placeholder="Contoh: blok k no 05"
                                        inputmode="numeric"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                                               px-4 py-3 text-sm text-slate-900 outline-none
                                               transition placeholder:text-slate-400
                                               focus:border-red-500 focus:bg-white
                                               focus:ring-4 focus:ring-red-500/10">

                                    @error('telepon')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- Divider --}}
                        <div class="h-px bg-slate-100"></div>


                        {{-- ======================================= --}}
                        {{-- PILIH LOMBA --}}
                        {{-- ======================================= --}}

                        <div>

                            <div class="mb-5 flex items-center gap-3">

                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600">

                                    <svg class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 6l3-3 3 3m-6 12l3 3 3-3M5 9H3l3 3-3 3h2m14-6h2l-3 3 3 3h-2M9 9h6v6H9z" />

                                    </svg>

                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-900">
                                        Pilih Perlombaan
                                    </h3>

                                    <p class="text-xs text-slate-500">
                                        Pilih kategori lomba yang ingin diikuti
                                    </p>
                                </div>

                            </div>


                            <div>

                                <label for="lomba"
                                    class="mb-2 block text-sm font-semibold text-slate-700">

                                    Jenis Lomba
                                    <span class="text-red-500">*</span>

                                </label>

                                <select name="lomba"
                                    id="lomba"
                                    required
                                    class="w-full appearance-none rounded-xl border border-slate-200
                                           bg-slate-50 px-4 py-3 text-sm text-slate-900
                                           outline-none transition
                                           focus:border-red-500 focus:bg-white
                                           focus:ring-4 focus:ring-red-500/10">

                                    <option value="">
                                        -- Pilih jenis lomba --
                                    </option>

                                    <option value="futsal" {{ old('lomba') == 'futsal' ? 'selected' : '' }}>
                                        ⚽ Futsal
                                    </option>

                                    <option value="badminton" {{ old('lomba') == 'badminton' ? 'selected' : '' }}>
                                        🏸 Badminton
                                    </option>

                                    <option value="voli" {{ old('lomba') == 'voli' ? 'selected' : '' }}>
                                        🏐 Voli
                                    </option>

                                    <option value="esport" {{ old('lomba') == 'esport' ? 'selected' : '' }}>
                                        🎮 E-Sport
                                    </option>

                                    <option value="Kerupuk" {{ old('lomba') == 'Kerupuk' ? 'selected' : '' }}>
                                        🥨 Kerupuk
                                    </option>

                                    <option value="Estafet Air" {{ old('lomba') == 'Estafet Air' ? 'selected' : '' }}>
                                        💧 Estafet Air
                                    </option>

                                    <option value="Joget Balon" {{ old('lomba') == 'Joget Balon' ? 'selected' : '' }}>
                                        🎈 Joget Balon
                                    </option>

                                    <option value="Botol Paku" {{ old('lomba') == 'Botol Paku' ? 'selected' : '' }}>
                                        🍼 Botol Paku
                                    </option>

                                    <option value="kelereng" {{ old('lomba') == 'kelereng' ? 'selected' : '' }}>
                                        🥄 Kelereng
                                    </option>

                                </select>

                                @error('lomba')
                                    <p class="mt-2 text-xs font-medium text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- Divider --}}
                        <div class="h-px bg-slate-100"></div>


                        {{-- ======================================= --}}
                        {{-- CATATAN --}}
                        {{-- ======================================= --}}

                        <div>

                            <label for="catatan"
                                class="mb-2 block text-sm font-semibold text-slate-700">

                                Catatan Tambahan
                                <span class="font-normal text-slate-400">
                                    (Opsional)
                                </span>

                            </label>

                            <textarea name="catatan"
                                id="catatan"
                                rows="4"
                                placeholder="Tuliskan informasi tambahan jika diperlukan..."
                                class="w-full resize-none rounded-xl border border-slate-200
                                       bg-slate-50 px-4 py-3 text-sm text-slate-900
                                       outline-none transition placeholder:text-slate-400
                                       focus:border-red-500 focus:bg-white
                                       focus:ring-4 focus:ring-red-500/10">{{ old('catatan') }}</textarea>

                            @error('catatan')
                                <p class="mt-2 text-xs font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- Agreement --}}
                        <div class="rounded-2xl border border-red-100 bg-red-50 p-4">

                            <div class="flex gap-3">

                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-8h.01M12 22a10 10 0 100-20 10 10 0 000 20z" />

                                </svg>

                                <div>

                                    <p class="text-sm font-semibold text-red-800">
                                        Periksa kembali data kamu
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-red-700">
                                        Pastikan nama, email, nomor HP dan jenis
                                        perlombaan sudah benar sebelum menekan
                                        tombol pendaftaran.
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- Submit --}}
                        <button type="submit"
                            class="group flex w-full items-center justify-center gap-3
                                   rounded-xl bg-gradient-to-r from-red-600 to-red-700
                                   px-6 py-3.5 text-sm font-bold text-white
                                   shadow-lg shadow-red-600/20 transition
                                   hover:-translate-y-0.5 hover:from-red-700 hover:to-red-800
                                   hover:shadow-xl hover:shadow-red-600/25
                                   focus:outline-none focus:ring-4 focus:ring-red-500/20">

                            <svg class="h-5 w-5 transition group-hover:translate-x-0.5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14m-6-6l6 6-6 6" />

                            </svg>

                            Kirim Pendaftaran

                        </button>


                        <p class="text-center text-xs text-slate-400">
                            Dengan mengirim formulir ini, kamu menyatakan bahwa
                            data yang diberikan sudah benar.
                        </p>

                    </form>

                </div>

            </section>

        </div>

    </main>


    {{-- ========================================================= --}}
    {{-- FOOTER --}}
    {{-- ========================================================= --}}

    <footer class="border-t border-slate-200 bg-white">

        <div class="mx-auto max-w-6xl px-5 py-8 sm:px-6">

            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

                <div class="text-center sm:text-left">

                    <p class="font-bold text-slate-900">
                        Semarak HUT RI
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Merayakan kemerdekaan dengan kebersamaan.
                    </p>

                </div>

                <div class="text-xs text-slate-400">
                    © {{ date('Y') }} Semarak. All rights reserved.
                </div>

            </div>

        </div>

    </footer>

</body>

</html>
