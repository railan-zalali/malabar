<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard on farm performance
     *
     * @return \Illuminate\View\View
     */
    public function onfarm()
    {
        // Data dummy untuk chart
        $data = [
            'labels' => ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
            'datasets' => [
                [
                    'label' => 'Produksi (ton)',
                    'data' => [65, 59, 80, 81, 56, 55],
                    'backgroundColor' => '#2d6a4f'
                ],
                [
                    'label' => 'Target (ton)',
                    'data' => [70, 65, 75, 80, 60, 60],
                    'backgroundColor' => '#40916c'
                ]
            ]
        ];
        
        return view('dashboard.onfarm', compact('data'));
    }

    /**
     * Menampilkan dashboard off farm performance
     *
     * @return \Illuminate\View\View
     */
    public function offfarm()
    {
        // Data dummy untuk chart
        $data = [
            'labels' => ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
            'datasets' => [
                [
                    'label' => 'Penjualan (juta Rp)',
                    'data' => [120, 110, 130, 140, 125, 135],
                    'backgroundColor' => '#2d6a4f'
                ],
                [
                    'label' => 'Biaya Logistik (juta Rp)',
                    'data' => [40, 35, 45, 50, 42, 48],
                    'backgroundColor' => '#40916c'
                ]
            ]
        ];
        
        return view('dashboard.offfarm', compact('data'));
    }
}