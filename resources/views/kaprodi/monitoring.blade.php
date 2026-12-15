<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Pengajuan - SISTA</title>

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
                <span class="font-medium text-slate-700">Monitoring Pengajuan</span>
            </x-topbar-kaprodi>

            <div class="p-4 md:p-6">

                {{-- JUDUL HALAMAN --}}
                <header class="mb-5">

                    <h1 class="mt-1 text-xl font-bold tracking-tight text-sky-900">
                        Monitoring Pengajuan
                    </h1>

                    <p class="mt-1 text-xs text-slate-500">
                        Pantau perkembangan pengajuan judul skripsi dan proses review dosen pembimbing.
                    </p>
                </header>

                {{-- PESAN --}}
                @if (session('success'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- STATISTIK --}}
                <section class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Total Pengajuan</p>
                        <p class="mt-1 text-xl font-bold text-sky-600">
                            {{ $statistics['total'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-sky-400"></div>
                    </article>

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Menunggu Penunjukan</p>
                        <p class="mt-1 text-xl font-bold text-amber-500">
                            {{ $statistics['menunggu_penunjukan'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-amber-400"></div>
                    </article>

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Menunggu Review</p>
                        <p class="mt-1 text-xl font-bold text-sky-600">
                            {{ $statistics['menunggu_review'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-sky-400"></div>
                    </article>

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Siap Disahkan</p>
                        <p class="mt-1 text-xl font-bold text-blue-600">
                            {{ $statistics['siap_disahkan'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-blue-500"></div>
                    </article>

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Sudah Disahkan</p>
                        <p class="mt-1 text-xl font-bold text-emerald-600">
                            {{ $statistics['disahkan'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-emerald-500"></div>
                    </article>

                    <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-xs text-slate-500">Ditolak</p>
                        <p class="mt-1 text-xl font-bold text-red-600">
                            {{ $statistics['ditolak'] ?? 0 }}
                        </p>
                        <div class="mt-2 h-1 w-9 rounded-full bg-red-400"></div>
                    </article>

                </section>

                {{-- DATA MONITORING --}}
                <section class="mb-5 overflow-hidden rounded-xl border border-slate-200 bg-white">

                    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">

                        <div>
                            <h2 class="text-sm font-bold text-slate-900">
                                Data Monitoring Pengajuan
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Daftar mahasiswa beserta dosen pembimbing dan status pengajuannya.
                            </p>
                        </div>

                        <span class="rounded-full bg-sky-50 px-3 py-1 text-[10px] font-semibold text-sky-700">
                            {{ $pengajuan->total() }} pengajuan
                        </span>

                    </div>

                    {{-- PENCARIAN DAN FILTER --}}
                    <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3.5">

                        <form action="{{ route('kaprodi.monitoring') }}" method="GET">

                            <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-12">

                                <div class="md:col-span-7">
                                    <label for="search" class="mb-1.5 block text-xs font-semibold text-slate-600">
                                        Cari Pengajuan
                                    </label>

                                    <input
                                        type="text"
                                        name="q"
                                        id="search"
                                        value="{{ request('q') }}"
                                        placeholder="Cari nama mahasiswa, NPM, atau judul skripsi..."
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100"
                                    >
                                </div>

                                <div class="md:col-span-3">
                                    <label for="status" class="mb-1.5 block text-xs font-semibold text-slate-600">
                                        Filter Status
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-100"
                                    >
                                        <option value="">Semua Status</option>
                                        <option value="menunggu" @selected(request('status') === 'menunggu')>
                                            Menunggu Penunjukan
                                        </option>
                                        <option value="Menunggu Review Dospem" @selected(request('status') === 'Menunggu Review Dospem')>
                                            Menunggu Review Dospem
                                        </option>
                                        <option value="ACC Dospem" @selected(request('status') === 'ACC Dospem')>
                                            ACC Dospem
                                        </option>
                                        <option value="revisi" @selected(request('status') === 'revisi')>
                                            Revisi
                                        </option>
                                        <option value="Menunggu Persetujuan Kaprodi" @selected(request('status') === 'Menunggu Persetujuan Kaprodi')>
                                            Menunggu Persetujuan Kaprodi
                                        </option>
                                        <option value="ACC Final" @selected(request('status') === 'ACC Final')>
                                            ACC Final
                                        </option>
                                        <option value="ditolak" @selected(request('status') === 'ditolak')>
                                            Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="flex gap-2 md:col-span-2">
                                    <button
                                        type="submit"
                                        class="flex-1 rounded-md bg-sky-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-600"
                                    >
                                        Cari
                                    </button>

                                    <a
                                        href="{{ route('kaprodi.monitoring') }}"
                                        class="rounded-md border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                                    >
                                        Reset
                                    </a>
                                </div>

                            </div>

                        </form>

                    </div>

                    {{-- TABEL --}}
                    <div class="overflow-x-auto border-t border-slate-100">

                        <table class="w-full min-w-[1050px] table-fixed text-left text-xs">

                            <colgroup>
                                <col style="width: 14%">
                                <col style="width: 22%">
                                <col style="width: 12%">
                                <col style="width: 10%">
                                <col style="width: 12%">
                                <col style="width: 10%">
                                <col style="width: 12%">
                                <col style="width: 8%">
                            </colgroup>

                            <thead class="bg-slate-50 text-[11px] text-slate-500">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Mahasiswa</th>
                                    <th class="px-4 py-3 font-semibold">Judul Skripsi</th>
                                    <th class="px-4 py-3 font-semibold">Dospem 1</th>
                                    <th class="px-3 py-3 text-center font-semibold">Review 1</th>
                                    <th class="px-4 py-3 font-semibold">Dospem 2</th>
                                    <th class="px-3 py-3 text-center font-semibold">Review 2</th>
                                    <th class="px-3 py-3 text-center font-semibold">Status</th>
                                    <th class="px-3 py-3 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @forelse ($pengajuan as $item)

                                    @php
                                        $status = strtolower(trim((string) $item->status));

                                        $statusClass = match ($status) {
                                            'acc final' => 'bg-emerald-50 text-emerald-700',
                                            'menunggu persetujuan kaprodi' => 'bg-sky-50 text-sky-700',
                                            'menunggu review dospem' => 'bg-sky-50 text-sky-700',
                                            'acc dospem' => 'bg-blue-50 text-blue-700',
                                            'revisi' => 'bg-amber-50 text-amber-700',
                                            'ditolak' => 'bg-red-50 text-red-700',
                                            'menunggu' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };

                                        $statusLabel = match ($status) {
                                            'menunggu' => 'Menunggu Penunjukan',
                                            default => $item->status,
                                        };

                                        $review1 = ucfirst(strtolower(trim((string) $item->status_review_1)));
                                        $review2 = ucfirst(strtolower(trim((string) $item->status_review_2)));

                                        $reviewClass1 = match ($review1) {
                                            'Acc' => 'bg-emerald-50 text-emerald-700',
                                            'Revisi' => 'bg-amber-50 text-amber-700',
                                            'Ditolak' => 'bg-red-50 text-red-700',
                                            default => 'bg-orange-50 text-orange-700',
                                        };

                                        $reviewClass2 = match ($review2) {
                                            'Acc' => 'bg-emerald-50 text-emerald-700',
                                            'Revisi' => 'bg-amber-50 text-amber-700',
                                            'Ditolak' => 'bg-red-50 text-red-700',
                                            default => 'bg-orange-50 text-orange-700',
                                        };
                                    @endphp

                                    <tr class="transition hover:bg-sky-50/50">

                                        <td class="px-4 py-3 align-top">
                                            <p class="font-semibold text-slate-800">
                                                {{ $item->nama_mahasiswa }}
                                            </p>
                                            <p class="mt-1 text-[10px] text-slate-500">
                                                {{ $item->npm }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-3 align-top">
                                            <p class="break-words leading-relaxed text-slate-700">
                                                {{ $item->judul }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-3 align-top text-slate-600">
                                            {{ $item->nama_dospem_1 ?? 'Belum ditetapkan' }}
                                        </td>

                                        <td class="px-3 py-3 text-center align-top">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $reviewClass1 }}">
                                                {{ $review1 ?: 'Belum Review' }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 align-top text-slate-600">
                                            {{ $item->nama_dospem_2 ?? 'Belum ditetapkan' }}
                                        </td>

                                        <td class="px-3 py-3 text-center align-top">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $reviewClass2 }}">
                                                {{ $review2 ?: 'Belum Review' }}
                                            </span>
                                        </td>

                                        <td class="px-3 py-3 text-center align-top">
                                            <span class="inline-flex max-w-full justify-center rounded-md px-2 py-1 text-center text-[10px] font-semibold {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="px-3 py-3 text-center align-top">
                                            <a
                                                href="{{ route('kaprodi.pengajuan.show', $item->id) }}"
                                                class="inline-flex items-center justify-center rounded-md bg-blue-500 px-3 py-1.5 text-[10px] font-semibold text-white transition hover:bg-blue-600"
                                            >
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="px-5 py-8 text-center">
                                            <h3 class="text-xs font-semibold text-slate-700">
                                                Tidak Ada Data Pengajuan
                                            </h3>
                                            <p class="mt-1 text-xs text-slate-500">
                                                Data pengajuan yang sesuai belum tersedia.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- PAGINATION --}}
                    @if ($pengajuan->hasPages())
                        <div class="border-t border-slate-100 px-4 py-3">
                            {{ $pengajuan->withQueryString()->links() }}
                        </div>
                    @endif

                </section>

            </div>

        </main>

    </div>

</body>
</html>