<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangController extends Controller
{
    /**
     * Menampilkan halaman tentang kebun model
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('tentang');
    }
}