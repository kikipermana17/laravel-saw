<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kinerja;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\LuxandApiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    protected $luxandService;

    public function __construct(LuxandApiService $luxandService)
    {
        $this->middleware('auth');
        $this->luxandService = $luxandService;
    }

    public function index()
    {
        $this->authorize('viewAny', User::class);

        $karyawanList = User::whereIn('role', ['staf', 'manager'])
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('karyawan.index', compact('karyawanList'));
    }

    public function create()
    {
        $this->authorize('create', User::class);
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,manager,staf',
            'nip' => 'required|string|unique:users',
            'jabatan' => 'nullable|string|max:255',
            'departemen' => 'nullable|string|max:255',
            'foto_wajah' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        Storage::disk('public')->makeDirectory('wajah');

        // Simpan foto wajah
        $foto = $request->file('foto_wajah');
        $namaFoto = 'wajah_' . time() . '.' . $foto->getClientOriginalExtension();
        $pathFoto = $foto->storeAs('public/wajah', $namaFoto);
        $fullPath = storage_path('app/' . $pathFoto);

        // Daftarkan wajah ke Luxand
        $hasilDaftar = $this->luxandService->daftarkanWajah($request->name, $fullPath);

        if (!$hasilDaftar || !isset($hasilDaftar['uuid'])) {
            Storage::delete($pathFoto);
            return redirect()->back()->withErrors([
                'error' => 'Gagal mendaftarkan wajah. Pastikan foto jelas dan hanya ada satu wajah.'
            ])->withInput();
        }

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'luxand_uuid' => $hasilDaftar['uuid'],
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'departemen' => $request->departemen,
            'foto' => $namaFoto,
        ]);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(User $karyawan)
    {
        // $karyawan = User::findOrFail($id);
        // $this->authorize('view', $karyawan);

        // return view('karyawan.show', compact('karyawan'));

        // Only admin can view employee details
        if (!Auth::user()->role == 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Calculate attendance stats
        $kehadiran = Absensi::where('user_id', $karyawan->id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Get latest performance scores
        $kinerja = Kinerja::where('user_id', $karyawan->id)
            ->orderBy('tanggal_evaluasi', 'desc')
            ->limit(3)
            ->get();

        return view('karyawan.show', compact('karyawan', 'kehadiran', 'kinerja'));
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        $this->authorize('update', $karyawan);

        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);
        $this->authorize('update', $karyawan);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,manager,staf',
            'nip' => 'required|string|unique:users,nip,' . $id,
            'jabatan' => 'nullable|string|max:255',
            'departemen' => 'nullable|string|max:255',
            'foto_wajah' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $dataUpdate = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'departemen' => $request->departemen,
        ];

        // Update password jika diisi
        if ($request->password) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        // Update foto wajah jika ada
        if ($request->hasFile('foto_wajah')) {
            Storage::disk('public')->makeDirectory('wajah');

            $foto = $request->file('foto_wajah');
            $namaFoto = 'wajah_' . time() . '.' . $foto->getClientOriginalExtension();
            $pathFoto = $foto->storeAs('public/wajah', $namaFoto);
            $fullPath = storage_path('app/' . $pathFoto);

            // Hapus wajah lama dari Luxand
            if ($karyawan->luxand_uuid) {
                $this->luxandService->hapusWajah($karyawan->luxand_uuid);
            }

            // Daftarkan wajah baru
            $hasilDaftar = $this->luxandService->daftarkanWajah($request->name, $fullPath);

            if ($hasilDaftar && isset($hasilDaftar['uuid'])) {
                $dataUpdate['luxand_uuid'] = $hasilDaftar['uuid'];
                $dataUpdate['foto']        = $namaFoto;

                // hapus foto lama di storage jika ada
                if (!empty($karyawan->foto) && Storage::disk('public')->exists('wajah/'.$karyawan->foto)) {
                    Storage::disk('public')->delete('wajah/'.$karyawan->foto);
                }
            } else {
                Storage::delete($pathFoto);
                return redirect()->back()->withErrors([
                    'error' => 'Gagal memperbarui wajah.'
                ])->withInput();
            }
        } else {
            // Update nama di Luxand jika nama berubah
            if ($karyawan->name !== $request->name && $karyawan->luxand_uuid) {
                $this->luxandService->updateNamaWajah($karyawan->luxand_uuid, $request->name);
            }
        }

        $karyawan->update($dataUpdate);

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $karyawan = User::findOrFail($id);
        $this->authorize('delete', $karyawan);

        // Hapus wajah dari Luxand
        if ($karyawan->luxand_uuid) {
            $this->luxandService->hapusWajah($karyawan->luxand_uuid);
        }

        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }

    public function nonaktifkan($id)
    {
        $karyawan = User::findOrFail($id);
        $this->authorize('update', $karyawan);

        $karyawan->update(['status_aktif' => false]);

        return redirect()->back()
            ->with('success', 'Karyawan berhasil dinonaktifkan.');
    }

    public function aktifkan($id)
    {
        $karyawan = User::findOrFail($id);
        $this->authorize('update', $karyawan);

        $karyawan->update(['status_aktif' => true]);

        return redirect()->back()
            ->with('success', 'Karyawan berhasil diaktifkan.');
    }

    public function toggleStatus($id)
    {
        $karyawan = User::findOrFail($id);

        // Hanya admin yang bisa mengubah status
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $karyawan->status_aktif = !$karyawan->status_aktif;
        $karyawan->save();

        return response()->json([
            'success' => true,
            'status' => $karyawan->status_aktif ? 'Aktif' : 'Nonaktif'
        ]);
    }
}
