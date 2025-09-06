<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JuklakController extends Controller
{
    /**
     * Menampilkan halaman juklak pendampingan kebun model
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('juklak');
    }
}