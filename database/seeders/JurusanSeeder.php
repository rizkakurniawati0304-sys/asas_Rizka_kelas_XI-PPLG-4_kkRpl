<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        $mapels = MataPelajaran::all();
        return view('pengunjung.index', compact('gurus', 'mapels'));
    }

    public function dashboard()
    {
        $gurus = Guru::all();
        $mapels = MataPelajaran::all();
        return view('admin.dashboard', compact('gurus', 'mapels'));
    }

    public function storeMapel(Request $request)
    {
        $mapel = new MataPelajaran();
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->deskripsi = $request->deskripsi;
        $mapel->save();

        return redirect()->route('dashboard')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function updateMapel(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->deskripsi = $request->deskripsi;
        $mapel->save();

        return redirect()->route('dashboard')->with('success', 'Data mata pelajaran berhasil diperbarui!');
    }

    public function destroyMapel($id)
    {
        MataPelajaran::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Mata pelajaran berhasil dihapus!');
    }

    public function storeGuru(Request $request)
    {
        $guru = new Guru();
        $guru->nip = $request->nip ?? '-';
        $guru->nama_guru = $request->nama_guru;
        $guru->mata_pelajaran_id = $request->mata_pelajaran_id ?: MataPelajaran::first()?->id ?? 1;
        $guru->save();

        return redirect()->route('dashboard')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function updateGuru(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->nip = $request->nip ?? '-';
        $guru->nama_guru = $request->nama_guru;
        if ($request->mata_pelajaran_id) {
            $guru->mata_pelajaran_id = $request->mata_pelajaran_id;
        }
        $guru->save();

        return redirect()->route('dashboard')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroyGuru($id)
    {
        Guru::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Data guru berhasil dihapus!');
    }
}
