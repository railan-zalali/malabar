@extends('layouts.app')

@section('title', 'Kebun Pagaralam - Strategic Action | PTPN')
@section('meta_description', 'Kebun Pagaralam merupakan kebun model unggulan PTPN dengan produksi kopi arabika dan robusta premium serta pengembangan agrowisata kopi terintegrasi.')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-green-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Beranda
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <a href="#" class="ml-1 text-sm font-medium text-gray-700 hover:text-green-600 md:ml-2">Strategic Action</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Kebun Pagaralam</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Hero Section -->
    <div class="relative rounded-lg overflow-hidden mb-12 h-96">
        <img src="/images/pagaralam.jpg" alt="Kebun Pagaralam" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-end p-8">
            <h1 class="text-4xl font-bold text-white mb-4">Kebun Pagaralam</h1>
            <p class="text-xl text-white">Kebun kopi premium di kaki Gunung Dempo dengan cita rasa khas</p>
        </div>
    </div>

    <!-- Info Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Lokasi</h3>
            <p class="text-gray-600">Kota Pagaralam, Provinsi Sumatera Selatan</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Luas Area</h3>
            <p class="text-gray-600">1.650 hektar dengan ketinggian 900-1.500 mdpl</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Produksi</h3>
            <p class="text-gray-600">Kopi arabika dan robusta premium dengan kapasitas 800 ton/tahun</p>
        </div>
    </div>

    <!-- About Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tentang Kebun Pagaralam</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <p class="text-gray-600 mb-4">
                    Kebun Pagaralam terletak di kaki Gunung Dempo, Sumatera Selatan, dan merupakan salah satu kebun kopi terbaik di Indonesia. Dengan ketinggian 900-1.500 meter di atas permukaan laut, kebun ini memiliki kondisi iklim dan tanah yang ideal untuk budidaya kopi arabika dan robusta berkualitas premium.
                </p>
                <p class="text-gray-600 mb-4">
                    Didirikan pada masa kolonial Belanda, Kebun Pagaralam telah mengalami transformasi menjadi kebun model yang menerapkan praktik pertanian berkelanjutan dan teknologi modern dalam budidaya dan pengolahan kopi. Kebun ini juga telah mengembangkan sistem agrowisata kopi terintegrasi yang menarik wisatawan domestik dan mancanegara.
                </p>
                <p class="text-gray-600">
                    Sebagai salah satu kebun model PTPN, Kebun Pagaralam terus melakukan inovasi dalam pengembangan varietas kopi unggul dan produk turunan kopi bernilai tambah tinggi. Kopi dari Kebun Pagaralam memiliki cita rasa khas dengan notes karamel, cokelat, dan buah-buahan yang telah diakui oleh para penikmat kopi di dalam dan luar negeri.
                </p>
            </div>
            <div>
                <img src="/images/pagaralam-landscape.jpg" alt="Pemandangan Kebun Pagaralam" class="w-full h-auto rounded-lg shadow-md mb-4">
                <img src="/images/pagaralam-processing.jpg" alt="Pengolahan Kopi Pagaralam" class="w-full h-auto rounded-lg shadow-md">
            </div>
        </div>
    </div>

    <!-- Keunggulan Section -->
    <div class="bg-green-50 rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Keunggulan Kebun Pagaralam</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Kopi Specialty Grade</h4>
                            <p class="text-gray-600">Menghasilkan kopi arabika specialty grade dengan skor cupping di atas 85 yang telah diekspor ke berbagai negara seperti Jepang, Amerika Serikat, dan negara-negara Eropa.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Sertifikasi Internasional</h4>
                            <p class="text-gray-600">Memiliki sertifikasi Rainforest Alliance, UTZ, dan Fairtrade yang menjamin kualitas, keberlanjutan, dan keadilan dalam rantai pasok kopi.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Agrowisata Kopi</h4>
                            <p class="text-gray-600">Mengembangkan konsep agrowisata kopi terintegrasi dengan fasilitas penginapan, kafe, dan berbagai aktivitas wisata berbasis kopi.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Teknologi Pengolahan Modern</h4>
                            <p class="text-gray-600">Menggunakan teknologi pengolahan kopi modern seperti metode honey process, natural process, dan wet hulling yang menghasilkan profil rasa kopi yang unik.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Pemberdayaan Petani</h4>
                            <p class="text-gray-600">Melibatkan petani kopi lokal dalam program kemitraan yang memberikan pelatihan, pendampingan, dan akses pasar untuk meningkatkan kualitas dan nilai jual kopi mereka.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Konservasi Lingkungan</h4>
                            <p class="text-gray-600">Menerapkan praktik pertanian berkelanjutan dan konservasi lingkungan untuk menjaga ekosistem di sekitar Gunung Dempo, termasuk program pengelolaan limbah kopi menjadi pupuk organik.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Performance Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Performa Kebun Pagaralam</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Produksi Kopi</h3>
                <div class="bg-gray-100 p-4 rounded-lg">
                    <canvas id="productionChart" width="400" height="300"></canvas>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Kunjungan Wisata</h3>
                <div class="bg-gray-100 p-4 rounded-lg">
                    <canvas id="visitorChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Unggulan Section -->
    <div class="bg-green-50 rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Program Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zm1 14a1 1 0 100-2 1 1 0 000 2zm5-1.757l4.9-4.9a2 2 0 000-2.828L13.485 5.1a2 2 0 00-2.828 0L10 5.757v8.486zM16 18H9.071l6-6H16a2 2 0 012 2v2a2 2 0 01-2 2z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Diversifikasi Produk Kopi</h3>
                <p class="text-gray-600">Pengembangan berbagai varian produk kopi premium dan produk turunan kopi bernilai tambah tinggi seperti kopi instan premium, kopi kapsul, dan produk makanan berbahan dasar kopi.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Eduwisata Kopi</h3>
                <p class="text-gray-600">Program wisata edukasi yang memperkenalkan proses budidaya dan pengolahan kopi dari hulu ke hilir, termasuk workshop roasting, brewing, dan cupping untuk pengunjung.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Riset dan Pengembangan</h3>
                <p class="text-gray-600">Kerjasama dengan institusi penelitian dan perguruan tinggi untuk pengembangan varietas kopi unggul dan teknologi budidaya yang adaptif terhadap perubahan iklim.</p>
            </div>
        </div>
    </div>

    <!-- Location Map -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Lokasi Kebun Pagaralam</h2>
        <div class="aspect-w-16 aspect-h-9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.1234567890123!2d103.2345!3d-4.0123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e38b7a7a7a7a7a7%3A0x8a8a8a8a8a8a8a8a!2sPagaralam%2C%20South%20Sumatra!5e0!3m2!1sen!2sid!4v1625123456789!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" class="rounded-lg"></iframe>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-green-600 rounded-lg shadow-md p-8 mb-12 text-center">
        <h2 class="text-2xl font-bold text-white mb-4">Tertarik Mengunjungi Kebun Pagaralam?</h2>
        <p class="text-white mb-6">Jadwalkan kunjungan Anda sekarang dan nikmati pengalaman wisata kopi yang tak terlupakan</p>
        <a href="{{ route('kunjungan') }}" class="inline-block bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-gray-100 transition duration-300">Jadwalkan Kunjungan</a>
    </div>

    <!-- Gallery Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Galeri Kebun Pagaralam</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-1.jpg" alt="Pemandangan Kebun Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-2.jpg" alt="Pemetik Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-3.jpg" alt="Pengolahan Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-4.jpg" alt="Produk Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-5.jpg" alt="Wisata Kebun Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-6.jpg" alt="Sunrise di Kebun Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-7.jpg" alt="Fasilitas Wisata Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/pagaralam-gallery-8.jpg" alt="Kegiatan Edukasi Kopi Pagaralam" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Production Chart
        const productionCtx = document.getElementById('productionChart').getContext('2d');
        const productionChart = new Chart(productionCtx, {
            type: 'bar',
            data: {
                labels: ['2018', '2019', '2020', '2021', '2022'],
                datasets: [{
                    label: 'Produksi Kopi (ton)',
                    data: [650, 700, 720, 760, 800],
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Visitor Chart
        const visitorCtx = document.getElementById('visitorChart').getContext('2d');
        const visitorChart = new Chart(visitorCtx, {
            type: 'line',
            data: {
                labels: ['2018', '2019', '2020', '2021', '2022'],
                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: [35000, 42000, 30000, 48000, 65000],
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection