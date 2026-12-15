
@php
    $user = auth()->user();
    $modeRevisi = $modeRevisi ?? false;
    $terkunci = $terkunci ?? false;
    $pengajuanRevisi = $pengajuanRevisi ?? null;
    $pengajuanTerakhir = $pengajuanTerakhir ?? null;

    $isAccFinal = $pengajuanTerakhir
        && strtolower(trim($pengajuanTerakhir->status)) === 'acc final';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Judul - SISTA</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        .form-actions {
            margin-top: 20px !important;
            transform: translateY(4px);
        }

        .page-layout {
            height: 100vh;
            overflow: hidden;
        }

        .main-content {
            height: 100vh;
            min-height: 0;
            overflow: hidden;
        }

        .page-content {
            min-height: 0;
            overflow-y: auto;
        }

        @media (max-width: 767px) {
            html,
            body,
            .page-layout,
            .main-content {
                height: auto;
                overflow: visible;
            }

            .page-content {
                padding-left: 12px;
                padding-right: 12px;
                overflow-y: visible;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
</head>

<body class="h-screen overflow-hidden bg-[#E8F5FF] text-slate-800">

    <div class="page-layout flex h-screen overflow-hidden">

        <x-sidebar-mahasiswa />

        <main class="main-content flex min-w-0 flex-1 flex-col overflow-hidden">

            <x-topbar-mahasiswa>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-600">

                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m3 10 9-7 9 7"/>
                        <path d="M5 9v11h14V9"/>
                        <path d="M9 20v-6h6v6"/>
                    </svg>

                    <span class="text-slate-400">Mahasiswa</span>

                    <svg class="h-3 w-3 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>

                    <span class="font-semibold text-slate-800">Pengajuan Judul</span>

                </div>
            </x-topbar-mahasiswa>

            <div class="page-content min-h-0 flex-1 overflow-y-auto px-6 pt-5 pb-6">

                <header class="mb-4">
                    <h1 class="mt-1 text-xl font-bold tracking-tight text-sky-900">
                        Pengajuan Judul
                    </h1>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $modeRevisi
                            ? 'Perbaiki informasi judul dan proposal sesuai catatan dosen pembimbing.'
                            : 'Lengkapi informasi judul dan unggah proposal skripsi untuk dikirim.' }}
                    </p>
                </header>

                <!-- STATUS ACC FINAL -->
                @if ($isAccFinal)

                    <div class="w-full overflow-hidden rounded-xl border border-emerald-200 bg-white shadow-sm">

                        <!-- INFORMASI PENGESAHAN -->
                        <div class="flex items-start gap-3 border-b border-emerald-100 bg-emerald-50/60 px-4 py-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-emerald-200">
                                <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">

                                <span class="mb-1 inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">
                                    Pengajuan disetujui
                                </span>

                                <h2 class="text-sm font-bold text-emerald-800">
                                    Judul Skripsi Telah Disahkan
                                </h2>

                                <p class="mt-1 text-xs leading-5 text-slate-600">
                                    Selamat! Pengajuan judul skripsi kamu telah mendapatkan persetujuan akhir dari Kaprodi.
                                    Pengajuan ini sudah selesai dan tidak perlu mengirim pengajuan judul baru.
                                </p>

                            </div>

                        </div>

                        <!-- JUDUL YANG DISAHKAN -->
                        <div class="px-4 py-4">

                            <div class="mb-2 flex items-center gap-2">

                                <svg class="h-4 w-4 shrink-0 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 5h16M4 10h16M4 15h10"/>
                                    <path d="M4 20h16"/>
                                </svg>

                                <p class="text-xs font-bold text-slate-700">
                                    Judul Skripsi yang Disahkan
                                </p>

                            </div>

                            <div class="rounded-lg border border-sky-100 bg-sky-50/60 px-3.5 py-3">

                                <p class="text-xs font-semibold leading-5 text-slate-700">
                                    {{ $pengajuanTerakhir->judul }}
                                </p>

                            </div>

                            <div class="mt-3 flex justify-end">

                                <a
                                    href="{{ route('mahasiswa.riwayat') }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-sky-500 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-600"
                                >
                                    Lihat Riwayat Pengajuan

                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>
                                </a>

                            </div>

                        </div>

                    </div>

                @else

                    <!-- STATUS REVISI -->
                    @if ($modeRevisi)

                        <div class="mb-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">

                            <p class="font-bold">Pengajuan perlu direvisi</p>

                            <p class="mt-1">
                                Silakan perbaiki judul, abstrak, atau proposal sesuai catatan dosen pembimbing.
                                Setelah selesai, kirim ulang untuk mendapatkan review kembali.
                            </p>

                            <a href="{{ route('mahasiswa.pengajuan.show', $pengajuanRevisi->id) }}"
                               class="mt-2 inline-flex font-semibold underline">
                                Lihat catatan review
                            </a>

                        </div>

                    @elseif ($terkunci)

                        <div class="mb-3 flex items-center justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs text-amber-800">

                            <div>
                                Kamu masih memiliki pengajuan judul yang sedang diproses.
                                Pengajuan judul baru hanya bisa dilakukan jika pengajuan sebelumnya berstatus ditolak.
                            </div>

                            <a href="{{ route('mahasiswa.riwayat') }}"
                               class="shrink-0 rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-[11px] font-semibold text-amber-800 transition hover:bg-amber-100">
                                Lihat Riwayat
                            </a>

                        </div>

                    @endif

                    @if (session('error'))
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- FORM PENGAJUAN -->
                    <form
                        action="{{ $modeRevisi
                            ? route('mahasiswa.pengajuan.update', $pengajuanRevisi->id)
                            : route('mahasiswa.pengajuan.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-3"
                    >

                        @csrf

                        @if ($modeRevisi)
                            @method('PUT')
                        @endif

                        <!-- JUDUL DAN ABSTRAK -->
                        <div class="rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm {{ $terkunci ? 'opacity-75' : '' }}">

                            <div class="mb-3">

                                <label for="judul" class="mb-1.5 block text-xs font-bold text-slate-700">
                                    Judul Skripsi <span class="text-rose-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="judul"
                                    name="judul"
                                    value="{{ old('judul', $pengajuanRevisi->judul ?? '') }}"
                                    placeholder="Masukkan judul skripsi yang diajukan"
                                    required
                                    {{ $terkunci ? 'disabled' : '' }}
                                    class="w-full rounded-lg border border-gray-200 px-3.5 py-2 text-xs text-slate-700 outline-none transition placeholder:text-gray-300 focus:border-[#38B6FF] focus:ring-1 focus:ring-[#38B6FF] disabled:cursor-not-allowed disabled:bg-slate-100"
                                >

                            </div>

                            <div>

                                <label for="abstrak" class="mb-1.5 block text-xs font-bold text-slate-700">
                                    Abstrak / Latar Belakang <span class="text-rose-500">*</span>
                                </label>

                                <textarea
                                    id="abstrak"
                                    name="abstrak"
                                    rows="3"
                                    placeholder="Jelaskan latar belakang, masalah, dan tujuan penelitian..."
                                    required
                                    {{ $terkunci ? 'disabled' : '' }}
                                    class="h-[56px] w-full resize-none rounded-lg border border-gray-200 px-3.5 py-1.5 text-xs leading-5 text-slate-700 outline-none transition placeholder:text-gray-300 focus:border-[#38B6FF] focus:ring-1 focus:ring-[#38B6FF] disabled:cursor-not-allowed disabled:bg-slate-100"
                                >{{ old('abstrak', $pengajuanRevisi->abstrak ?? '') }}</textarea>

                            </div>

                        </div>

                        <!-- USULAN DOSEN -->
                        <div class="rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm {{ $terkunci ? 'opacity-75' : '' }}">

                            <h2 class="mb-1 text-xs font-bold text-slate-700">
                                Usulan Dosen Pembimbing <span class="text-rose-500">*</span>
                            </h2>

                            <select
                                id="dosen_pilihan_id"
                                name="dosen_pilihan_id"
                                required
                                {{ ($terkunci || $modeRevisi) ? 'disabled' : '' }}
                                class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs text-slate-700 outline-none transition focus:border-[#38B6FF] focus:ring-1 focus:ring-[#38B6FF] disabled:cursor-not-allowed disabled:bg-slate-100"
                            >

                                <option value="">Pilih Dosen yang Diusulkan</option>

                                @foreach ($dosenList as $dosen)

                                    <option
                                        value="{{ $dosen->id }}"
                                        {{ old('dosen_pilihan_id', $pengajuanRevisi->dosen_pilihan_id ?? '') == $dosen->id ? 'selected' : '' }}
                                    >
                                        {{ $dosen->name }}
                                    </option>

                                @endforeach

                            </select>

                            @if ($modeRevisi)

                                <input
                                    type="hidden"
                                    name="dosen_pilihan_id"
                                    value="{{ $pengajuanRevisi->dosen_pilihan_id }}"
                                >

                            @endif

                        </div>

                        <!-- FILE PROPOSAL -->
                        <div class="rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm {{ $terkunci ? 'opacity-75' : '' }}">

                            <label for="file_proposal" class="mb-3 block text-xs font-bold text-slate-700">
                                Proposal PDF <span class="text-rose-500">*</span>
                            </label>

                            <div class="flex items-center justify-between rounded-xl border border-dashed border-sky-200 bg-sky-50/50 px-3 py-2">

                                <div class="flex min-w-0 items-center gap-3">

                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-[10px] font-bold text-rose-500">
                                        PDF
                                    </div>

                                    <div class="min-w-0">

                                        <p id="file-name" class="truncate text-xs font-semibold text-slate-700">
                                            @if ($modeRevisi && $pengajuanRevisi->file_proposal)
                                                {{ basename($pengajuanRevisi->file_proposal) }}
                                            @else
                                                Belum ada file dipilih
                                            @endif
                                        </p>

                                        <p id="file-size" class="mt-0.5 text-[10px] text-slate-400">
                                            {{ $modeRevisi
                                                ? 'PDF • Maksimal 5 MB • Kosongkan jika tidak mengganti file'
                                                : 'Format PDF • Maksimal 5 MB' }}
                                        </p>

                                    </div>

                                </div>

                                @if ($terkunci)

                                    <span class="inline-flex shrink-0 cursor-not-allowed items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-400">
                                        Pilih file
                                    </span>

                                @else

                                    <label
                                        for="file_proposal"
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-sky-200 bg-white px-3 py-1.5 text-xs font-semibold text-sky-600 shadow-sm transition hover:bg-sky-50"
                                    >

                                        <span id="file-action">
                                            {{ $modeRevisi ? 'Ganti file' : 'Pilih file' }}
                                        </span>

                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M12 16V4m-4 4 4-4 4 4"/>
                                            <path d="M4 16v4h16v-4"/>
                                        </svg>

                                    </label>

                                @endif

                            </div>

                            <input
                                type="file"
                                id="file_proposal"
                                name="file_proposal"
                                accept=".pdf,application/pdf"
                                {{ (!$modeRevisi && !$terkunci) ? 'required' : '' }}
                                {{ $terkunci ? 'disabled' : '' }}
                                class="hidden"
                            >

                        </div>

                        <!-- BUTTON -->
                        <div class="form-actions flex items-center justify-between pt-0">

                            <p class="text-[10px] text-slate-400">
                                * Bidang wajib diisi.
                            </p>

                            <div class="flex items-center gap-2">

                                <a
                                    href="{{ route('mahasiswa.dashboard') }}"
                                    class="rounded-xl border border-sky-300 bg-white px-4 py-2 text-xs font-semibold text-sky-600 transition hover:bg-sky-50"
                                >
                                    Batal
                                </a>

                                <button
                                    type="submit"
                                    {{ $terkunci ? 'disabled' : '' }}
                                    class="inline-flex items-center gap-2 rounded-lg bg-sky-500 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-600 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500"
                                >

                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="m22 2-7 20-4-9-9-4Z"/>
                                        <path d="M22 2 11 13"/>
                                    </svg>

                                    <span>
                                        {{ $modeRevisi ? 'Kirim Ulang Revisi' : 'Kirim Pengajuan' }}
                                    </span>

                                </button>

                            </div>

                        </div>

                    </form>

                @endif

            </div>

        </main>

    </div>

    @unless ($terkunci || $isAccFinal)

        <script>
            const fileInput = document.getElementById('file_proposal');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            const fileAction = document.getElementById('file-action');

            fileInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    @if ($modeRevisi)
                        fileName.textContent = @json(basename($pengajuanRevisi->file_proposal ?? 'Proposal lama'));
                        fileSize.textContent = 'PDF • Maksimal 5 MB • Kosongkan jika tidak mengganti file';
                        fileAction.textContent = 'Ganti file';
                    @else
                        fileName.textContent = 'Belum ada file dipilih';
                        fileSize.textContent = 'Format PDF • Maksimal 5 MB';
                        fileAction.textContent = 'Pilih file';
                    @endif

                    return;
                }

                fileName.textContent = file.name;

                fileSize.textContent = 'Ukuran file: ' +
                    (file.size / 1024 / 1024).toFixed(2) + ' MB';

                fileAction.textContent = 'Ganti file';
            });
        </script>

    @endunless

</body>
</html>
