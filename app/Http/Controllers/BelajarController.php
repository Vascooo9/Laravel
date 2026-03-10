<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BelajarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexBelajar()
    {
        return view('belajar');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createSiswa()
    {
        return view('tambah-siswa');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeSiswa(Request $request)
    {
        $name = $request->nama;
        $nilai = $request->nilai;

        $status = $nilai >= 75 ? 'Lulus' : 'Tidak Lulus';

        return "Siswa $name dengan nilai $nilai dinyatakan $status";
    }

    /**
     * Display the specified resource.
     */
    public function getSiswa()
    {
        $title = "Data Siswa";
        $siswa = [
            [
                'nama' => 'Bambang Pamungkas',
                'nilai' => 100,
            ],
            [
                'nama' => 'Klein',
                'nilai' => 100,
            ],
            [
                'nama' => 'Jamal',
                'nilai' => 20,
            ]
            ];
        return view('siswa', compact('title', 'siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
