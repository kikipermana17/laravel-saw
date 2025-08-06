<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kinerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KinerjaController extends Controller
{
    public function index()
    {
        // Cek authorization
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $user = User::where('role', 'staf')->where('status_aktif', true)->get();
        $kinerja = Kinerja::with(['user', 'evaluator'])
            ->orderBy('tanggal_evaluasi', 'desc')
            ->paginate(10);

        return view('kinerja.index', compact('user', 'kinerja'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nilai_kinerja' => 'required|integer|between:1,100',
            'nilai_kerjasama' => 'required|integer|between:1,100',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_evaluasi' => 'required|date',
        ]);

        // Cek apakah sudah ada penilaian untuk user dan tanggal yang sama
        $existingKinerja = Kinerja::where('user_id', $request->user_id)
            ->whereDate('tanggal_evaluasi', $request->tanggal_evaluasi)
            ->first();

        if ($existingKinerja) {
            return redirect()->back()->withErrors([
                'error' => 'Penilaian untuk karyawan ini pada tanggal tersebut sudah ada. Silakan edit data yang sudah ada.'
            ])->withInput();
        }

        Kinerja::create([
            'user_id' => $request->user_id,
            'evaluator_id' => Auth::id(),
            'nilai_kinerja' => $request->nilai_kinerja,
            'nilai_kerjasama' => $request->nilai_kerjasama,
            'keterangan' => $request->keterangan,
            'tanggal_evaluasi' => $request->tanggal_evaluasi,
        ]);

        return redirect()->route('kinerja.index')
            ->with('success', 'Penilaian berhasil disimpan.');
    }

    public function update(Request $request, Kinerja $kinerja)
    {
        // Authorization check
        if (!Auth::user()->role == 'admin' && !Auth::user()->role == 'manager') {
            abort(403);
        }
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nilai_kinerja' => 'required|integer|between:1,100',
            'nilai_kerjasama' => 'required|integer|between:1,100',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_evaluasi' => 'required|date',
        ]);

        // Cek apakah ada penilaian lain untuk user dan tanggal yang sama (kecuali data yang sedang diedit)
        $existingKinerja = Kinerja::where('user_id', $request->user_id)
            ->whereDate('tanggal_evaluasi', $request->tanggal_evaluasi)
            ->where('id', '!=', $kinerja->id)
            ->first();

        if ($existingKinerja) {
            return redirect()->back()->withErrors([
                'error' => 'Penilaian untuk karyawan ini pada tanggal tersebut sudah ada.'
            ])->withInput();
        }

        $kinerja->update($request->all());

        return redirect()->route('kinerja.index')
            ->with('success', 'Penilaian berhasil diperbarui.');
    }

    public function show(Kinerja $kinerja)
    {
        // Authorization check
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403, 'Unauthorized action.');
        }

        $kinerja->load('user', 'evaluator');

        // Pergi ke id sebelumnya
        $previousId = Kinerja::where('id', '<', $kinerja->id)
            ->orderBy('id', 'desc')
            ->value('id');

        // Pergi ke id selanjutnya
        $nextId = Kinerja::where('id', '>', $kinerja->id)
            ->orderBy('id', 'asc')
            ->value('id');


        return view('kinerja.show', compact('kinerja', 'previousId', 'nextId'));
    }

    public function edit(Kinerja $kinerja)
    {
        // Authorization check
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $user = User::where('role', 'staf')->where('status_aktif', true)->get();
        return view('kinerja.edit', compact('kinerja', 'user'));
    }

    public function destroy(Kinerja $kinerja)
    {
        // Authorization check
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $kinerja->delete();

        return redirect()->route('kinerja.index')
            ->with('success', 'Penilaian berhasil dihapus.');
    }

    public function getKinerjaByMonth(Request $request)
    {
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $kinerjaData = Kinerja::with(['user', 'evaluator'])
            ->whereMonth('tanggal_evaluasi', $bulan)
            ->whereYear('tanggal_evaluasi', $tahun)
            ->get()
            ->groupBy('user_id');

        return response()->json([
            'success' => true,
            'data' => $kinerjaData
        ]);
    }

    public function checkKinerjaCompleteness(Request $request)
    {
        if (!Auth::user()->role == 'admin' || !Auth::user()->role == 'manager') {
            abort(403);
        }

        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $karyawanAktif = User::where('role', 'staf')
            ->where('status_aktif', true)
            ->get();

        $tanggalEvaluasi = sprintf('%04d-%02d-30', $tahun, $bulan);

        $karyawanTanpaKinerja = [];
        foreach ($karyawanAktif as $k) {
            $hasKinerja = Kinerja::where('user_id', $k->id)
                ->whereDate('tanggal_evaluasi', $tanggalEvaluasi)
                ->exists();
            
            if (!$hasKinerja) {
                $karyawanTanpaKinerja[] = [
                    'id' => $k->id,
                    'name' => $k->name,
                    'nip' => $k->nip
                ];
            }
        }

        return response()->json([
            'success' => true,
            'is_complete' => empty($karyawanTanpaKinerja),
            'missing_employees' => $karyawanTanpaKinerja,
            'total_employees' => $karyawanAktif->count(),
            'evaluated_employees' => $karyawanAktif->count() - count($karyawanTanpaKinerja)
        ]);
    }
}
