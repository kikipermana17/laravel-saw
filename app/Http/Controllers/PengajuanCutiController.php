<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\PengajuanCuti;
use Illuminate\Support\Facades\Auth;

class PengajuanCutiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengajuanCutis = [];

        if ($user->role == 'admin' || $user->role == 'manager') {
            $pengajuanCutis = PengajuanCuti::with(['user', 'disetujui'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $pengajuanCutis = PengajuanCuti::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('cuti.index', compact('pengajuanCutis'));
    }

    public function create()
    {
        return view('cuti.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'type' => 'required|in:cuti,izin,sakit',
            'alasan' => 'required|string|max:500',
        ]);

        // Cek overlap dengan cuti/izin/sakit yang sudah ada
        $existingCuti = PengajuanCuti::where('user_id', auth()->id())
            ->where('status', 'disetujui')
            ->where(function($query) use ($request) {
                $query->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                    ->orWhere(function($q) use ($request) {
                        $q->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                            ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                    });
            })
            ->exists();

        if ($existingCuti) {
            return back()->withInput()
                ->with('error', 'Anda sudah memiliki cuti/izin/sakit yang disetujui pada periode tersebut.');
        }

        PengajuanCuti::create([
            'user_id' => Auth::id(),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'type' => $request->type,
            'alasan' => $request->alasan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('cuti.index')
            ->with('success', 'Pengajuan cuti/izin berhasil dikirim.');
    }

    public function approve(Request $request, PengajuanCuti $pengajuanCuti)
    {
        if (!Auth::user()->role == 'manager') {
            abort(403, 'Unauthorized');
        }

        $pengajuanCuti->update([
            'status' => 'disetujui',
            'disetujui_oleh' => Auth::id(),
            'alasan_penolakan' => null,
        ]);

        // Buat/mengupdate record absensi untuk setiap hari dalam periode cuti/izin/sakit
        $this->createAbsensiForLeave($pengajuanCuti);

        // $date = Carbon::parse($pengajuanCuti->tanggal_mulai);
        // $tanggalSelesai = Carbon::parse($pengajuanCuti->tanggal_selesai);

        // while ($date <= $tanggalSelesai) {
        //     Absensi::updateOrCreate(
        //         [
        //             'user_id' => $pengajuanCuti->user_id,
        //             'tanggal' => Carbon::parse($date)->format('Y-m-d'),
        //         ],
        //         [
        //             'status' => $pengajuanCuti->type,
        //             'keterangan' => $pengajuanCuti->alasan
        //         ]
        //     );
            
        //     $date->addDay();
        // }

        return redirect()->back()
            ->with('success', 'Pengajuan telah disetujui dan data absensi diperbarui.');
    }

    public function reject(Request $request, PengajuanCuti $pengajuanCuti)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        if (!Auth::user()->role == 'manager') {
            abort(403);
        }

        $pengajuanCuti->update([
            'status' => 'ditolak',
            'disetujui_oleh' => Auth::id(),
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->back()
            ->with('success', 'Pengajuan telah ditolak.');
    }

    public function destroy(PengajuanCuti $pengajuanCuti)
    {
        if ($pengajuanCuti->user_id != Auth::id() && !Auth::user()->role == 'admin') {
            abort(403);
        }

        // jika pengajuan disetujui, hapus absensi
        if ($pengajuanCuti->status === 'disetujui') {
            $this->deleteAbsensiForLeave($pengajuanCuti);
        }

        $pengajuanCuti->delete();

        return redirect()->route('cuti.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function show($pengajuanCuti)
    {
        // Authorization check
        if (!Auth::user()->role == 'admin' && !Auth::user()->role == 'manager' && $pengajuanCuti->user_id != auth()->id()) {
            abort(403);
        }

        $pengajuanCuti = PengajuanCuti::with(['user', 'disetujui'])
        ->findOrFail($pengajuanCuti);

        return view('cuti.show', compact('pengajuanCuti'));
    }

    public function edit(PengajuanCuti $pengajuanCuti)
    {
        // hanya user yang membuat pengajuan yang bisa mengedit
        if ($pengajuanCuti->user_id != auth()->id() || $pengajuanCuti->status != 'menunggu') {
            abort(403);
        }

        return view('cuti.edit', compact('pengajuanCuti'));
    }

    public function update(Request $request, PengajuanCuti $pengajuanCuti)
    {
        // hanya user yang membuat pengajuan yang bisa mengedit
        if ($pengajuanCuti->user_id != auth()->id() || $pengajuanCuti->status != 'menunggu') {
            abort(403);
        }

        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'type' => 'required|in:cuti,izin,sakit',
            'alasan' => 'required|string|max:500',
        ]);

        $pengajuanCuti->update($request->all());

        return redirect()->route('cuti.index')
            ->with('success', 'Pengajuan berhasil diperbarui.');
    }

    private function createAbsensiForLeave(PengajuanCuti $pengajuanCuti)
    {
        $date = Carbon::parse($pengajuanCuti->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($pengajuanCuti->tanggal_selesai);

        while ($date <= $tanggalSelesai) {
            // Skip weekends (sabtu dan minggu) - opsional, copot jika tidak diperlukan
            if (!$date->isWeekend()) {
                Absensi::updateOrCreate(
                    [
                        'user_id' => $pengajuanCuti->user_id,
                        'tanggal' => $date->format('Y-m-d'),
                    ],
                    [
                        'waktu_masuk' => null,
                        'waktu_keluar' => null,
                        'status' => $pengajuanCuti->type,
                        'keterangan' => $pengajuanCuti->alasan,
                        'foto_masuk' => null,
                        'foto_keluar' => null,
                    ]
                );
            }
            
            $date->addDay();
        }
    }

    private function deleteAbsensiForLeave(PengajuanCuti $pengajuanCuti)
    {
        $date = Carbon::parse($pengajuanCuti->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($pengajuanCuti->tanggal_selesai);

        while ($date <= $tanggalSelesai) {
            Absensi::where('user_id', $pengajuanCuti->user_id)
                ->whereDate('tanggal', $date->format('Y-m-d'))
                ->where('status', $pengajuanCuti->type)
                ->whereNull('waktu_masuk')
                ->whereNull('waktu_keluar')
                ->delete();
            
            $date->addDay();
        }
    }

    public function cancel(PengajuanCuti $pengajuanCuti)
    {
        if (!Auth::user()->role == 'manager' && !Auth::user()->role == 'admin') {
            abort(403);
        }

        if ($pengajuanCuti->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Hanya pengajuan yang disetujui yang bisa dibatalkan.');
        }

        // cek jika cuti sudah dimulai
        if (Carbon::parse($pengajuanCuti->tanggal_mulai)->isPast()) {
            return redirect()->back()->with('error', 'Tidak dapat membatalkan cuti yang sudah dimulai.');
        }

        // menghapus data absensi
        $this->deleteAbsensiForLeave($pengajuanCuti);

        // update status ke dibatalkan
        $pengajuanCuti->update([
            'status' => 'dibatalkan',
        ]);

        return redirect()->back()
            ->with('success', 'Pengajuan cuti berhasil dibatalkan dan data absensi dihapus.');
    }
}
