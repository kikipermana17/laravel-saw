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
        $user = User::where('role', 'staf')->get();
        $kinerja = Kinerja::with(['user', 'evaluator'])
            ->orderBy('tanggal_evaluasi', 'desc')
            ->paginate(10);

        return view('kinerja.index', compact('user', 'kinerja'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nilai_kinerja' => 'required|integer|between:1,100',
            'nilai_kerjasama' => 'required|integer|between:1,100',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_evaluasi' => 'required|date',
        ]);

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

        $user = User::where('role', 'staf')->get();
        return view('kinerja.edit', compact('kinerja', 'user'));
    }
}
