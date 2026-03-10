<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    function indexLpTabung() {
        return view('tabung.luaspermukaan-tabung');
    }

    function indexVlmTabung() {
        return view('tabung.volume-tabung');
    }

    function indexVlmKubus() {
        return view('kubus.volume-kubus');
    }

    function index() {
        return view('balok.lp_balok');
    }
    function store(Request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $operator = $request->operator;

        $hasil = 0;

        switch ($operator) {
            case '+':
                $hasil = $angka1 + $angka2;
                break;
            case '-':
                $hasil = $angka1 - $angka2;
                break;
            case '*':
                $hasil = $angka1 * $angka2;
                break;
            case '/':
                if ($angka2 == 0) {
                    return back()->with('error', "Tidak bisa dibagi 0!");
                }
                $hasil = $angka1 / $angka2;
                break;    
        }
        return view('perhitungan.index', compact('hasil'));
    }

    function storeLpKubus(Request $request) {
        //Luas = 6*Sisi^2
        $s = $request->sisi;
        $hasil = 6*$s*$s;

        return view('balok.lp_balok', compact('hasil'));
    }
    
    function storeVlmKubus(Request $request) {
        //Volume = sisi^3
        $si = $request->sisi;
        $hasil = $si*$si*$si;

        return view('kubus.volume-kubus', compact('hasil'));
    }

    function storeVlmTabung(Request $request) {
        //volume tabung = phi*r^2*t
        $phi = 3.14;
        $r = $request->jarijari;
        $t = $request->tinggi;
        $hasil = 3.14*$r*$r*$t;

        return view('tabung.volume-tabung', compact('hasil'));
    }

    function storeLpTabung(Request $request) {
        //Lp Tabung = 2*phi*r*(r+t)
        $phi = 3.14;
        $r = $request->jarijari;
        $t = $request->tinggi;

        $hasil = 2*$phi*$r*($r+$t);

        return view('tabung.luaspermukaan-tabung', compact('hasil'));
    }
}
