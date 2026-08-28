<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Data Pendaftaran</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- =========================
        HEADER
    ========================== --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex items-center justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Data Pendaftaran
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Kelola dan verifikasi data peserta lomba
                    </p>
                </div>

                <div class="bg-red-50 text-red-600 px-4 py-2 rounded-xl font-semibold">
                    Admin
                </div>

            </div>

        </div>
    </header>


    {{-- =========================
        MAIN
    ========================== --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- SUCCESS ALERT --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif


        {{-- TOTAL PENDAFTAR --}}
        <div class="mb-6">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <p class="text-sm text-gray-500">
                    Total Pendaftar
                </p>

                <p class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $pendaftarans->count() }}
                </p>

            </div>

        </div>


        {{-- =========================
            TABLE
        ========================== --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">

                <h2 class="text-lg font-bold text-gray-900">
                    Daftar Peserta
                </h2>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr class="text-left text-gray-600">

                            <th class="px-6 py-4 font-semibold">
                                #
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Peserta
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Kontak
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Lomba
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Catatan
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse ($pendaftarans as $data)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- ID --}}
                                <td class="px-6 py-5 text-gray-500">
                                    {{ $data->id }}
                                </td>


                                {{-- PESERTA --}}
                                <td class="px-6 py-5">

                                    <div class="font-semibold text-gray-900">
                                        {{ $data->nama }}
                                    </div>

                                </td>


                                {{-- KONTAK --}}
                                <td class="px-6 py-5">

                                    <div class="text-gray-700">
                                        {{ $data->email }}
                                    </div>

                                    <div class="text-gray-500 mt-1">
                                        {{ $data->telepon }}
                                    </div>

                                </td>


                                {{-- LOMBA --}}
                                <td class="px-6 py-5">

                                    <span class="px-3 py-1 rounded-lg bg-gray-100 text-gray-700">
                                        {{ $data->lomba }}
                                    </span>

                                </td>


                                {{-- CATATAN --}}
                                <td class="px-6 py-5 text-gray-600 max-w-xs">

                                    {{ $data->catatan ?? '-' }}

                                </td>


                                {{-- STATUS --}}
                                <td class="px-6 py-5">

                                    @if ($data->status === 'menunggu')
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Menunggu
                                        </span>
                                    @elseif ($data->status === 'diverifikasi')
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Diverifikasi
                                        </span>
                                    @elseif ($data->status === 'ditolak')
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                    @endif

                                </td>


                                {{-- AKSI --}}
                                <td class="px-6 py-5">

                                    @if ($data->status === 'menunggu')
                                        <div class="flex items-center gap-2">

                                            {{-- Tombol Verifikasi --}}
                                            <button type="button"
                                                onclick="openStatusModal(
                    '{{ $data->id }}',
                    '{{ $data->nama }}',
                    'diverifikasi'
                )"
                                                class="px-3 py-2 rounded-lg bg-green-50 text-green-700
                       hover:bg-green-100 font-semibold transition">
                                                ✓ Verifikasi
                                            </button>

                                            {{-- Tombol Tolak --}}
                                            <button type="button"
                                                onclick="openStatusModal(
                    '{{ $data->id }}',
                    '{{ $data->nama }}',
                    'ditolak'
                )"
                                                class="px-3 py-2 rounded-lg bg-red-50 text-red-700
                       hover:bg-red-100 font-semibold transition">
                                                ✕ Tolak
                                            </button>

                                        </div>
                                    @elseif ($data->status === 'diverifikasi')
                                        <span class="text-sm font-semibold text-green-600">
                                            ✓ Sudah diverifikasi
                                        </span>
                                    @elseif ($data->status === 'ditolak')
                                        <span class="text-sm font-semibold text-red-600">
                                            ✕ Ditolak
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">

                                    Belum ada data pendaftaran.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

    {{-- =========================
     MODAL KONFIRMASI STATUS
========================= --}}

    <div id="statusModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 px-4">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-6">

            {{-- Icon --}}
            <div class="flex justify-center mb-5">

                <div id="modalIcon"
                    class="w-14 h-14 rounded-full bg-green-50
                       text-green-600 flex items-center justify-center">

                    <span class="text-2xl">✓</span>

                </div>

            </div>

            {{-- Judul --}}
            <h2 class="text-xl font-bold text-gray-900 text-center">
                Konfirmasi Perubahan Status
            </h2>

            {{-- Deskripsi --}}
            <p class="text-gray-500 text-center mt-3">
                Apakah kamu yakin ingin mengubah status
                <span id="modalNama" class="font-semibold text-gray-800"></span>
                menjadi
                <span id="modalStatus" class="font-semibold"></span>?
            </p>

            {{-- Form --}}
            <form id="statusForm" method="POST" class="mt-6">

                @csrf
                @method('PUT')

                <input type="hidden" name="status" id="modalStatusInput">

                <div class="flex gap-3">

                    {{-- Batal --}}
                    <button type="button" onclick="closeStatusModal()"
                        class="flex-1 px-4 py-3 rounded-xl
                           border border-gray-200
                           text-gray-700 font-semibold
                           hover:bg-gray-50 transition">
                        Batal
                    </button>

                    {{-- Konfirmasi --}}
                    <button type="submit" id="modalConfirmButton"
                        class="flex-1 px-4 py-3 rounded-xl
                           bg-green-600 text-white
                           font-semibold hover:bg-green-700 transition">
                        Ya, Verifikasi
                    </button>

                </div>

            </form>

        </div>
    </div>


    <script>
        function openStatusModal(id, nama, status) {

            const modal = document.getElementById('statusModal');
            const form = document.getElementById('statusForm');

            const modalNama = document.getElementById('modalNama');
            const modalStatus = document.getElementById('modalStatus');

            const modalStatusInput =
                document.getElementById('modalStatusInput');

            const confirmButton =
                document.getElementById('modalConfirmButton');

            const modalIcon =
                document.getElementById('modalIcon');


            // Nama peserta
            modalNama.textContent = nama;


            // Status yang akan dipilih
            modalStatusInput.value = status;


            // URL update status
            form.action = `/pendaftarans/${id}/status`;


            // Jika status diverifikasi
            if (status === 'diverifikasi') {

                modalStatus.textContent = 'Diverifikasi';

                modalStatus.className =
                    'font-semibold text-green-600';

                confirmButton.textContent =
                    'Ya, Verifikasi';

                confirmButton.className =
                    'flex-1 px-4 py-3 rounded-xl bg-green-600 text-white font-semibold hover:bg-green-700 transition';

                modalIcon.className =
                    'w-14 h-14 rounded-full bg-green-50 text-green-600 flex items-center justify-center';

                modalIcon.innerHTML = '✓';

            }


            // Jika status ditolak
            if (status === 'ditolak') {

                modalStatus.textContent = 'Ditolak';

                modalStatus.className =
                    'font-semibold text-red-600';

                confirmButton.textContent =
                    'Ya, Tolak';

                confirmButton.className =
                    'flex-1 px-4 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition';

                modalIcon.className =
                    'w-14 h-14 rounded-full bg-red-50 text-red-600 flex items-center justify-center';

                modalIcon.innerHTML = '✕';

            }


            // Tampilkan modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');

        }


        function closeStatusModal() {

            const modal = document.getElementById('statusModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

        }
    </script>

</body>

</html>
