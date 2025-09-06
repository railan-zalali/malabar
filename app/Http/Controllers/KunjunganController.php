<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    /**
     * Menampilkan halaman kunjungan dinas
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('kunjungan');
    }
}