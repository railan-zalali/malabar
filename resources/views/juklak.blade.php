@extends('layouts.app')

@section('title', 'Juklak Pendampingan Kebun Model - PTPN I')

@section('meta-description', 'Petunjuk pelaksanaan pendampingan kebun model PTPN I, panduan dan prosedur standar untuk pengembangan kebun model')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Beranda
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-green-600 ml-1 md:ml-2 font-medium">Juklak Pendampingan</span>
                </div>
            </li>
        </ol>
    </nav>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="relative">
            <img src="https://source.unsplash.com/random/1200x400/?tea,training,agriculture" alt="Pendampingan Kebun Model" class="w-full h-64 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end">
                <div class="p-6 text-white">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Juklak Pendampingan Kebun Model</h1>
                    <p class="text-lg">Petunjuk pelaksanaan dan panduan standar untuk pengembangan kebun model</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="prose max-w-none text-gray-700">
                <div class="bg-green-50 p-6 rounded-lg mb-8">
                    <h2 class="text-2xl font-bold text-green-800 mb-4">Tentang Juklak Pendampingan</h2>
                    <p>Juklak Pendampingan Kebun Model merupakan panduan komprehensif yang berisi petunjuk teknis dan prosedur standar dalam pengembangan dan pengelolaan kebun model. Dokumen ini disusun berdasarkan pengalaman dan praktik terbaik yang telah diterapkan di kebun-kebun model PTPN I.</p>
                    <p class="mt-3">Juklak ini ditujukan bagi pengelola kebun, pendamping lapangan, dan semua pihak yang terlibat dalam pengembangan kebun model. Dengan mengikuti panduan ini, diharapkan proses pengembangan kebun model dapat berjalan secara sistematis, efektif, dan menghasilkan kebun model yang produktif dan berkelanjutan.</p>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Dokumen Juklak</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300 p-5">
                        <div class="flex items-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Juklak Umum Pendampingan Kebun Model</h3>
                                <p class="text-sm text-gray-500">PDF • 2.5 MB • Diperbarui: Jan 2023</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Panduan umum yang berisi prinsip-prinsip dasar, tujuan, dan kerangka kerja pendampingan kebun model.</p>
                        <a href="#" class="bg-green-700 hover:bg-green-800 text-white font-medium py-2 px-4 rounded inline-flex items-center transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh Dokumen</span>
                        </a>
                    </div>
                    
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300 p-5">
                        <div class="flex items-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">SOP Budidaya Teh Premium</h3>
                                <p class="text-sm text-gray-500">PDF • 3.8 MB • Diperbarui: Mar 2023</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Prosedur operasional standar untuk budidaya teh premium, mulai dari pembibitan hingga panen dan pasca panen.</p>
                        <a href="#" class="bg-green-700 hover:bg-green-800 text-white font-medium py-2 px-4 rounded inline-flex items-center transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh Dokumen</span>
                        </a>
                    </div>
                    
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300 p-5">
                        <div class="flex items-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Panduan Praktik Pertanian Organik</h3>
                                <p class="text-sm text-gray-500">PDF • 4.2 MB • Diperbarui: Apr 2023</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Panduan lengkap tentang praktik pertanian organik, termasuk pembuatan pupuk organik dan pengendalian hama terpadu.</p>
                        <a href="#" class="bg-green-700 hover:bg-green-800 text-white font-medium py-2 px-4 rounded inline-flex items-center transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh Dokumen</span>
                        </a>
                    </div>
                    
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-300 p-5">
                        <div class="flex items-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Manual Pengolahan Teh Premium</h3>
                                <p class="text-sm text-gray-500">PDF • 5.1 MB • Diperbarui: Jun 2023</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Panduan teknis tentang proses pengolahan teh premium, termasuk pelayuan, penggulungan, oksidasi, dan pengeringan.</p>
                        <a href="#" class="bg-green-700 hover:bg-green-800 text-white font-medium py-2 px-4 rounded inline-flex items-center transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh Dokumen</span>
                        </a>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Tahapan Pendampingan</h2>
                
                <div class="relative border-l-2 border-green-600 pl-8 ml-4 space-y-10 mb-8">
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Persiapan dan Perencanaan</h3>
                        <p>Tahap awal yang meliputi identifikasi lokasi, analisis kondisi awal, dan penyusunan rencana pengembangan kebun model. Pada tahap ini juga dilakukan sosialisasi dan koordinasi dengan semua pihak yang terlibat.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: 1-2 bulan</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Rencana Kerja</span>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">2</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Pengembangan Infrastruktur</h3>
                        <p>Pembangunan dan pengembangan infrastruktur yang diperlukan untuk kebun model, seperti sistem irigasi, jalan kebun, dan fasilitas pengolahan. Pada tahap ini juga dilakukan persiapan lahan dan penanaman.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: 3-6 bulan</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Laporan Kemajuan</span>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Implementasi Praktik Budidaya</h3>
                        <p>Penerapan praktik budidaya terbaik sesuai dengan SOP yang telah ditetapkan. Pada tahap ini dilakukan pelatihan dan pendampingan intensif kepada petani dan pengelola kebun.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: 6-12 bulan</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Laporan Implementasi</span>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Monitoring dan Evaluasi</h3>
                        <p>Pemantauan dan evaluasi secara berkala terhadap perkembangan kebun model. Pada tahap ini dilakukan pengukuran indikator kinerja dan identifikasi area yang perlu ditingkatkan.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: Berkelanjutan</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Laporan Evaluasi</span>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">5</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Pengembangan Kapasitas</h3>
                        <p>Peningkatan kapasitas petani dan pengelola kebun melalui pelatihan, studi banding, dan transfer pengetahuan. Pada tahap ini juga dilakukan pengembangan kelembagaan petani.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: Berkelanjutan</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Modul Pelatihan</span>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">6</span>
                        </div>
                        <h3 class="text-xl font-bold text-green-700 mb-2">Replikasi dan Scaling Up</h3>
                        <p>Penyebarluasan praktik terbaik dan replikasi model ke kebun-kebun lain. Pada tahap ini dilakukan dokumentasi dan diseminasi pengalaman dan pembelajaran.</p>
                        <div class="mt-3 flex space-x-2">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Durasi: Setelah 2-3 tahun</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Dokumen: Panduan Replikasi</span>
                        </div>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Formulir dan Template</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Form Analisis Kondisi Awal</span>
                    </a>
                    
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Template Rencana Kerja</span>
                    </a>
                    
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Form Monitoring Bulanan</span>
                    </a>
                    
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Template Laporan Kemajuan</span>
                    </a>
                    
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Form Evaluasi Kinerja</span>
                    </a>
                    
                    <a href="#" class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Checklist Implementasi SOP</span>
                    </a>
                </div>
                
                <div class="bg-green-50 p-6 rounded-lg mb-8">
                    <h2 class="text-2xl font-bold text-green-800 mb-4">Kontak Pendampingan</h2>
                    <p class="mb-4">Untuk informasi lebih lanjut tentang program pendampingan kebun model, silakan hubungi tim pendampingan kami:</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h3 class="text-lg font-bold text-green-700 mb-2">Kantor Pusat</h3>
                            <p class="mb-1"><strong>Alamat:</strong> Jl. Kebun Model No. 123, Jakarta</p>
                            <p class="mb-1"><strong>Telepon:</strong> (021) 1234-5678</p>
                            <p class="mb-1"><strong>Email:</strong> pendampingan@ptpn1.co.id</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h3 class="text-lg font-bold text-green-700 mb-2">Koordinator Lapangan</h3>
                            <p class="mb-1"><strong>Nama:</strong> Ir. Budi Santoso</p>
                            <p class="mb-1"><strong>Telepon:</strong> 0812-3456-7890</p>
                            <p class="mb-1"><strong>Email:</strong> budi.santoso@ptpn1.co.id</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center">
                    <a href="{{ route('kunjungan') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center transition duration-300">
                        <span>Jadwalkan Konsultasi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection