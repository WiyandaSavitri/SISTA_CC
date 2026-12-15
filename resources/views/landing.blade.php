<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTA - Sistem Informasi Pengajuan Judul</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <style>
        :root {
            --sista-light: #E8F5FF;
            --sista-blue-light: #72C8ED;
            --sista-blue: #4BB5E3;
            --sista-blue-dark: #368FB9;
            --sista-white-blue: #F5FBFF;
            --sista-border: #D6EFFC;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 65px;
        }

        body {
            margin: 0;
            background: var(--sista-light);
        }

        .page-section {
            min-height: calc(100vh - 65px);
            scroll-margin-top: 65px;
            display: flex;
            align-items: center;
        }

        .nav-link {
            color: #64748b;
            transition: color 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--sista-blue-dark);
        }

        .nav-link.active {
            font-weight: 700;
        }

        .btn-primary {
            background: var(--sista-blue);
            color: white;
            transition: background 0.2s ease;
        }

        .btn-primary:hover {
            background: var(--sista-blue-dark);
        }

        .text-sista {
            color: var(--sista-blue-dark);
        }

        .bg-sista-light {
            background: var(--sista-light);
        }

        .bg-sista-card {
            background: var(--sista-white-blue);
        }

        .border-sista {
            border-color: var(--sista-border);
        }
    </style>
</head>

<body class="text-slate-700 antialiased">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 h-[65px] border-b border-sky-100 bg-white">
        <div class="mx-auto flex h-full max-w-7xl items-center justify-between px-5 lg:px-8">

            <a href="#beranda" class="text-xl font-extrabold tracking-tight text-sista">
                SISTA
            </a>

            <div class="hidden items-center gap-7 md:flex">
                <a href="#beranda" class="nav-link active text-sm">Beranda</a>
                <a href="#tentang" class="nav-link text-sm">Tentang</a>
                <a href="#fitur" class="nav-link text-sm">Fitur</a>
                <a href="#alur" class="nav-link text-sm">Alur Pengajuan</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                   class="rounded-lg border border-[#4BB5E3] px-4 py-2 text-xs font-semibold text-[#368FB9] transition hover:bg-[#EAF8FF] sm:text-sm">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn-primary rounded-lg px-4 py-2 text-xs font-semibold sm:text-sm">
                    Register
                </a>
            </div>

        </div>
    </nav>


    <!-- BERANDA -->
    <section id="beranda" class="page-section bg-white">
        <div class="mx-auto w-full max-w-7xl px-5 py-12 lg:px-8">

            <div class="max-w-2xl">

                <span class="inline-flex items-center gap-2 rounded-full bg-[#EAF8FF] px-3 py-1.5 text-xs font-semibold text-[#368FB9]">
                    <span class="h-2 w-2 rounded-full bg-[#4BB5E3]"></span>
                    Sistem Informasi Akademik
                </span>

                <h1 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-slate-800 sm:text-4xl lg:text-5xl">
                    Pengajuan Judul Skripsi
                    <span class="text-[#368FB9]">Lebih Mudah dan Terarah.</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm leading-7 text-slate-500 sm:text-base">
                    SISTA membantu mahasiswa dalam mengajukan judul skripsi,
                    memantau proses persetujuan, serta memudahkan dosen dan
                    program studi dalam mengelola pengajuan secara terstruktur.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}"
                       class="btn-primary inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold">
                        Mulai Sekarang
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>

                    <a href="#tentang"
                       class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-[#72C8ED] hover:text-[#368FB9]">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- TENTANG -->
    <section id="tentang" class="page-section bg-sista-light">
        <div class="mx-auto w-full max-w-7xl px-5 py-12 lg:px-8">

            <div class="mx-auto max-w-3xl text-center">

                <span class="text-xs font-bold uppercase tracking-widest text-[#368FB9]">
                    Tentang SISTA
                </span>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight text-slate-800 sm:text-4xl">
                    Mengenal Sistem Informasi Pengajuan Judul
                </h2>

                <p class="mt-6 text-sm leading-8 text-slate-500 sm:text-base">
                    SISTA merupakan sistem informasi yang dirancang untuk
                    membantu proses pengajuan judul skripsi atau tugas akhir.
                    Seluruh proses pengajuan, pemeriksaan, revisi, dan persetujuan
                    dapat dilakukan melalui satu sistem secara lebih praktis.
                </p>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-sista bg-white p-6">
                        <i data-lucide="graduation-cap" class="mx-auto h-8 w-8 text-[#368FB9]"></i>
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Mahasiswa</h3>
                        <p class="mt-2 text-xs leading-6 text-slate-500">
                            Mengajukan dan memantau judul skripsi.
                        </p>
                    </div>

                    <div class="rounded-xl border border-sista bg-white p-6">
                        <i data-lucide="book-open-check" class="mx-auto h-8 w-8 text-[#368FB9]"></i>
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Dosen Pembimbing</h3>
                        <p class="mt-2 text-xs leading-6 text-slate-500">
                            Memeriksa dan memberikan hasil review.
                        </p>
                    </div>

                    <div class="rounded-xl border border-sista bg-white p-6">
                        <i data-lucide="users" class="mx-auto h-8 w-8 text-[#368FB9]"></i>
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Kaprodi</h3>
                        <p class="mt-2 text-xs leading-6 text-slate-500">
                            Mengelola dan memantau pengajuan.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- FITUR -->
    <section id="fitur" class="page-section bg-white">
        <div class="mx-auto w-full max-w-7xl px-5 py-12 lg:px-8">

            <div class="text-center">
                <span class="text-xs font-bold uppercase tracking-widest text-[#368FB9]">
                    Fitur Sistem
                </span>

                <h2 class="mt-3 text-2xl font-extrabold text-slate-800 sm:text-3xl">
                    Fitur untuk Mempermudah Pengajuan
                </h2>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500">
                    Berbagai fitur untuk mendukung proses pengajuan judul skripsi agar lebih terorganisir.
                </p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="file-plus-2" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Pengajuan Judul</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Mahasiswa mengajukan judul skripsi beserta dokumen pendukung.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="clipboard-check" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Review Pembimbing</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Dosen memeriksa pengajuan dan memberikan hasil review.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="refresh-cw" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Revisi Pengajuan</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Mahasiswa memperbaiki pengajuan sesuai catatan dosen.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="chart-no-axes-combined" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Monitoring Status</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Mahasiswa memantau perkembangan pengajuan secara berkala.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="users" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Manajemen Pengajuan</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Kaprodi mengelola dan memantau pengajuan judul mahasiswa.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-sista-card p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#EAF8FF] text-[#368FB9]">
                        <i data-lucide="file-down" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-800">Unduh Surat</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Dokumen surat hasil persetujuan dapat diakses dan diunduh.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- ALUR PENGAJUAN -->
    <section id="alur" class="page-section bg-sista-light">
        <div class="mx-auto w-full max-w-7xl px-5 py-12 lg:px-8">

            <div class="text-center">
                <span class="text-xs font-bold uppercase tracking-widest text-[#368FB9]">
                    Alur Pengajuan
                </span>

                <h2 class="mt-3 text-2xl font-extrabold text-slate-800 sm:text-3xl">
                    Bagaimana Prosesnya?
                </h2>

                <p class="mt-3 text-sm text-slate-500">
                    Ikuti tahapan pengajuan judul melalui SISTA.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-xl border border-sista bg-white p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#4BB5E3] text-sm font-bold text-white">1</div>
                    <h3 class="mt-4 text-sm font-bold text-slate-800">Buat Pengajuan</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Mahasiswa mengisi formulir dan mengunggah dokumen pengajuan judul.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-white p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#4BB5E3] text-sm font-bold text-white">2</div>
                    <h3 class="mt-4 text-sm font-bold text-slate-800">Review Dosen</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Dosen pembimbing memeriksa pengajuan dan memberikan hasil review.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-white p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#4BB5E3] text-sm font-bold text-white">3</div>
                    <h3 class="mt-4 text-sm font-bold text-slate-800">Persetujuan</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Pengajuan diproses untuk mendapatkan persetujuan sesuai tahapan.
                    </p>
                </div>

                <div class="rounded-xl border border-sista bg-white p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#4BB5E3] text-sm font-bold text-white">4</div>
                    <h3 class="mt-4 text-sm font-bold text-slate-800">Selesai</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Mahasiswa melihat hasil akhir dan mengunduh surat jika tersedia.
                    </p>
                </div>

            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('register') }}"
                   class="btn-primary inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-semibold">
                    Mulai Pengajuan
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="bg-white py-5">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-5 sm:flex-row lg:px-8">
            <div class="text-center sm:text-left">
                <p class="text-base font-extrabold text-sista">SISTA</p>
                <p class="text-xs text-slate-400">
                    Sistem Informasi Pengajuan Judul Skripsi / Tugas Akhir
                </p>
            </div>

            <p class="text-xs text-slate-400">
                © {{ date('Y') }} SISTA. All rights reserved.
            </p>
        </div>
    </footer>


    <!-- NAVIGASI AKTIF -->
    <script>
        lucide.createIcons();

        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('.page-section');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                    });

                    const activeLink = document.querySelector(
                        `.nav-link[href="#${entry.target.id}"]`
                    );

                    if (activeLink) {
                        activeLink.classList.add('active');
                    }
                }
            });
        }, {
            threshold: 0.45
        });

        sections.forEach(section => observer.observe(section));
    </script>

</body>
</html>
