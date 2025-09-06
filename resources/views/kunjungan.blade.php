@extends('layouts.app')

@section('title', 'Kunjungan Dinas - Kebun Model PTPN I')

@section('meta-description', 'Jadwalkan kunjungan dinas ke kebun model PTPN I, informasi jadwal kunjungan dan formulir pendaftaran')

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
                    <span class="text-green-600 ml-1 md:ml-2 font-medium">Kunjungan Dinas</span>
                </div>
            </li>
        </ol>
    </nav>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="relative">
            <img src="https://source.unsplash.com/random/1200x400/?tea,visit,tour" alt="Kunjungan Kebun Model" class="w-full h-64 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end">
                <div class="p-6 text-white">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Kunjungan Dinas</h1>
                    <p class="text-lg">Jadwalkan kunjungan ke kebun model PTPN I</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="prose max-w-none text-gray-700">
                <div class="bg-green-50 p-6 rounded-lg mb-8">
                    <h2 class="text-2xl font-bold text-green-800 mb-4">Tentang Kunjungan Dinas</h2>
                    <p>PTPN I membuka kesempatan bagi instansi pemerintah, lembaga pendidikan, organisasi pertanian, dan pihak-pihak lain yang berkepentingan untuk melakukan kunjungan dinas ke kebun model. Kunjungan ini bertujuan untuk memberikan wawasan dan pengalaman langsung tentang praktik terbaik dalam pengelolaan kebun teh yang berkelanjutan dan produktif.</p>
                    <p class="mt-3">Melalui kunjungan dinas, pengunjung dapat melihat langsung implementasi teknologi dan inovasi dalam budidaya dan pengolahan teh, serta berdiskusi dengan para ahli dan praktisi di lapangan. Kunjungan ini juga dapat menjadi sarana untuk menjalin kerja sama dan pertukaran pengetahuan antara PTPN I dengan berbagai pihak.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-green-700 mb-4">Jadwal Kunjungan</h2>
                        
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                            <div class="bg-green-700 text-white px-4 py-3">
                                <h3 class="text-lg font-bold">Agustus 2023</h3>
                            </div>
                            <div class="divide-y divide-gray-200">
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">10 Agustus 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Malabar</p>
                                        </div>
                                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Penuh</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">15 Agustus 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Kaligua</p>
                                        </div>
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Terbatas</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">22 Agustus 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Rancabali</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">28 Agustus 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Sedep</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mt-6">
                            <div class="bg-green-700 text-white px-4 py-3">
                                <h3 class="text-lg font-bold">September 2023</h3>
                            </div>
                            <div class="divide-y divide-gray-200">
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">5 September 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Malabar</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">12 September 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Pagaralam</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">19 September 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Kaligua</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                                <div class="p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-800">26 September 2023</p>
                                            <p class="text-sm text-gray-600">Kebun Rancabali</p>
                                        </div>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h2 class="text-2xl font-bold text-green-700 mb-4">Formulir Pendaftaran</h2>
                        
                        <form class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                            <div class="mb-4">
                                <label for="institution" class="block text-sm font-medium text-gray-700 mb-1">Nama Instansi/Lembaga</label>
                                <input type="text" id="institution" name="institution" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan nama instansi/lembaga">
                            </div>
                            
                            <div class="mb-4">
                                <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-1">Nama Kontak Person</label>
                                <input type="text" id="contact_person" name="contact_person" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan nama kontak person">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan email">
                                </div>
                                
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="tel" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan nomor telepon">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="visit_location" class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kunjungan</label>
                                <select id="visit_location" name="visit_location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="">Pilih lokasi kunjungan</option>
                                    <option value="malabar">Kebun Malabar</option>
                                    <option value="kaligua">Kebun Kaligua</option>
                                    <option value="pagaralam">Kebun Pagaralam</option>
                                    <option value="sedep">Kebun Sedep</option>
                                    <option value="rancabali">Kebun Rancabali</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="visit_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kunjungan</label>
                                <input type="date" id="visit_date" name="visit_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                            
                            <div class="mb-4">
                                <label for="participants" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Peserta</label>
                                <input type="number" id="participants" name="participants" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan jumlah peserta">
                            </div>
                            
                            <div class="mb-4">
                                <label for="purpose" class="block text-sm font-medium text-gray-700 mb-1">Tujuan Kunjungan</label>
                                <textarea id="purpose" name="purpose" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Jelaskan tujuan kunjungan"></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                                <textarea id="notes" name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan catatan tambahan (opsional)"></textarea>
                            </div>
                            
                            <div class="flex items-center mb-4">
                                <input type="checkbox" id="terms" name="terms" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                <label for="terms" class="ml-2 block text-sm text-gray-700">Saya menyetujui syarat dan ketentuan kunjungan</label>
                            </div>
                            
                            <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-md transition duration-300">Kirim Pendaftaran</button>
                        </form>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Informasi Kunjungan</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-5 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Jenis Kunjungan</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Kunjungan Edukasi</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Kunjungan Studi Banding</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Kunjungan Penelitian</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Kunjungan Kerja Sama</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="bg-white p-5 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Waktu Kunjungan</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Senin - Jumat: 08.00 - 16.00 WIB</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Sabtu: 08.00 - 12.00 WIB</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Minggu & Hari Libur: Tutup</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Pendaftaran minimal 7 hari sebelum kunjungan</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="bg-white p-5 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Ketentuan Kunjungan</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Minimal 5 orang, maksimal 50 orang per kunjungan</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Wajib membawa surat pengantar dari instansi</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Mengikuti protokol keselamatan dan kesehatan</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Konfirmasi kunjungan 1 hari sebelumnya</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="bg-green-50 p-6 rounded-lg mb-8">
                    <h2 class="text-2xl font-bold text-green-800 mb-4">Kontak Informasi</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h3 class="text-lg font-bold text-green-700 mb-2">Bagian Kunjungan</h3>
                            <p class="mb-1"><strong>Telepon:</strong> (021) 1234-5678 ext. 123</p>
                            <p class="mb-1"><strong>Email:</strong> kunjungan@ptpn1.co.id</p>
                            <p class="mb-1"><strong>WhatsApp:</strong> 0812-3456-7890</p>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <h3 class="text-lg font-bold text-green-700 mb-2">Jam Layanan</h3>
                            <p class="mb-1"><strong>Senin - Jumat:</strong> 08.00 - 16.00 WIB</p>
                            <p class="mb-1"><strong>Sabtu:</strong> 08.00 - 12.00 WIB</p>
                            <p class="mb-1"><strong>Minggu & Hari Libur:</strong> Tutup</p>
                        </div>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Galeri Kunjungan</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <img src="https://source.unsplash.com/random/300x300/?tea,visit" alt="Kunjungan Kebun Model" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://source.unsplash.com/random/300x300/?tea,tour" alt="Tur Kebun Model" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://source.unsplash.com/random/300x300/?tea,education" alt="Edukasi Kebun Model" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://source.unsplash.com/random/300x300/?tea,training" alt="Pelatihan Kebun Model" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                    <h2 class="text-2xl font-bold text-green-700 mb-4">Testimoni Pengunjung</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">DS</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Dr. Siti Aminah</h4>
                                    <p class="text-sm text-gray-600">Universitas Pertanian Indonesia</p>
                                </div>
                            </div>
                            <p class="italic text-gray-700">"Kunjungan ke Kebun Model PTPN I sangat bermanfaat bagi mahasiswa kami. Mereka mendapatkan pengalaman langsung tentang praktik pertanian berkelanjutan dan teknologi modern dalam budidaya teh."</p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-3">
                                <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">HS</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">H. Suryanto</h4>
                                    <p class="text-sm text-gray-600">Dinas Pertanian Kabupaten Bandung</p>
                                </div>
                            </div>
                            <p class="italic text-gray-700">"Program kunjungan dinas yang sangat terorganisir dengan baik. Tim PTPN I sangat informatif dan profesional dalam memberikan penjelasan tentang pengelolaan kebun model."</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center">
                    <a href="#" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Hubungi Kami untuk Informasi Lebih Lanjut</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection