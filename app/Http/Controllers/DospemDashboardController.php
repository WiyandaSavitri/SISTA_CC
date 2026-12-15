<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DospemDashboardController extends Controller
{
    private function aksesPengajuan($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('p.dospem_1_id', $userId)
                ->orWhere('p.dospem_2_id', $userId);
        });
    }

    private function reviewSaya($pengajuanId, $reviewKe, $dosenId)
    {
        return DB::table('catatan_revisi')
            ->where('pengajuan_id', $pengajuanId)
            ->where('dosen_id', $dosenId)
            ->where('review_ke', $reviewKe)
            ->latest('created_at')
            ->latest('id')
            ->first();
    }

    // DASHBOARD DOSEN PEMBIMBING
    public function index()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $pengajuan = $this->aksesPengajuan(
            DB::table('pengajuan_judul as p'),
            $user->id
        )
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->leftJoin('users as dospem1', 'p.dospem_1_id', '=', 'dospem1.id')
            ->leftJoin('users as dospem2', 'p.dospem_2_id', '=', 'dospem2.id')
            ->select(
                'p.*',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dospem1.name as nama_dospem_1',
                'dospem2.name as nama_dospem_2'
            )
            ->latest('p.created_at')
            ->get();

        $reviewSaya = DB::table('catatan_revisi')
            ->where('dosen_id', $user->id)
            ->whereIn('pengajuan_id', $pengajuan->pluck('id'))
            ->get();

        $pengajuan->each(function ($item) use ($reviewSaya) {
            $item->review_saya = $reviewSaya
                ->where('pengajuan_id', $item->id)
                ->where('review_ke', $item->review_ke)
                ->sortByDesc('id')
                ->first();
        });

        $totalPengajuan = $pengajuan->count();

        $pengajuanMenunggu = $pengajuan->filter(function ($item) {
            return in_array($item->status, [
                'Menunggu Review Dospem',
                'ACC Dospem',
            ], true) && !$item->review_saya;
        })->count();

        $pengajuanDisetujui = $pengajuan->whereIn('status', [
            'ACC Dospem',
            'Menunggu Persetujuan Kaprodi',
            'ACC Final',
            'Disahkan',
            'disetujui',
        ])->count();

        $pengajuanDitolak = $pengajuan->whereIn('status', [
            'Ditolak',
            'ditolak',
        ])->count();

        $pengajuanMasuk = $pengajuan->filter(function ($item) {
            return in_array($item->status, [
                'Menunggu Review Dospem',
                'ACC Dospem',
            ], true) && !$item->review_saya;
        })->values();

        $riwayat = DB::table('catatan_revisi as cr')
            ->join('pengajuan_judul as p', 'cr.pengajuan_id', '=', 'p.id')
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->where('cr.dosen_id', $user->id)
            ->select(
                'cr.*',
                'p.judul',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm'
            )
            ->latest('cr.created_at')
            ->limit(5)
            ->get();

        return view('dospem.dashboard', compact(
            'user',
            'pengajuan',
            'totalPengajuan',
            'pengajuanMenunggu',
            'pengajuanDisetujui',
            'pengajuanDitolak',
            'pengajuanMasuk',
            'riwayat'
        ));
    }

    // DAFTAR PENGAJUAN MASUK
    public function pengajuanMasuk()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $pengajuanMasuk = $this->aksesPengajuan(
            DB::table('pengajuan_judul as p'),
            $user->id
        )
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->leftJoin('users as dospem1', 'p.dospem_1_id', '=', 'dospem1.id')
            ->leftJoin('users as dospem2', 'p.dospem_2_id', '=', 'dospem2.id')
            ->whereIn('p.status', [
                'Menunggu Review Dospem',
                'ACC Dospem',
            ])
            ->select(
                'p.*',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dospem1.name as nama_dospem_1',
                'dospem2.name as nama_dospem_2'
            )
            ->latest('p.created_at')
            ->get();

        $reviewSaya = DB::table('catatan_revisi')
            ->where('dosen_id', $user->id)
            ->whereIn('pengajuan_id', $pengajuanMasuk->pluck('id'))
            ->get();

        $pengajuanMasuk = $pengajuanMasuk
            ->filter(function ($item) use ($reviewSaya) {
                $sudahReview = $reviewSaya
                    ->where('pengajuan_id', $item->id)
                    ->where('review_ke', $item->review_ke)
                    ->isNotEmpty();

                return !$sudahReview;
            })
            ->values();

        return view('dospem.pengajuan.index', compact(
            'user',
            'pengajuanMasuk'
        ));
    }

    // DETAIL PENGAJUAN
    public function detail($id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $pengajuan = $this->aksesPengajuan(
            DB::table('pengajuan_judul as p'),
            $user->id
        )
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->leftJoin('users as dospem1', 'p.dospem_1_id', '=', 'dospem1.id')
            ->leftJoin('users as dospem2', 'p.dospem_2_id', '=', 'dospem2.id')
            ->where('p.id', $id)
            ->select(
                'p.*',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'mahasiswa.email',
                'dospem1.name as nama_dospem_1',
                'dospem2.name as nama_dospem_2'
            )
            ->first();

        abort_unless($pengajuan, 404);

        $proposalTersedia = $pengajuan->file_proposal
            && Storage::disk('public')->exists($pengajuan->file_proposal);

        $catatanRevisi = DB::table('catatan_revisi as cr')
            ->join('users as dosen', 'cr.dosen_id', '=', 'dosen.id')
            ->where('cr.pengajuan_id', $id)
            ->select(
                'cr.*',
                'dosen.name as nama_dosen'
            )
            ->latest('cr.created_at')
            ->latest('cr.id')
            ->get();

        $reviewSaya = $this->reviewSaya(
            $pengajuan->id,
            $pengajuan->review_ke,
            $user->id
        );

        $reviewDospem1 = $this->reviewSaya(
            $pengajuan->id,
            $pengajuan->review_ke,
            $pengajuan->dospem_1_id
        );

        $reviewDospem2 = $this->reviewSaya(
            $pengajuan->id,
            $pengajuan->review_ke,
            $pengajuan->dospem_2_id
        );

        return view('dospem.pengajuan.detail', compact(
            'user',
            'pengajuan',
            'proposalTersedia',
            'catatanRevisi',
            'reviewSaya',
            'reviewDospem1',
            'reviewDospem2'
        ));
    }

    // PROSES REVIEW DOSEN
    public function review(Request $request, $id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $validated = $request->validate([
            'status' => 'required|in:ACC,Revisi,Ditolak',
            'catatan' => [
                'nullable',
                'string',
                'required_if:status,Revisi,Ditolak',
            ],
        ], [
            'status.required' => 'Silakan pilih keputusan review.',
            'status.in' => 'Keputusan review tidak valid.',
            'catatan.required_if' => 'Catatan wajib diisi untuk keputusan revisi atau penolakan.',
            'catatan.string' => 'Catatan review harus berupa teks.',
        ]);

        $hasil = DB::transaction(function () use ($id, $user, $validated) {
            $pengajuan = DB::table('pengajuan_judul')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$pengajuan) {
                abort(404);
            }

            $ditugaskan = in_array($user->id, [
                (int) $pengajuan->dospem_1_id,
                (int) $pengajuan->dospem_2_id,
            ], true);

            abort_unless($ditugaskan, 403);

            abort_unless(
                in_array($pengajuan->status, [
                    'Menunggu Review Dospem',
                    'ACC Dospem',
                ], true),
                403,
                'Pengajuan tidak sedang menunggu review dosen.'
            );

            $reviewKe = $pengajuan->review_ke ?? 1;

            $sudahReview = DB::table('catatan_revisi')
                ->where('pengajuan_id', $id)
                ->where('dosen_id', $user->id)
                ->where('review_ke', $reviewKe)
                ->exists();

            if ($sudahReview) {
                abort(403, 'Kamu sudah memberikan keputusan pada putaran review ini.');
            }

            $now = now();

            DB::table('catatan_revisi')->insert([
                'pengajuan_id' => $id,
                'dosen_id' => $user->id,
                'review_ke' => $reviewKe,
                'catatan' => $validated['catatan'] ?? null,
                'status' => $validated['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($validated['status'] === 'Revisi') {
                $statusPengajuan = 'revisi';
            } elseif ($validated['status'] === 'Ditolak') {
                $statusPengajuan = 'ditolak';
            } else {
                $dosenIds = array_filter([
                    $pengajuan->dospem_1_id,
                    $pengajuan->dospem_2_id,
                ]);

                $jumlahAcc = 0;

                foreach ($dosenIds as $dosenId) {
                    $reviewTerakhir = DB::table('catatan_revisi')
                        ->where('pengajuan_id', $id)
                        ->where('dosen_id', $dosenId)
                        ->where('review_ke', $reviewKe)
                        ->latest('created_at')
                        ->latest('id')
                        ->first();

                    if ($reviewTerakhir && $reviewTerakhir->status === 'ACC') {
                        $jumlahAcc++;
                    }
                }

                $statusPengajuan = $jumlahAcc === 2
                    ? 'Menunggu Persetujuan Kaprodi'
                    : 'ACC Dospem';
            }

            DB::table('pengajuan_judul')
                ->where('id', $id)
                ->update([
                    'status' => $statusPengajuan,
                    'updated_at' => $now,
                ]);

            return $statusPengajuan;
        });

        $pesan = match ($validated['status']) {
            'ACC' => $hasil === 'Menunggu Persetujuan Kaprodi'
                ? 'ACC berhasil. Kedua dosen telah menyetujui pengajuan. Pengajuan diteruskan ke Kaprodi.'
                : 'ACC berhasil disimpan. Pengajuan masih menunggu persetujuan dosen pembimbing lainnya.',
            'Revisi' => 'Catatan revisi berhasil dikirim kepada mahasiswa.',
            'Ditolak' => 'Pengajuan berhasil ditolak.',
        };

        return redirect()
            ->route('dospem.pengajuan.detail', $id)
            ->with('success', $pesan);
    }

    // MELIHAT FILE PROPOSAL
    public function proposal($id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $pengajuan = $this->aksesPengajuan(
            DB::table('pengajuan_judul as p'),
            $user->id
        )
            ->where('p.id', $id)
            ->select('p.*')
            ->first();

        abort_unless($pengajuan, 404);

        $proposalPath = $pengajuan->file_proposal;

        abort_unless(
            $proposalPath && Storage::disk('public')->exists($proposalPath),
            404
        );

        return response()->file(
            Storage::disk('public')->path($proposalPath),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Proposal-Pengajuan-' . $pengajuan->id . '.pdf"',
            ]
        );
    }

    // RIWAYAT REVIEW DOSEN
    public function riwayatReview()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $riwayat = DB::table('catatan_revisi as cr')
            ->join('pengajuan_judul as p', 'cr.pengajuan_id', '=', 'p.id')
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->where('cr.dosen_id', $user->id)
            ->select(
                'cr.*',
                'p.judul',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm'
            )
            ->latest('cr.updated_at')
            ->latest('cr.id')
            ->get();

        return view('dospem.riwayat', compact(
            'user',
            'riwayat'
        ));
    }

    // MAHASISWA BIMBINGAN
    public function mahasiswaBimbingan()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        $mahasiswaBimbingan = $this->aksesPengajuan(
            DB::table('pengajuan_judul as p'),
            $user->id
        )
            ->join('users as mahasiswa', 'p.mahasiswa_id', '=', 'mahasiswa.id')
            ->join('surat_pengesahan as sp', 'p.id', '=', 'sp.pengajuan_id')
            ->where('p.status', 'ACC Final')
            ->select(
                'p.*',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'mahasiswa.email',
                'sp.nomor_sk',
                'sp.tanggal_disetujui'
            )
            ->latest('sp.tanggal_disetujui')
            ->get()
            ->map(function ($item) use ($user) {
                $item->posisi_dospem = $item->dospem_1_id == $user->id
                    ? 'Dosen Pembimbing 1'
                    : 'Dosen Pembimbing 2';

                return $item;
            });

        return view('dospem.mahasiswa-bimbingan', compact(
            'user',
            'mahasiswaBimbingan'
        ));
    }

    // PROFIL DOSEN
    public function profil()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'dospem', 403);

        return view('dospem.profil', compact('user'));
    }
}
