@extends('layouts.app')

@section('title', 'Beranda - Kebun Model PTPN I')

@section('meta-description', 'Portal Kebun Model PTPN I - Pusat informasi dan pengelolaan kebun model percontohan PTPN I')

@section('content')
<div class="relative">
    <img src="{{ asset('storage/images/photo1.jpg') }}" alt="Kebun Model PTPN I" class="w-full h-[500px] object-cover rounded-lg bg-transparent">
    <div class="absolute inset-0 bg-gradient-to-r from-green-800/80 to-green-600/80 rounded-lg">
        <div class="max-w-5xl mx-auto h-full flex flex-col justify-center px-4 md:px-8 text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Kebun Model PTPN I</h1>
            <p class="text-xl md:text-2xl mb-8">Pusat pengembangan dan percontohan kebun teh berkualitas tinggi</p>
            <p class="text-lg mb-8">Kebun Model PTPN I merupakan kebun percontohan yang dikembangkan untuk menjadi acuan dalam pengelolaan kebun teh yang berkelanjutan, produktif, dan berkualitas tinggi. Dengan menerapkan teknologi dan praktik terbaik, kebun model ini menjadi pusat pembelajaran dan pengembangan untuk meningkatkan produktivitas dan kualitas teh Indonesia.</p>
            <a href="{{ route('tentang') }}" class="bg-white text-green-800 hover:bg-green-100 font-bold py-3 px-6 rounded-full inline-flex items-center transition duration-300 w-fit">
                <span>Jelajahi Kebun Model</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto mb-12">
    <h2 class="text-3xl font-bold text-green-800 mb-8 text-center">Kebun Model Unggulan</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <img src="{{asset('storage/images/photo1.jpg')}}" alt="Kebun Teh" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-green-800 mb-2">Kebun Malabar</h3>
                <p class="text-gray-700 mb-4">Kebun teh dengan kualitas premium dan pemandangan alam yang menakjubkan di ketinggian ideal.</p>
                <a href="{{ route('strategic.malabar') }}" class="text-green-700 hover:text-green-900 font-medium inline-flex items-center">
                    <span>Lihat Detail</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <img src="{{asset('storage/images/photo1.jpg')}}" alt="Panen Teh" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-green-800 mb-2">Kebun Kaligua</h3>
                <p class="text-gray-700 mb-4">Kebun dengan teknologi inovasi terbaru dan sistem pengelolaan yang efisien untuk hasil optimal.</p>
                <a href="{{ route('strategic.kaligua') }}" class="text-green-700 hover:text-green-900 font-medium inline-flex items-center">
                    <span>Lihat Detail</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <img src="{{asset('storage/images/photo1.jpg')}}" alt="Pengolahan Teh" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-green-800 mb-2">Kebun Rancabali</h3>
                <p class="text-gray-700 mb-4">Kebun dengan fokus pada keberlanjutan dan praktik ramah lingkungan untuk teh organik berkualitas.</p>
                <a href="{{ route('strategic.rancabali') }}" class="text-green-700 hover:text-green-900 font-medium inline-flex items-center">
                    <span>Lihat Detail</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto mb-12 bg-green-50 rounded-lg p-8 shadow-inner">
    <div class="flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mb-6 md:mb-0 md:pr-8">
            <h2 class="text-3xl font-bold text-green-800 mb-4">Kunjungi Kebun Model Kami</h2>
            <p class="text-gray-700 mb-6">Jadwalkan kunjungan dinas atau kunjungan edukasi ke kebun model kami untuk melihat langsung praktik terbaik dalam pengelolaan kebun teh.</p>
            <a href="{{ route('kunjungan') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center transition duration-300">
                <span>Jadwalkan Kunjungan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
        <div class="md:w-1/2">
            <img src="{{asset('storage/images/photo1.jpg')}}" alt="Kunjungan Kebun" class="rounded-lg shadow-md w-full h-64 object-cover">
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto mb-12">
    <h2 class="text-3xl font-bold text-green-800 mb-8 text-center">Statistik Performa</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
            <h3 class="text-xl font-bold text-green-800 mb-4">Performa On Farm</h3>
            <p class="text-gray-700 mb-4">Pantau metrik performa on-farm seperti hasil panen, kesehatan tanah, dan efisiensi produksi.</p>
            <a href="{{ route('dashboard.onfarm') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded inline-flex items-center transition duration-300">
                <span>Lihat Dashboard</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
            <h3 class="text-xl font-bold text-green-800 mb-4">Performa Off Farm</h3>
            <p class="text-gray-700 mb-4">Analisis metrik performa off-farm seperti penjualan, logistik, dan efisiensi rantai pasok.</p>
            <a href="{{ route('dashboard.offfarm') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded inline-flex items-center transition duration-300">
                <span>Lihat Dashboard</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</div>
@endsection