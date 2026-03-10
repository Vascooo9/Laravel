<?php

namespace App\Http\Controllers;

use App\Models\PesertaLatihan;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peserta = PesertaLatihan::all();
        return view('Peserta.index', compact('peserta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'jurusan' => 'required|numeric|min:1',
            'gelombang' => 'required|numeric|min:1',
            'nama_lengkap' => 'required|numeric|min:1',
            'nik' => 'required|numeric|min:1',
            'kartu_keluarga' => 'required|numeric|min:1',
            'jenis_kelamin' => 'required|numeric|min:1',
            'tempat_lahir' => 'required|numeric|min:1',
            'tanggal_lahir' => 'required|numeric|min:1',
            'pendidikan_terakhir' => 'required|numeric|min:1',
            'nama_sekolah' => 'required|numeric|min:1',
            'kejuruan' => 'required|numeric|min:1',
            'nomor_hp' => 'required|numeric|min:1',
            'email' => 'required|numeric|min:1',
            'aktivitas_saat_ini' => 'required|numeric|min:1',
            'status' => 'required|numeric|min:1'
        ]);

        PesertaLatihan::create([
            'jurusan' => $request->jurusan,
            'gelombang' => $request->gelombang,
            'nama_lengkap' => $request->nama_lengkap,
            'nik' => $request->nik,
            'kartu_keluarga' => $request->kartu_keluarga,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'nama_sekolah' => $request->nama_sekolah,
            'kejuruan' => $request->kejuruan,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
            'aktivitas_saat_ini' => $request->aktivitas_saat_ini,
            'status' => $request->status,
        ]);
        

        return redirect()->route('pesertapelatihan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peserta = PesertaLatihan::find($id);
        return view('pesertapelatihan.edit', compact('peserta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peserta = PesertaLatihan::find($id);
        $request->validate([
            'jurusan' => 'required|numeric|min:1',
            'gelombang' => 'required|numeric|min:1',
            'nama_lengkap' => 'required|numeric|min:1',
            'nik' => 'required|numeric|min:1',
            'kartu_keluarga' => 'required|numeric|min:1',
            'jenis_kelamin' => 'required|numeric|min:1',
            'tempat_lahir' => 'required|numeric|min:1',
            'tanggal_lahir' => 'required|numeric|min:1',
            'pendidikan_terakhir' => 'required|numeric|min:1',
            'nama_sekolah' => 'required|numeric|min:1',
            'kejuruan' => 'required|numeric|min:1',
            'nomor_hp' => 'required|numeric|min:1',
            'email' => 'required|numeric|min:1',
            'aktivitas_saat_ini' => 'required|numeric|min:1',
            'status' => 'required|numeric|min:1'
        ]);

        return redirect()->route('pesertapelatihan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = PesertaLatihan::find($id);
        $peserta->delete();

        return redirect()->route('pesertapelatihan.index');
    }
}
