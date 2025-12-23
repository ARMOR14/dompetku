<?php

namespace App\Http\Controllers;

class LaporanController extends Controller
{
    public function index()
    {
        // DATA STATIS (BOLEH SESUAI SOAL)
        $labels = ['Jan', 'Feb', 'Mar', 'Apr'];
        $data = [500000, 750000, 300000, 900000];

        return view('laporan', compact('labels', 'data'));
    }
}
