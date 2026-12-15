@php
    $status = strtolower(trim((string) $detail->status));

    $isMenunggu = $status === 'menunggu';
    $isSudahDitunjuk = $detail->dospem_1_id !== null && $detail->dospem_2_id !== null;
    $isSedangDireview = in_array($status, ['menunggu review dospem', 'acc dospem'], true);
    $isSiapDisahkan = $status === 'menunggu persetujuan kaprodi';
    $isAccFinal = $status === 'acc final';
    $isRevisi = $status === 'revisi';
    $isDitolak = $status === 'ditolak';

    $statusClass = match ($status) {
        'acc final' => 'bg-emerald-50 text-emerald-700',
        'menunggu persetujuan kaprodi' => 'bg-sky-50 text-sky-700',
        'acc dospem' => 'bg-indigo-50 text-indigo-700',
        'menunggu review dospem' => 'bg-amber-50 text-amber-700',
        'revisi' => 'bg-orange-50 text-orange-700',
        'ditolak' => 'bg-rose-50 text-rose-700',
        default => 'bg-amber-50 text-amber-700',
    };

    $statusDot = match ($status) {
        'acc final' => 'bg-emerald-500',
        'menunggu persetujuan kaprodi' => 'bg-sky-500',
        'acc dospem' => 'bg-indigo-500',
        'menunggu review dospem' => 'bg-amber-500',
        'revisi' => 'bg-orange-500',
        'ditolak' => 'bg-rose-500',
        default => 'bg-amber-500',
    };

    $flowSteps = [
        [
            'title' => 'Mahasiswa mengajukan',
            'description' => 'Judul, proposal, dan dosen usulan dikirim.',
            'complete' => true,
            'active' => false,
        ],
        [
            'title' => 'Penunjukan Dosen',
            'description' => $isSudahDitunjuk ? 'Dua dosen telah ditetapkan.' : 'Menunggu penetapan dua dosen.',
            'complete' => $isSudahDitunjuk,
            'active' => $isMenunggu,
        ],
        [
            'title' => 'Review Dospem 1 dan 2',
            'description' => match ($status) {
                'menunggu review dospem' => 'Menunggu persetujuan kedua dosen.',
                'acc dospem' => 'Satu dosen telah ACC.',
                'revisi' => 'Menunggu perbaikan mahasiswa.',
                'ditolak' => 'Pengajuan ditolak dosen.',
                'menunggu persetujuan kaprodi', 'acc final' => 'Kedua dosen telah ACC.',
                default => 'Menunggu penunjukan dosen.',
            },
            'complete' => in_array($status, ['menunggu persetujuan kaprodi', 'acc final'], true),
            'active' => in_array($status, ['menunggu review dospem', 'acc dospem', 'revisi'], true),
        ],
        [
            'title' => 'Persetujuan Kaprodi',
            'description' => match ($status) {
                'menunggu persetujuan kaprodi' => 'Menunggu pengesahan akhir.',
                'acc final' => 'Judul telah disahkan.',
                'ditolak' => 'Pengajuan tidak dilanjutkan.',
                'revisi' => 'Menunggu perbaikan mahasiswa.',
                default => 'Menunggu ACC kedua dosen.',
            },
            'complete' => $isAccFinal,
            'active' => $isSiapDisahkan,
        ],
    ];

    $fileBasename = $detail->file_proposal ? basename($detail->file_proposal) : null;
    $displayFilename = $fileBasename ? \Illuminate\Support\Str::after($fileBasename, '_') : null;
    $cleanFilename = $displayFilename ?: $fileBasename;

    $namaDosenPilihan = $detail->nama_dosen_pilihan ?? '-';
    $namaDospem1 = $detail->nama_dospem_1 ?? '-';
    $namaDospem2 = $detail->nama_dospem_2 ?? '-';

    $reviewTone = function ($review) {
        return match (strtolower((string) ($review->status ?? ''))) {
            'acc' => 'bg-emerald-50 text-emerald-700',
            'revisi' => 'bg-amber-50 text-amber-700',
            'ditolak' => 'bg-rose-50 text-rose-700',
            default => 'bg-slate-100 text-slate-600',
        };
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan - SISTA</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-[#E8F5FF] text-slate-800">

<div class="min-h-screen md:flex">

    <x-sidebar-kaprodi />

    <main class="min-w-0 flex-1">

        <x-topbar-kaprodi>
            <span>Ketua Program Studi</span>
            <span class="text-slate-300">›</span>
            <a href="{{ route('kaprodi.pengajuan.index') }}" class="hover:text-sky-700">
                Pengajuan Masuk
            </a>
            <span class="text-slate-300">›</span>
            <span class="font-medium text-slate-700">Detail Pengajuan</span>
        </x-topbar-kaprodi>

        <div class="p-4 md:p-5">

            {{-- HEADER --}}
            <header class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="mt-1 text-xl font-bold tracking-tight text-sky-900">Detail Pengajuan</h1>
                    <p class="mt-1 text-[11px] text-slate-500">
                        Tinjau informasi, hasil review, dan proses pengesahan judul skripsi.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-semibold {{ $statusClass }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                    {{ $detail->status }}
                </span>
            </header>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- ALUR PENGAJUAN --}}
            <section class="mb-4 rounded-xl border border-sky-100 bg-white p-3 shadow-sm">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-xs font-bold text-slate-800">Alur Pengajuan</h2>
                    <span class="text-[10px] text-slate-400">
                        Dikirim {{ \Illuminate\Support\Carbon::parse($detail->created_at)->format('d M Y, H:i') }}
                    </span>
                </div>

                <ol class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($flowSteps as $index => $step)
                        @php
                            $stepTone = $step['complete']
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                : ($step['active']
                                    ? 'border-sky-200 bg-sky-50 text-sky-700'
                                    : 'border-slate-200 bg-slate-50 text-slate-500');

                            $stepMarker = $step['complete']
                                ? 'bg-emerald-600 text-white'
                                : ($step['active'] ? 'bg-sky-600 text-white' : 'bg-slate-200 text-slate-500');
                        @endphp

                        <li class="flex min-w-0 items-start gap-2 rounded-lg border p-2.5 {{ $stepTone }}">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[10px] font-bold {{ $stepMarker }}">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold">{{ $step['title'] }}</p>
                                <p class="mt-1 text-[9px] leading-relaxed opacity-80">{{ $step['description'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            {{-- KONTEN: DUA KOLOM SEJAJAR --}}
            <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-2">

                {{-- CARD 1: INFORMASI PENGAJUAN --}}
                <section class="min-w-0 rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2">
                        <h2 class="text-xs font-bold text-slate-800">Informasi Pengajuan</h2>
                        <span class="text-[10px] text-slate-400">Data mahasiswa</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="mb-1 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Nama Mahasiswa</p>
                            <p class="break-words text-[11px] font-semibold text-slate-800">{{ $detail->nama_mahasiswa }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[9px] font-semibold uppercase tracking-wide text-slate-400">NPM</p>
                            <p class="text-[11px] font-semibold text-slate-800">{{ $detail->npm }}</p>
                        </div>
                    </div>

                    <div class="mt-3 border-t border-slate-100 pt-3">
                        <p class="mb-1.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Judul Skripsi</p>
                        <p class="text-xs font-semibold leading-relaxed text-slate-800">{{ $detail->judul }}</p>
                    </div>

                    <div class="mt-3 border-t border-slate-100 pt-3">
                        <p class="mb-1.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Abstrak / Latar Belakang</p>
                        <div class="whitespace-pre-line break-words rounded-lg bg-slate-50 p-3 text-[10px] leading-relaxed text-slate-600">
                            {{ $detail->abstrak ?: 'Abstrak belum tersedia.' }}
                        </div>
                    </div>
                </section>

                {{-- CARD 2: INFORMASI DOSEN --}}
                <section class="min-w-0 rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm">
                    <div class="mb-3 border-b border-slate-100 pb-2">
                        <h2 class="text-xs font-bold text-slate-800">Informasi Dosen Pembimbing</h2>
                    </div>

                    <div class="mb-3 rounded-lg bg-slate-50 p-3">
                        <p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Usulan Dosen Mahasiswa</p>
                        <p class="mt-1 break-words text-[11px] font-semibold text-slate-700">{{ $namaDosenPilihan }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="rounded-lg border border-slate-200 p-3">
                            <p class="text-[9px] text-slate-400">Pembimbing 1</p>
                            <p class="mt-1 break-words text-[10px] font-semibold text-slate-700">{{ $namaDospem1 }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-3">
                            <p class="text-[9px] text-slate-400">Pembimbing 2</p>
                            <p class="mt-1 break-words text-[10px] font-semibold text-slate-700">{{ $namaDospem2 }}</p>
                        </div>
                    </div>

                    @if ($isMenunggu)
                        <div class="mt-3 border-t border-slate-100 pt-3">
                            <h3 class="mb-1 text-[11px] font-bold text-slate-800">Penetapan Dosen</h3>
                            <p class="mb-3 text-[10px] leading-relaxed text-slate-500">
                                Tetapkan dua dosen pembimbing. Dosen usulan dapat dipertimbangkan.
                            </p>

                            <form action="{{ route('kaprodi.pengajuan.tunjuk-dospem', $detail->id) }}"
                                  method="POST" id="formTunjukDospem" class="space-y-2.5">
                                @csrf

                                <div>
                                    <label for="dospem_1_id" class="mb-1 block text-[10px] font-semibold text-slate-700">
                                        Dosen Pembimbing 1
                                    </label>
                                    <select name="dospem_1_id" id="dospem_1_id" required
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] text-slate-700 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                                        <option value="">Pilih Dosen Pembimbing 1</option>
                                        @foreach ($daftarDosen as $dosen)
                                            <option value="{{ $dosen->id }}" @selected(old('dospem_1_id') == $dosen->id)>
                                                {{ $dosen->name }}{{ (int) $detail->dosen_pilihan_id === (int) $dosen->id ? ' (Usulan Mahasiswa)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="dospem_2_id" class="mb-1 block text-[10px] font-semibold text-slate-700">
                                        Dosen Pembimbing 2
                                    </label>
                                    <select name="dospem_2_id" id="dospem_2_id" required
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] text-slate-700 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100">
                                        <option value="">Pilih Dosen Pembimbing 2</option>
                                        @foreach ($daftarDosen as $dosen)
                                            <option value="{{ $dosen->id }}" @selected(old('dospem_2_id') == $dosen->id)>
                                                {{ $dosen->name }}{{ (int) $detail->dosen_pilihan_id === (int) $dosen->id ? ' (Usulan Mahasiswa)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <p id="pesanDosenSama" class="hidden text-[10px] text-rose-600">
                                    Dosen Pembimbing 1 dan 2 harus berbeda.
                                </p>

                                <button type="submit" id="tombolTunjukDospem"
                                    class="w-full rounded-lg bg-sky-600 px-3 py-2.5 text-[10px] font-semibold text-white transition hover:bg-sky-700">
                                    Tetapkan Dosen Pembimbing
                                </button>
                            </form>
                        </div>
                    @endif
                </section>

                {{-- CARD 3: HASIL REVIEW --}}
                <section class="min-w-0 rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2">
                        <h2 class="text-xs font-bold text-slate-800">Hasil Review Dosen</h2>
                        <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[9px] font-semibold text-sky-700">
                            {{ $catatanRevisi->count() }} review
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        {{-- DOSPEM 1 --}}
                        <div class="min-w-0 rounded-lg border border-slate-200 p-3">
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Dosen Pembimbing 1</p>
                            <p class="mt-1 break-words text-[11px] font-semibold text-slate-800">{{ $namaDospem1 }}</p>

                            @if ($reviewDospem1)
                                <div class="mt-2">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[9px] font-semibold {{ $reviewTone($reviewDospem1) }}">
                                        {{ $reviewDospem1->status }}
                                    </span>
                                </div>
                                <p class="mt-2 whitespace-pre-line break-words text-[10px] leading-relaxed text-slate-600">
                                    {{ $reviewDospem1->catatan ?: 'Tidak ada catatan tambahan.' }}
                                </p>
                            @else
                                <p class="mt-2 text-[10px] text-amber-600">
                                    {{ $isSudahDitunjuk ? 'Belum memberikan review.' : 'Belum ditetapkan.' }}
                                </p>
                            @endif
                        </div>

                        {{-- DOSPEM 2 --}}
                        <div class="min-w-0 rounded-lg border border-slate-200 p-3">
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Dosen Pembimbing 2</p>
                            <p class="mt-1 break-words text-[11px] font-semibold text-slate-800">{{ $namaDospem2 }}</p>

                            @if ($reviewDospem2)
                                <div class="mt-2">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[9px] font-semibold {{ $reviewTone($reviewDospem2) }}">
                                        {{ $reviewDospem2->status }}
                                    </span>
                                </div>
                                <p class="mt-2 whitespace-pre-line break-words text-[10px] leading-relaxed text-slate-600">
                                    {{ $reviewDospem2->catatan ?: 'Tidak ada catatan tambahan.' }}
                                </p>
                            @else
                                <p class="mt-2 text-[10px] text-amber-600">
                                    {{ $isSudahDitunjuk ? 'Belum memberikan review.' : 'Belum ditetapkan.' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- RIWAYAT REVIEW --}}
                    <div class="mt-3 border-t border-slate-100 pt-3">
                        <h3 class="mb-2 text-[10px] font-bold text-slate-800">Riwayat Review</h3>

                        @if ($catatanRevisi->isNotEmpty())
                            <div class="space-y-2">
                                @foreach ($catatanRevisi as $review)
                                    @php
                                        $reviewToneClass = match (strtolower($review->status)) {
                                            'acc' => 'bg-emerald-50 text-emerald-700',
                                            'revisi' => 'bg-amber-50 text-amber-700',
                                            'ditolak' => 'bg-rose-50 text-rose-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };

                                        $posisiDosen = $review->dosen_id == $detail->dospem_1_id
                                            ? 'Dosen Pembimbing 1'
                                            : ($review->dosen_id == $detail->dospem_2_id
                                                ? 'Dosen Pembimbing 2'
                                                : 'Dosen Pembimbing');
                                    @endphp

                                    <article class="rounded-lg border border-slate-100 bg-slate-50 p-2.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="break-words text-[10px] font-semibold text-slate-800">{{ $review->nama_dosen }}</p>
                                                <p class="mt-0.5 text-[9px] text-slate-400">
                                                    {{ $posisiDosen }} · Review ke-{{ $review->review_ke ?? 1 }}
                                                    · {{ \Illuminate\Support\Carbon::parse($review->created_at)->format('d M Y, H:i') }}
                                                </p>
                                            </div>
                                            <span class="shrink-0 rounded-full px-2 py-1 text-[9px] font-semibold {{ $reviewToneClass }}">
                                                {{ $review->status }}
                                            </span>
                                        </div>
                                        <p class="mt-2 whitespace-pre-line break-words text-[10px] leading-relaxed text-slate-600">
                                            {{ $review->catatan ?: 'Tidak ada catatan tambahan.' }}
                                        </p>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="rounded-lg bg-slate-50 px-3 py-4 text-center text-[10px] text-slate-500">
                                Belum ada hasil review dari Dosen Pembimbing.
                            </p>
                        @endif
                    </div>
                </section>

                {{-- CARD 4: BERKAS DAN PENGESAHAN --}}
                <section class="min-w-0 rounded-xl border border-sky-100 bg-white p-3.5 shadow-sm">
                    <div class="mb-3 border-b border-slate-100 pb-2">
                        <h2 class="text-xs font-bold text-slate-800">Berkas dan Pengesahan</h2>
                    </div>

                    <div>
                        <p class="mb-2 text-[10px] font-semibold text-slate-500">Berkas Proposal</p>

                        @if ($detail->file_proposal)
                            <div class="mb-2 flex min-w-0 items-center gap-2 rounded-lg bg-slate-50 p-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-[9px] font-bold text-rose-500">
                                    PDF
                                </div>
                                <p class="truncate text-[10px] font-medium text-slate-600" title="{{ $fileBasename }}">
                                    {{ $cleanFilename }}
                                </p>
                            </div>

                            <a href="{{ asset('storage/' . $detail->file_proposal) }}"
                               target="_blank" rel="noopener"
                               class="flex w-full items-center justify-center rounded-lg border border-sky-200 px-3 py-2 text-[10px] font-semibold text-sky-600 transition hover:bg-sky-50">
                                Buka File PDF
                            </a>
                        @else
                            <p class="rounded-lg bg-slate-50 px-3 py-3 text-center text-[10px] text-slate-400">
                                Berkas proposal belum tersedia.
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <p class="mb-2 text-[10px] font-semibold text-slate-500">Proses Pengesahan</p>

                        @if ($isSiapDisahkan)
                            <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                                <p class="text-[11px] font-semibold text-emerald-800">Kedua Dosen Telah ACC</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-emerald-700">
                                    Pengajuan dapat diproses untuk pengesahan akhir.
                                </p>
                            </div>

                            <form id="formSahkanJudul"
                                  action="{{ route('kaprodi.pengajuan.sahkan', $detail->id) }}"
                                  method="POST">
                                @csrf
                                <button type="button"
                                    onclick="document.getElementById('modalSahkanJudul').showModal()"
                                    class="w-full rounded-lg bg-sky-600 px-3 py-2.5 text-[10px] font-semibold text-white transition hover:bg-sky-700">
                                    Sahkan Judul
                                </button>
                            </form>

                        @elseif ($isAccFinal)
                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                                <p class="text-[11px] font-bold text-emerald-800">Judul Telah Disahkan</p>
                                <p class="mt-2 text-[10px] text-emerald-700">
                                    Nomor SK: <span class="font-semibold">{{ $detail->nomor_sk ?? '-' }}</span>
                                </p>
                                @if ($detail->tanggal_disetujui)
                                    <p class="mt-1 text-[10px] text-emerald-700">
                                        Tanggal: {{ \Illuminate\Support\Carbon::parse($detail->tanggal_disetujui)->format('d M Y') }}
                                    </p>
                                @endif
                            </div>

                        @elseif ($isSedangDireview)
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
                                <p class="text-[11px] font-semibold text-amber-800">Menunggu Persetujuan Dosen</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-amber-700">
                                    Kedua dosen pembimbing harus memberikan ACC terlebih dahulu.
                                </p>
                            </div>

                        @elseif ($isRevisi)
                            <div class="rounded-lg border border-orange-200 bg-orange-50 p-3">
                                <p class="text-[11px] font-semibold text-orange-800">Pengajuan Memerlukan Revisi</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-orange-700">
                                    Mahasiswa perlu memperbaiki pengajuan berdasarkan catatan dosen.
                                </p>
                            </div>

                        @elseif ($isDitolak)
                            <div class="rounded-lg border border-rose-200 bg-rose-50 p-3">
                                <p class="text-[11px] font-semibold text-rose-800">Pengajuan Ditolak</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-rose-700">
                                    Pengajuan tidak dapat dilanjutkan ke tahap pengesahan.
                                </p>
                            </div>

                        @elseif ($isMenunggu)
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
                                <p class="text-[11px] font-semibold text-amber-800">Menunggu Penetapan Dosen</p>
                                <p class="mt-1 text-[10px] leading-relaxed text-amber-700">
                                    Tetapkan dua dosen pembimbing agar proses review dapat dimulai.
                                </p>
                            </div>

                        @else
                            <div class="rounded-lg bg-slate-50 p-3 text-center text-[10px] text-slate-500">
                                Pengajuan belum dapat diproses untuk pengesahan.
                            </div>
                        @endif
                    </div>
                </section>

            </div>
        </div>
    </main>
</div>

{{-- MODAL KONFIRMASI --}}
<dialog id="modalSahkanJudul"
    aria-labelledby="judulModalSahkan"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">

    <div class="p-6 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
        </div>

        <h2 id="judulModalSahkan" class="text-lg font-bold text-slate-900">
            Konfirmasi Pengesahan Judul
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Apakah Anda yakin ingin mengesahkan judul skripsi
            <span class="font-bold text-sky-700">{{ $detail->nama_mahasiswa }}</span>
            dan menerbitkan nomor SK?
        </p>

        <div class="mt-6 flex gap-3">
            <button type="button"
                onclick="document.getElementById('modalSahkanJudul').close()"
                class="flex-1 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </button>

            <button type="button" onclick="konfirmasiSahkan(this)"
                class="flex-1 rounded-lg bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                Ya, Sahkan Judul
            </button>
        </div>
    </div>
</dialog>

<script>
    const dospem1 = document.getElementById('dospem_1_id');
    const dospem2 = document.getElementById('dospem_2_id');
    const pesanDosenSama = document.getElementById('pesanDosenSama');

    function periksaPilihanDosen() {
        if (!dospem1 || !dospem2) return true;

        const pilihan1 = dospem1.value;
        const pilihan2 = dospem2.value;
        const sama = pilihan1 !== '' && pilihan1 === pilihan2;

        Array.from(dospem2.options).forEach(option => {
            option.disabled = option.value !== '' && option.value === pilihan1;
        });

        Array.from(dospem1.options).forEach(option => {
            option.disabled = option.value !== '' && option.value === pilihan2;
        });

        if (pesanDosenSama) {
            pesanDosenSama.classList.toggle('hidden', !sama);
        }

        return !sama;
    }

    if (dospem1 && dospem2) {
        dospem1.addEventListener('change', periksaPilihanDosen);
        dospem2.addEventListener('change', periksaPilihanDosen);
        periksaPilihanDosen();
    }

    const formTunjukDospem = document.getElementById('formTunjukDospem');

    if (formTunjukDospem) {
        formTunjukDospem.addEventListener('submit', function (event) {
            if (!periksaPilihanDosen()) {
                event.preventDefault();
                return;
            }

            const tombol = document.getElementById('tombolTunjukDospem');

            if (tombol) {
                tombol.disabled = true;
                tombol.textContent = 'Menyimpan...';
            }
        });
    }

    function konfirmasiSahkan(button) {
        const form = document.getElementById('formSahkanJudul');

        if (!form || !form.reportValidity()) return;

        button.disabled = true;
        button.textContent = 'Memproses...';

        document.getElementById('modalSahkanJudul').close();
        form.requestSubmit();
    }
</script>

</body>
</html>
