<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Absensi;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PengajuanCuti;
use App\Services\LuxandApiService;
use App\Http\Controllers\Controller;
use App\Services\LokasiAbsenService;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class AbsensiApiController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'foto'      => 'required',                          // data:image/jpeg;base64,...
            'tipe'      => 'required|in:masuk,keluar',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'akurasi'   => 'nullable|numeric|min:0',
        ]);

        // 1) Cuti aktif
        $cutiAktif = PengajuanCuti::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', Carbon::today())
            ->whereDate('tanggal_selesai', '>=', Carbon::today())
            ->first();

        if ($cutiAktif) {
            return response()->json([
                'success' => false,
                'message' => "Anda sedang dalam masa {$cutiAktif->jenis} (\"{$cutiAktif->keterangan}\")."
            ], 422);
        }

        // 2) Geofence
        /** @var LokasiAbsenService $lokasiService */
        $lokasiService = app(LokasiAbsenService::class);
        $cek = $lokasiService->cekDiDalamZona((float)$request->latitude, (float)$request->longitude);
        if (!$cek['boleh']) {
            return response()->json([
                'success' => false,
                'message' => $cek['pesan'] ?? 'Di luar zona absen.'
            ], 422);
        }

        // 3) Wajah terdaftar
        if (!$user->luxand_uuid) {
            return response()->json(['success' => false, 'message' => 'Wajah Anda belum terdaftar.'], 422);
        }

        // 4) Simpan foto base64 ke file
        $imageData = $request->input('foto');
        if (strpos($imageData, 'data:image') !== 0) {
            return response()->json(['success' => false, 'message' => 'Format foto tidak sesuai.'], 422);
        }

        $base64image = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
        Storage::makeDirectory('public/absensi');
        $filename = 'absensi_' . $user->id . '_' . time() . '_' . Str::random(5) . '.jpg';
        $filepath = storage_path('app/public/absensi/' . $filename);
        file_put_contents($filepath, base64_decode($base64image));

        // 5) Cek cocok (asli → flip → rot 90/270 → shrink + varian)
        /** @var LuxandApiService $luxand */
        $luxand   = app(LuxandApiService::class);
        $uuidUser = (string) $user->luxand_uuid;
        $try      = $this->recognizeOrRetry($luxand, $filepath, $uuidUser);

        if (!$try['ok']) {
            @unlink($filepath);
            return response()->json([
                'success' => false,
                'message' => 'Wajah tidak cocok / gagal dikenali.'
            ], 422);
        }

        $finalPath = $try['path'];
        $namaFoto  = basename($finalPath); // sesuai migrasi: kolom 'foto_masuk' / 'foto_keluar'

        // 6) Simpan ke tabel absensis (status masuk: hadir/terlambat jam 08:00)
        $today   = Carbon::today()->toDateString();
        $nowTime = Carbon::now()->toTimeString();

        $absensi = Absensi::firstOrCreate(
            ['user_id' => $user->id, 'tanggal' => $today],
            ['waktu_masuk' => null, 'waktu_keluar' => null, 'status' => 'alpa']
        );

        if ($request->tipe === 'masuk') {
            if ($absensi->waktu_masuk) { @unlink($finalPath); return response()->json(['success'=>false,'message'=>'Anda sudah absen masuk hari ini.'],422); }

            $batas = Carbon::createFromTime(8, 0, 0);
            $waktuMasuk = Carbon::now();
            $status = $waktuMasuk->gt($batas) ? 'terlambat' : 'hadir';

            $absensi->update([
                'waktu_masuk' => $nowTime,
                'status'      => $status,
                'foto_masuk'  => $namaFoto,
            ]);

            $pesan = $status === 'terlambat' ? 'Absensi masuk berhasil. Anda terlambat.' : 'Absensi masuk berhasil.';
        } else {
            if (!$absensi->waktu_masuk) { @unlink($finalPath); return response()->json(['success'=>false,'message'=>'Anda belum melakukan absensi masuk.'],422); }
            if ($absensi->waktu_keluar) { @unlink($finalPath); return response()->json(['success'=>false,'message'=>'Anda sudah absen pulang hari ini.'],422); }

            $absensi->update([
                'waktu_keluar' => $nowTime,
                'foto_keluar'  => $namaFoto,
            ]);

            $pesan = 'Absensi keluar berhasil.';
        }

        return response()->json(['success'=>true,'message'=>$pesan,'data'=>$absensi]);
    }

    // Endpoint debug pengenalan saja (tanpa simpan)
    public function recognize(Request $request)
    {
        $user = $request->user();
        $request->validate(['foto' => 'required']);
        if (!$user->luxand_uuid) return response()->json(['success'=>false,'message'=>'Wajah Anda belum terdaftar.'],422);

        $imageData = $request->input('foto');
        if (strpos($imageData, 'data:image') !== 0) return response()->json(['success'=>false,'message'=>'Format foto tidak sesuai.'],422);

        Storage::makeDirectory('public/absensi');
        $filename = 'recognize_' . $user->id . '_' . time() . '_' . Str::random(5) . '.jpg';
        $filepath = storage_path('app/public/absensi/' . $filename);
        file_put_contents($filepath, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $imageData)));

        /** @var LuxandApiService $luxand */
        $luxand   = app(LuxandApiService::class);
        $uuidUser = (string) $user->luxand_uuid;
        $try      = $this->recognizeOrRetry($luxand, $filepath, $uuidUser);

        if (!$try['ok']) { @unlink($filepath); return response()->json(['success'=>false,'message'=>'Wajah tidak cocok / gagal dikenali.'],422); }
        @unlink($try['path']);
        return response()->json(['success'=>true,'message'=>'Wajah cocok.']);
    }

    /**
     * Strategy:
     *  - asli → flip(H) → rot(90) → rot(270)
     *  - jika file > ~1.2MB → shrink(≤720px) + varian di atas
     * Return: ['ok'=>bool, 'path'=>string]
     */
    private function recognizeOrRetry(LuxandApiService $luxand, string $path, string $uuidUser): array
    {
        if ($this->matchUser($luxand->kenaliWajah($path), $uuidUser)) return ['ok'=>true,'path'=>$path];

        $mirror = $this->flipHorizontal($path);
        if (is_file($mirror) && $this->matchUser($luxand->kenaliWajah($mirror), $uuidUser)) return ['ok'=>true,'path'=>$mirror];

        $r90 = $this->rotateJpeg($path, 90);
        if (is_file($r90) && $this->matchUser($luxand->kenaliWajah($r90), $uuidUser)) return ['ok'=>true,'path'=>$r90];

        $r270 = $this->rotateJpeg($path, 270);
        if (is_file($r270) && $this->matchUser($luxand->kenaliWajah($r270), $uuidUser)) return ['ok'=>true,'path'=>$r270];

        if (@filesize($path) > 1200 * 1024) {
            $small = $this->shrinkJpeg($path, 720, 78);
            if (is_file($small) && $this->matchUser($luxand->kenaliWajah($small), $uuidUser)) return ['ok'=>true,'path'=>$small];

            $smallFlip = $this->flipHorizontal($small);
            if (is_file($smallFlip) && $this->matchUser($luxand->kenaliWajah($smallFlip), $uuidUser)) return ['ok'=>true,'path'=>$smallFlip];

            $smallR90 = $this->rotateJpeg($small, 90);
            if (is_file($smallR90) && $this->matchUser($luxand->kenaliWajah($smallR90), $uuidUser)) return ['ok'=>true,'path'=>$smallR90];

            $smallR270 = $this->rotateJpeg($small, 270);
            if (is_file($smallR270) && $this->matchUser($luxand->kenaliWajah($smallR270), $uuidUser)) return ['ok'=>true,'path'=>$smallR270];
        }

        return ['ok'=>false,'path'=>$path];
    }

    /** Cek apakah hasil Luxand (array kandidat) berisi uuid user dengan skor ≥ threshold */
    private function matchUser($hasil, string $uuidUser): bool
    {
        if (!$hasil) return false;
        $min = (float) env('LUXAND_MIN_SCORE', 0.85); // web kamu pakai 0.85

        // hasil bisa array kandidat langsung, atau ada keys lain — iterasikan yang bisa diiterasi
        $list = is_array($hasil) ? $hasil : [];
        // Jika bentuknya { "candidates": [...] }
        if (isset($hasil['candidates']) && is_array($hasil['candidates'])) {
            $list = $hasil['candidates'];
        }

        foreach ($list as $face) {
            $uuid   = $face['uuid'] ?? $face['id'] ?? $face['person_id'] ?? null;
            $score  = $face['probability'] ?? $face['confidence'] ?? $face['similarity'] ?? $face['score'] ?? null;
            $scoreF = is_numeric($score) ? (float)$score : null;

            if ($uuid && $uuid === $uuidUser && $scoreF !== null && $scoreF >= $min) {
                return true;
            }
        }
        return false;
    }

    /** ==== Util gambar (Intervention Image v3, driver GD) ==== */

    private function img(): ImageManager
    {
        static $m = null;
        if (!$m) $m = new ImageManager(new Driver());
        return $m;
    }

    private function flipHorizontal(string $src): string
    {
        $dst = preg_replace('/\.jpg$/i', '_flip.jpg', $src);
        try {
            $this->img()->read($src)->flip('h')->save($dst, quality: 80);
            return is_file($dst) ? $dst : $src;
        } catch (\Throwable $e) { return $src; }
    }

    private function rotateJpeg(string $src, int $deg): string
    {
        $dst = preg_replace('/\.jpg$/i', "_rot{$deg}.jpg", $src);
        try {
            $this->img()->read($src)->rotate($deg)->save($dst, quality: 80);
            return is_file($dst) ? $dst : $src;
        } catch (\Throwable $e) { return $src; }
    }

    private function shrinkJpeg(string $src, int $maxWidth = 720, int $quality = 78): string
    {
        $dst = preg_replace('/\.jpg$/i', '_small.jpg', $src);
        try {
            $im = $this->img()->read($src);
            if ($im->width() > $maxWidth) $im = $im->scaleDown(width: $maxWidth);
            $im->save($dst, quality: $quality);
            return is_file($dst) ? $dst : $src;
        } catch (\Throwable $e) { return $src; }
    }
}
