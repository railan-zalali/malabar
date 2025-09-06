@extends('layouts.app')

@section('title', 'Kebun Malabar - Strategic Action PTPN I')

@section('meta-description', 'Informasi lengkap tentang Kebun Malabar, salah satu kebun model unggulan PTPN I dengan fokus pada teh premium dan praktik budidaya organik')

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
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-gray-400 ml-1 md:ml-2">Strategic Action</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-green-600 ml-1 md:ml-2 font-medium">Kebun Malabar</span>
                </div>
            </li>
        </ol>
    </nav>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="relative">
            <img src="{{asset('storage/images/photo1.jpg')}}" alt="Kebun Malabar" class="w-full h-80 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end">
                <div class="p-6 text-white">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Kebun Malabar</h1>
                    <p class="text-lg">Kebun model unggulan dengan fokus pada teh premium dan praktik budidaya organik</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-lg font-bold text-green-800 mb-2">Lokasi</h3>
                    <p>Jawa Barat, Indonesia</p>
                    <p>Ketinggian: 1.200 - 1.500 mdpl</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-lg font-bold text-green-800 mb-2">Luas Area</h3>
                    <p>250 Hektar</p>
                    <p>70% Area Produktif</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-lg font-bold text-green-800 mb-2">Produksi</h3>
                    <p>2.500 ton/tahun</p>
                    <p>Fokus: Teh Premium & Organik</p>
                </div>
            </div>
            
            <div class="prose max-w-none text-gray-700">
                <h2 class="text-2xl font-bold text-green-700 mb-4">Tentang Kebun Malabar</h2>
                <p>Kebun Malabar merupakan salah satu kebun model unggulan PTPN I yang terletak di kawasan pegunungan Jawa Barat. Dengan ketinggian ideal antara 1.200 hingga 1.500 meter di atas permukaan laut, kebun ini memiliki kondisi agroklimat yang sangat cocok untuk budidaya teh premium.</p>
                
                <p>Didirikan pada tahun 1910 oleh pemerintah kolonial Belanda, Kebun Malabar telah mengalami transformasi signifikan menjadi kebun model yang menerapkan praktik pertanian modern dan berkelanjutan. Sejak ditetapkan sebagai kebun model pada tahun 2010, Kebun Malabar telah menjadi pusat pengembangan teh premium dan praktik budidaya organik.</p>
                
                <div class="my-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <img src="{{asset('storage/images/photo1.jpg')}}" alt="Area Perkebunan Malabar" class="rounded-lg shadow-md">
                        <img src="{{asset('storage/images/photo1.jpg')}}" alt="Pengolahan Teh Malabar" class="rounded-lg shadow-md">
                    </div>
                    <p class="text-sm text-gray-500 italic mt-2 text-center">Pemandangan kebun teh dan fasilitas pengolahan di Kebun Malabar</p>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Keunggulan Kebun Malabar</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-6">
                    <div class="bg-white p-4 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Praktik Budidaya Organik</h3>
                        <p>Kebun Malabar menerapkan praktik budidaya organik dengan menghindari penggunaan pestisida dan pupuk kimia. Sebagai gantinya, kebun ini menggunakan pupuk organik dan metode pengendalian hama terpadu yang ramah lingkungan.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Varietas Teh Premium</h3>
                        <p>Kebun ini mengembangkan beberapa varietas teh premium dengan karakteristik rasa dan aroma yang khas. Varietas unggulan seperti Malabar Gold dan Malabar Silver telah mendapatkan pengakuan dari pasar domestik dan internasional.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Teknologi Pengolahan Modern</h3>
                        <p>Dilengkapi dengan fasilitas pengolahan modern yang memenuhi standar internasional, Kebun Malabar mampu menghasilkan teh dengan kualitas konsisten dan memenuhi persyaratan pasar global.</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow border-t-4 border-green-600">
                        <h3 class="text-xl font-bold text-green-800 mb-3">Sertifikasi Internasional</h3>
                        <p>Kebun Malabar telah memperoleh berbagai sertifikasi internasional seperti Rainforest Alliance, Organic Certification, dan UTZ, yang menjamin praktik pertanian berkelanjutan dan produk berkualitas tinggi.</p>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Performa dan Pencapaian</h2>
                
                <div class="overflow-x-auto my-6">
                    <table class="min-w-full bg-white rounded-lg overflow-hidden">
                        <thead class="bg-green-700 text-white">
                            <tr>
                                <th class="py-3 px-4 text-left">Indikator</th>
                                <th class="py-3 px-4 text-left">2020</th>
                                <th class="py-3 px-4 text-left">2021</th>
                                <th class="py-3 px-4 text-left">2022</th>
                                <th class="py-3 px-4 text-left">2023</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">Produksi (ton)</td>
                                <td class="py-3 px-4">2,100</td>
                                <td class="py-3 px-4">2,250</td>
                                <td class="py-3 px-4">2,380</td>
                                <td class="py-3 px-4">2,500</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">Produktivitas (ton/ha)</td>
                                <td class="py-3 px-4">12.3</td>
                                <td class="py-3 px-4">13.2</td>
                                <td class="py-3 px-4">14.0</td>
                                <td class="py-3 px-4">14.7</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">Kualitas (% Grade Premium)</td>
                                <td class="py-3 px-4">65%</td>
                                <td class="py-3 px-4">68%</td>
                                <td class="py-3 px-4">72%</td>
                                <td class="py-3 px-4">75%</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">Area Organik (ha)</td>
                                <td class="py-3 px-4">120</td>
                                <td class="py-3 px-4">150</td>
                                <td class="py-3 px-4">180</td>
                                <td class="py-3 px-4">200</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">Efisiensi Air (%)</td>
                                <td class="py-3 px-4">20%</td>
                                <td class="py-3 px-4">25%</td>
                                <td class="py-3 px-4">30%</td>
                                <td class="py-3 px-4">35%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Program Unggulan</h2>
                
                <div class="space-y-4 my-6">
                    <div class="bg-green-50 p-5 rounded-lg">
                        <h3 class="text-xl font-bold text-green-800 mb-2">1. Pengembangan Teh Organik Premium</h3>
                        <p>Program pengembangan teh organik premium yang berfokus pada kualitas dan keberlanjutan. Program ini mencakup seleksi varietas unggul, praktik budidaya organik, dan pengolahan khusus untuk menghasilkan teh dengan karakteristik rasa dan aroma yang khas.</p>
                    </div>
                    
                    <div class="bg-green-50 p-5 rounded-lg">
                        <h3 class="text-xl font-bold text-green-800 mb-2">2. Konservasi Tanah dan Air</h3>
                        <p>Program konservasi tanah dan air yang bertujuan untuk menjaga kesuburan tanah dan ketersediaan air. Program ini mencakup pembuatan teras, penanaman pohon pelindung, dan sistem irigasi tetes yang efisien.</p>
                    </div>
                    
                    <div class="bg-green-50 p-5 rounded-lg">
                        <h3 class="text-xl font-bold text-green-800 mb-2">3. Pemberdayaan Petani dan Masyarakat</h3>
                        <p>Program pemberdayaan petani dan masyarakat sekitar kebun melalui pelatihan, pendampingan, dan pemberian akses terhadap teknologi dan pasar. Program ini bertujuan untuk meningkatkan kesejahteraan petani dan masyarakat sekitar kebun.</p>
                    </div>
                    
                    <div class="bg-green-50 p-5 rounded-lg">
                        <h3 class="text-xl font-bold text-green-800 mb-2">4. Penelitian dan Pengembangan</h3>
                        <p>Program penelitian dan pengembangan yang berfokus pada peningkatan produktivitas dan kualitas teh. Program ini mencakup pengembangan varietas unggul, teknologi budidaya, dan metode pengolahan yang inovatif.</p>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Peta Lokasi</h2>
                
                <div class="my-6 bg-gray-100 rounded-lg overflow-hidden h-[450px] w-full">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7277.131283044644!2d107.57899168262841!3d-7.229464227379585!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6897480de13ef3%3A0x57b366cbc0f31e51!2sKebun%20Teh%20Malabar!5e1!3m2!1sen!2sid!4v1757141580689!5m2!1sen!2sid"
                        class="w-full h-full"
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div class="my-8 bg-green-50 p-6 rounded-lg">
                    <h2 class="text-2xl font-bold text-green-700 mb-4">Kunjungi Kebun Malabar</h2>
                    <p class="mb-4">Kebun Malabar terbuka untuk kunjungan edukasi dan wisata. Anda dapat menjadwalkan kunjungan untuk melihat langsung proses budidaya dan pengolahan teh premium di Kebun Malabar.</p>
                    <div class="flex justify-center mt-4">
                        <a href="{{ route('kunjungan') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg inline-flex items-center transition duration-300">
                            <span>Jadwalkan Kunjungan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-green-700 mb-4">Galeri Kebun Malabar</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 my-6">
                    <img src="{{asset('storage/images/photo1.jpg')}}" alt="Kebun Teh Malabar" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="{{asset('storage/images/photo1.jpg')}}" alt="Panen Teh Malabar" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="{{asset('storage/images/photo1.jpg')}}" alt="Pengolahan Teh Malabar" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <img src="{{asset('storage/images/photo1.jpg')}}" alt="Produk Teh Malabar" class="rounded-lg shadow-md hover:shadow-lg transition duration-300">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection