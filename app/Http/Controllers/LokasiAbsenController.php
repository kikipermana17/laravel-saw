<?php

namespace App\Http\Controllers;

use App\Models\LokasiAbsen;
use Illuminate\Http\Request;

class LokasiAbsenController extends Controller
{
    public function __construct()
    {
        // Pastikan hanya admin
        $this->middleware('role:admin');
    }

    public function index()
    {
        $items = LokasiAbsen::orderBy('aktif', 'desc')->orderBy('nama')->paginate(15);
        return view('lokasi_absen.index', compact('items'));
    }

    public function create()
    {
        return view('lokasi_absen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'deskripsi' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:10000',
            'aktif' => 'nullable|boolean',
        ]);

        $data['aktif'] = $request->boolean('aktif');
        LokasiAbsen::create($data);

        return redirect()->route('lokasi-absen.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(LokasiAbsen $lokasi_absen)
    {
        return view('lokasi_absen.edit', ['lokasi' => $lokasi_absen]);
    }

    public function update(Request $request, LokasiAbsen $lokasi_absen)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'deskripsi' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:10000',
            'aktif' => 'nullable|boolean',
        ]);

        $data['aktif'] = $request->boolean('aktif');
        $lokasi_absen->update($data);

        return redirect()->route('lokasi-absen.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(LokasiAbsen $lokasi_absen)
    {
        $lokasi_absen->delete();
        return redirect()->route('lokasi-absen.index')->with('success', 'Lokasi dihapus.');
    }
}
