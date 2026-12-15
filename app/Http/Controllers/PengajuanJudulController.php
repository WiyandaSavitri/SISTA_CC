<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;

class PengajuanJudulController extends Controller
{
    private const DOSEN_ROLES = [
        'dosen',
        'dospem',
        'dosen_pembimbing',
    ];

    private function hasUnrejectedSubmission(int $mahasiswaId): bool
    {
        return DB::table('pengajuan_judul')
            ->where('mahasiswa_id', $mahasiswaId)
            ->whereRaw('LOWER(TRIM(status)) != ?', ['ditolak'])
            ->exists();
    }

    public function index()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuan = DB::table('pengajuan_judul')
            ->where('mahasiswa_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $statistics = [
            'total' => $pengajuan->count(),

            'pending' => $pengajuan->filter(function ($item) {
                return in_array(strtolower(trim($item->status)), [
                    'menunggu',
                    'menunggu review dospem',
                    'acc dospem',
                    'menunggu persetujuan kaprodi',
                ], true);
            })->count(),

            'revisi' => $pengajuan->filter(function ($item) {
                return strtolower(trim($item->status)) === 'revisi';
            })->count(),

            'ditolak' => $pengajuan->filter(function ($item) {
                return strtolower(trim($item->status)) === 'ditolak';
            })->count(),
        ];

        return view('mahasiswa.dashboard', compact(
            'user',
            'pengajuan',
            'statistics'
        ));
    }

    public function create()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuanTerakhir = DB::table('pengajuan_judul')
            ->where('mahasiswa_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $statusTerakhir = strtolower(trim(
            (string) ($pengajuanTerakhir->status ?? '')
        ));

        $modeRevisi = $statusTerakhir === 'revisi';

        $hasUnrejectedSubmission = $pengajuanTerakhir !== null
            && $statusTerakhir !== 'ditolak';

        $terkunci = $hasUnrejectedSubmission && !$modeRevisi;

        $pengajuanRevisi = $modeRevisi
            ? $pengajuanTerakhir
            : null;

        $dosenList = User::whereIn('role', self::DOSEN_ROLES)
            ->orderBy('name')
            ->get();

        return view('mahasiswa.pengajuan.create', compact(
            'user',
            'dosenList',
            'hasUnrejectedSubmission',
            'terkunci',
            'modeRevisi',
            'pengajuanRevisi',
            'pengajuanTerakhir'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        if ($this->hasUnrejectedSubmission($user->id)) {
            return redirect()
                ->route('mahasiswa.riwayat')
                ->with(
                    'error',
                    'Kamu masih memiliki pengajuan yang belum ditolak. Selesaikan proses pengajuan sebelumnya terlebih dahulu.'
                );
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'abstrak' => 'required|string',

            'dosen_pilihan_id' => [
                'required',
                Rule::exists('users', 'id')->whereIn('role', self::DOSEN_ROLES),
            ],

            'file_proposal' => 'required|file|mimes:pdf|max:5120',
        ], [
            'judul.required' => 'Judul skripsi wajib diisi.',
            'abstrak.required' => 'Abstrak wajib diisi.',
            'dosen_pilihan_id.required' => 'Silakan pilih dosen yang diusulkan.',
            'dosen_pilihan_id.exists' => 'Dosen yang dipilih tidak valid.',
            'file_proposal.required' => 'File proposal wajib diunggah.',
            'file_proposal.mimes' => 'File proposal harus berformat PDF.',
            'file_proposal.max' => 'Ukuran file proposal maksimal 5 MB.',
        ]);

        $originalName = $request->file('file_proposal')->getClientOriginalName();
        $fileName = time() . '_' . $originalName;

        $file = $request->file('file_proposal')
            ->storeAs('proposal', $fileName, 'public');

        try {
            DB::transaction(function () use ($user, $validated, $file) {
                $masihAdaPengajuan = DB::table('pengajuan_judul')
                    ->where('mahasiswa_id', $user->id)
                    ->whereRaw('LOWER(TRIM(status)) != ?', ['ditolak'])
                    ->lockForUpdate()
                    ->exists();

                if ($masihAdaPengajuan) {
                    throw new \RuntimeException(
                        'Kamu masih memiliki pengajuan yang belum ditolak.'
                    );
                }

                DB::table('pengajuan_judul')->insert([
                    'mahasiswa_id' => $user->id,
                    'judul' => $validated['judul'],
                    'abstrak' => $validated['abstrak'],
                    'file_proposal' => $file,
                    'dosen_pilihan_id' => $validated['dosen_pilihan_id'],
                    'dospem_1_id' => null,
                    'dospem_2_id' => null,
                    'review_ke' => 1,
                    'status' => 'menunggu',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            if (Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }

            return redirect()
                ->route('mahasiswa.riwayat')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('mahasiswa.riwayat')
            ->with(
                'success',
                'Pengajuan judul berhasil dikirim dan sedang menunggu penunjukan dua dosen pembimbing oleh Kaprodi.'
            );
    }

    public function riwayat()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuan = DB::table('pengajuan_judul')
            ->where('mahasiswa_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('mahasiswa.riwayat', compact(
            'user',
            'pengajuan'
        ));
    }

    public function show($id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuan = DB::table('pengajuan_judul')
            ->leftJoin(
                'users as dosen_pilihan',
                'pengajuan_judul.dosen_pilihan_id',
                '=',
                'dosen_pilihan.id'
            )
            ->leftJoin(
                'users as dospem1',
                'pengajuan_judul.dospem_1_id',
                '=',
                'dospem1.id'
            )
            ->leftJoin(
                'users as dospem2',
                'pengajuan_judul.dospem_2_id',
                '=',
                'dospem2.id'
            )
            ->leftJoin(
                'users as dospem_final',
                'pengajuan_judul.dospem_final_id',
                '=',
                'dospem_final.id'
            )
            ->select(
                'pengajuan_judul.*',
                'dosen_pilihan.name as dosen_pilihan_nama',
                'dospem1.name as dospem_1_nama',
                'dospem2.name as dospem_2_nama',
                'dospem_final.name as dospem_final_nama'
            )
            ->where('pengajuan_judul.id', $id)
            ->where('pengajuan_judul.mahasiswa_id', $user->id)
            ->first();

        abort_unless($pengajuan, 404);

        $catatanRevisi = DB::table('catatan_revisi')
            ->join(
                'users',
                'catatan_revisi.dosen_id',
                '=',
                'users.id'
            )
            ->select(
                'catatan_revisi.*',
                'users.name as nama_dosen'
            )
            ->where('catatan_revisi.pengajuan_id', $id)
            ->orderByDesc('catatan_revisi.created_at')
            ->get();

        return view('mahasiswa.pengajuan.detail', compact(
            'user',
            'pengajuan',
            'catatanRevisi'
        ));
    }

    public function edit($id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuan = DB::table('pengajuan_judul')
            ->where('id', $id)
            ->where('mahasiswa_id', $user->id)
            ->first();

        if (!$pengajuan || strtolower(trim($pengajuan->status)) !== 'revisi') {
            abort(403, 'Pengajuan tidak dapat direvisi.');
        }

        $daftarDosen = User::whereIn('role', self::DOSEN_ROLES)
            ->orderBy('name')
            ->get();

        return view('mahasiswa.pengajuan.edit', compact(
            'user',
            'pengajuan',
            'daftarDosen'
        ));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'abstrak' => 'required|string',
            'file_proposal' => 'nullable|file|mimes:pdf|max:5120',
        ], [
            'judul.required' => 'Judul skripsi wajib diisi.',
            'abstrak.required' => 'Abstrak wajib diisi.',
            'file_proposal.mimes' => 'File proposal harus berformat PDF.',
            'file_proposal.max' => 'Ukuran file proposal maksimal 5 MB.',
        ]);

        $hasil = DB::transaction(function () use (
            $id,
            $user,
            $validated,
            $request
        ) {
            $pengajuan = DB::table('pengajuan_judul')
                ->where('id', $id)
                ->where('mahasiswa_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (
                !$pengajuan ||
                strtolower(trim($pengajuan->status)) !== 'revisi'
            ) {
                abort(403, 'Pengajuan tidak dapat diperbarui.');
            }

            $filePath = $pengajuan->file_proposal;
            $fileBaru = null;

            if ($request->hasFile('file_proposal')) {
                $originalName = $request->file('file_proposal')->getClientOriginalName();
                $fileName = time() . '_' . $originalName;

                $fileBaru = $request->file('file_proposal')
                    ->storeAs('proposal', $fileName, 'public');

                if (!$fileBaru) {
                    throw new \RuntimeException('File proposal gagal disimpan.');
                }

                $filePath = $fileBaru;
            }

            $reviewKeBaru = ((int) ($pengajuan->review_ke ?? 1)) + 1;

            DB::table('pengajuan_judul')
                ->where('id', $id)
                ->update([
                    'judul' => $validated['judul'],
                    'abstrak' => $validated['abstrak'],
                    'file_proposal' => $filePath,
                    'review_ke' => $reviewKeBaru,
                    'status' => 'Menunggu Review Dospem',
                    'updated_at' => now(),
                ]);

            return [
                'file_lama' => $pengajuan->file_proposal,
                'file_baru' => $fileBaru,
            ];
        });

        if (
            $hasil['file_baru'] &&
            $hasil['file_lama'] &&
            $hasil['file_baru'] !== $hasil['file_lama'] &&
            Storage::disk('public')->exists($hasil['file_lama'])
        ) {
            Storage::disk('public')->delete($hasil['file_lama']);
        }

        return redirect()
            ->route('mahasiswa.pengajuan.show', $id)
            ->with(
                'success',
                'Revisi pengajuan berhasil dikirim. Kedua dosen pembimbing harus memberikan persetujuan ulang.'
            );
    }

    public function cetakSurat($id)
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        $pengajuan = DB::table('pengajuan_judul')
            ->leftJoin(
                'users as dosen_pilihan',
                'pengajuan_judul.dosen_pilihan_id',
                '=',
                'dosen_pilihan.id'
            )
            ->leftJoin(
                'users as dospem1',
                'pengajuan_judul.dospem_1_id',
                '=',
                'dospem1.id'
            )
            ->leftJoin(
                'users as dospem2',
                'pengajuan_judul.dospem_2_id',
                '=',
                'dospem2.id'
            )
            ->leftJoin(
                'surat_pengesahan as surat',
                'surat.pengajuan_id',
                '=',
                'pengajuan_judul.id'
            )
            ->select(
                'pengajuan_judul.*',
                'dosen_pilihan.name as dosen_pilihan_nama',
                'dospem1.name as dospem_1_nama',
                'dospem2.name as dospem_2_nama',
                'surat.nomor_sk',
                'surat.tanggal_disetujui'
            )
            ->where('pengajuan_judul.id', $id)
            ->where('pengajuan_judul.mahasiswa_id', $user->id)
            ->first();

        abort_unless($pengajuan, 404);

        $isAccFinal = strtolower(trim((string) $pengajuan->status)) === 'acc final';

        if (!$isAccFinal) {
            abort(403, 'Surat pengesahan belum tersedia.');
        }

        // Ambil akun Kaprodi dari tabel users
        $kaprodi = User::where('role', 'kaprodi')->first();

        return view('mahasiswa.pengajuan.surat-pdf', compact(
            'pengajuan',
            'user',
            'kaprodi'
        ));
    }

    public function profil()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'mahasiswa', 403);

        return view('mahasiswa.profil', compact('user'));
    }
}
