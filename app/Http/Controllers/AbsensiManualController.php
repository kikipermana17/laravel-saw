<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiManualController extends Controller
{
    public function index(Request $request)
    {
        // Filter periode
        $tahun = (int)($request->input('tahun') ?: now()->year);
        $bulan = (int)($request->input('bulan') ?: now()->month);

        $list = Absensi::with('user')
            ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
            ->orderBy('tanggal', 'desc')
            ->orderBy('user_id')
            ->get();

        $stafs = User::where('role', 'staf')->orderBy('name')->get();

        return view('absensi.manual.index', compact('list', 'stafs', 'bulan', 'tahun'));
    }

    public function create()
    {
        $stafs = User::where('role', 'staf')->orderBy('name')->get();
        return view('absensi.manual.create', compact('stafs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'      => ['required', 'exists:users,id'],
            'tanggal'      => ['required', 'date'],
            'waktu_masuk'  => ['nullable', 'date_format:H:i'],
            'waktu_keluar' => ['nullable', 'date_format:H:i'],
            'status'       => ['nullable', 'in:hadir,terlambat,alpa,izin'],
        ]);

        // Normalisasi format time ke H:i:s
        $masuk  = $request->waktu_masuk ? $request->waktu_masuk . ':00' : null;
        $keluar = $request->waktu_keluar ? $request->waktu_keluar . ':00' : null;

        // Upsert per (user_id,tanggal)
        $absensi = Absensi::firstOrNew([
            'user_id' => (int) $request->user_id,
            'tanggal' => Carbon::parse($request->tanggal)->toDateString(),
        ]);

        if ($masuk !== null)  $absensi->waktu_masuk  = $masuk;
        if ($keluar !== null) $absensi->waktu_keluar = $keluar;

        // Tentukan status
        $absensi->status = $this->decideStatus($masuk, $request->status);

        $absensi->save();

        return redirect()->route('absensi.manual.index', [
            'bulan' => (int) Carbon::parse($absensi->tanggal)->format('n'),
            'tahun' => (int) Carbon::parse($absensi->tanggal)->format('Y'),
        ])->with('success', 'Absensi manual berhasil disimpan.');
    }

    public function edit(Absensi $absensi)
    {
        $staf = $absensi->user;
        return view('absensi.manual.edit', compact('absensi', 'staf'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'waktu_masuk'  => ['nullable', 'date_format:H:i'],
            'waktu_keluar' => ['nullable', 'date_format:H:i'],
            'status'       => ['nullable', 'in:hadir,terlambat,alpa,izin'],
        ]);

        $masuk  = $request->waktu_masuk ? $request->waktu_masuk . ':00' : null;
        $keluar = $request->waktu_keluar ? $request->waktu_keluar . ':00' : null;

        if ($masuk !== null)  $absensi->waktu_masuk  = $masuk;
        if ($keluar !== null) $absensi->waktu_keluar = $keluar;

        // Jika memilih status, pakai itu; jika tidak, hitung otomatis dari waktu_masuk.
        $absensi->status = $this->decideStatus($masuk, $request->status ?? $absensi->status);

        $absensi->save();

        return redirect()->route('absensi.manual.index')->with('success', 'Absensi manual berhasil diperbarui.');
    }

    private function decideStatus(?string $waktuMasuk, ?string $statusInput): string
    {
        if ($statusInput && in_array($statusInput, ['hadir','terlambat','alpa','izin'], true)) {
            // jika memasukkan waktu_masuk; kalau ada, utamakan aturan otomatis hadir/terlambat
            if (!$waktuMasuk || in_array($statusInput, ['alpa','izin'], true)) {
                return $statusInput;
            }
        }

        // Otomatis dari waktu_masuk
        if ($waktuMasuk) {
            $cutoff = Carbon::createFromTime(8, 0, 0)->format('H:i:s');
            return ($waktuMasuk <= $cutoff) ? 'hadir' : 'terlambat';
        }

        // Default jika tidak ada apa-apa
        return 'alpa';
    }
}
