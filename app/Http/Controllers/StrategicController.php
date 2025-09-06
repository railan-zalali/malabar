<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StrategicController extends Controller
{
    /**
     * Menampilkan halaman Kebun Malabar
     *
     * @return \Illuminate\View\View
     */
    public function malabar()
    {
        return view('strategic.malabar');
    }

    /**
     * Menampilkan halaman Kebun Kaligua
     *
     * @return \Illuminate\View\View
     */
    public function kaligua()
    {
        return view('strategic.kaligua');
    }

    /**
     * Menampilkan halaman Kebun Pagaralam
     *
     * @return \Illuminate\View\View
     */
    public function pagaralam()
    {
        return view('strategic.pagaralam');
    }

    /**
     * Menampilkan halaman Kebun Sedep
     *
     * @return \Illuminate\View\View
     */
    public function sedep()
    {
        return view('strategic.sedep');
    }

    /**
     * Menampilkan halaman Kebun Rancabali
     *
     * @return \Illuminate\View\View
     */
    public function rancabali()
    {
        return view('strategic.rancabali');
    }
}