<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKriteriaRequest;
use App\Http\Requests\UpdateKriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('id')->get();
        $total    = (float)$kriteria->sum('bobot');

        return view('kriteria.index', compact('kriteria','total'));
    }

    public function create()
    {
        $total = (float) Kriteria::sum('bobot');
        if ($total >= 1.0 - 1e-9) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Total bobot sudah 1.0 (100%). Ubah bobot kriteria yang sudah ada terlebih dahulu sebelum menambah kriteria baru.');
        }
        return view('kriteria.create', compact('total'));
    }

    public function store(StoreKriteriaRequest $request)
    {
        Kriteria::create($request->only('nama','bobot','type'));
        return redirect()->route('kriteria.index')->with('success','Kriteria berhasil ditambahkan.');
    }

    public function show(Kriteria $kriteria)
    {
        return view('kriteria.show', compact('kriteria'));
    }

    public function edit(Kriteria $kriteria)
    {
        $totalTanpaIni = (float) Kriteria::where('id','!=',$kriteria->id)->sum('bobot');
        return view('kriteria.edit', compact('kriteria','totalTanpaIni'));
    }

    public function update(UpdateKriteriaRequest $request, Kriteria $kriteria)
    {
        $kriteria->update($request->only('nama','bobot','type'));
        return redirect()->route('kriteria.index')->with('success','Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}
