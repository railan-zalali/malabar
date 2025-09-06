@extends('layouts.app')

@section('title', 'Kebun Rancabali - Strategic Action | PTPN')
@section('meta_description', 'Kebun Rancabali merupakan kebun model unggulan PTPN dengan produksi teh premium dan pengembangan agrowisata teh terintegrasi di Bandung, Jawa Barat.')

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
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Kebun Rancabali</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Hero Section -->
    <div class="relative rounded-lg overflow-hidden mb-12 h-96">
        <img src="/images/rancabali.jpg" alt="Kebun Rancabali" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-end p-8">
            <h1 class="text-4xl font-bold text-white mb-4">Kebun Rancabali</h1>
            <p class="text-xl text-white">Kebun teh premium di Bandung dengan pemandangan Situ Patenggang</p>
        </div>
    </div>

    <!-- Info Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Lokasi</h3>
            <p class="text-gray-600">Kecamatan Rancabali, Kabupaten Bandung, Jawa Barat</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Luas Area</h3>
            <p class="text-gray-600">1.550 hektar dengan ketinggian 1.300-1.900 mdpl</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Produksi</h3>
            <p class="text-gray-600">Teh hitam dan teh hijau premium dengan kapasitas 1.400 ton/tahun</p>
        </div>
    </div>

    <!-- About Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tentang Kebun Rancabali</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <p class="text-gray-600 mb-4">
                    Kebun Rancabali terletak di kawasan Bandung Selatan, Jawa Barat, dan merupakan salah satu kebun teh terbaik di Indonesia. Dengan ketinggian 1.300-1.900 meter di atas permukaan laut, kebun ini memiliki kondisi iklim dan tanah yang ideal untuk budidaya teh berkualitas premium.
                </p>
                <p class="text-gray-600 mb-4">
                    Didirikan pada masa kolonial Belanda, Kebun Rancabali telah mengalami transformasi menjadi kebun model yang menerapkan praktik pertanian berkelanjutan dan teknologi modern dalam budidaya dan pengolahan teh. Kebun ini juga dikenal dengan pemandangan alamnya yang spektakuler, dengan latar belakang Situ Patenggang dan perbukitan hijau yang membentang.
                </p>
                <p class="text-gray-600">
                    Sebagai salah satu kebun model PTPN, Kebun Rancabali terus melakukan inovasi dalam pengembangan varietas teh unggul dan produk turunan teh bernilai tambah tinggi. Selain itu, kebun ini juga telah mengembangkan sistem agrowisata teh terintegrasi yang menarik wisatawan domestik dan mancanegara.
                </p>
            </div>
            <div>
                <img src="/images/rancabali-landscape.jpg" alt="Pemandangan Kebun Rancabali" class="w-full h-auto rounded-lg shadow-md mb-4">
                <img src="/images/rancabali-processing.jpg" alt="Pengolahan Teh Rancabali" class="w-full h-auto rounded-lg shadow-md">
            </div>
        </div>
    </div>

    <!-- Keunggulan Section -->
    <div class="bg-green-50 rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Keunggulan Kebun Rancabali</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Teh Premium Kualitas Ekspor</h4>
                            <p class="text-gray-600">Menghasilkan teh hitam dan teh hijau premium yang telah diekspor ke berbagai negara seperti Jepang, Amerika Serikat, dan negara-negara Eropa.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Sertifikasi Internasional</h4>
                            <p class="text-gray-600">Memiliki sertifikasi Rainforest Alliance, UTZ, dan ISO 22000 yang menjamin kualitas dan keberlanjutan produksi.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Destinasi Wisata Populer</h4>
                            <p class="text-gray-600">Menjadi salah satu destinasi wisata teh paling populer di Jawa Barat dengan lebih dari 100.000 pengunjung per tahun.</p>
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
                            <p class="text-gray-600">Menggunakan teknologi pengolahan teh modern yang menjamin konsistensi kualitas dan efisiensi produksi.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Pemberdayaan Masyarakat</h4>
                            <p class="text-gray-600">Melibatkan masyarakat sekitar dalam pengembangan kebun dan agrowisata, menciptakan lapangan kerja dan meningkatkan kesejahteraan.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Konservasi Lingkungan</h4>
                            <p class="text-gray-600">Menerapkan praktik pertanian berkelanjutan dan konservasi lingkungan untuk menjaga ekosistem di kawasan Bandung Selatan.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Performance Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Performa Kebun Rancabali</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Produksi Teh</h3>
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
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Diversifikasi Produk Teh</h3>
                <p class="text-gray-600">Pengembangan berbagai varian produk teh premium dan produk turunan teh bernilai tambah tinggi seperti teh herbal, teh dalam kemasan siap minum, dan kosmetik berbahan dasar teh.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Wisata Teh Terintegrasi</h3>
                <p class="text-gray-600">Pengembangan wisata teh terintegrasi yang menggabungkan wisata alam, wisata edukasi, dan wisata kuliner dengan berbagai fasilitas pendukung seperti glamping dan outbound.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Riset dan Pengembangan</h3>
                <p class="text-gray-600">Kerjasama dengan institusi penelitian dan perguruan tinggi untuk pengembangan varietas teh unggul dan teknologi budidaya yang adaptif terhadap perubahan iklim.</p>
            </div>
        </div>
    </div>

    <!-- Location Map -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Lokasi Kebun Rancabali</h2>
        <div class="aspect-w-16 aspect-h-9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.1234567890123!2d107.3456!3d-7.1234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68f1f1f1f1f1f1%3A0x8a8a8a8a8a8a8a8a!2sRancabali%2C%20Bandung%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1625123456789!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" class="rounded-lg"></iframe>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-green-600 rounded-lg shadow-md p-8 mb-12 text-center">
        <h2 class="text-2xl font-bold text-white mb-4">Tertarik Mengunjungi Kebun Rancabali?</h2>
        <p class="text-white mb-6">Jadwalkan kunjungan Anda sekarang dan nikmati pengalaman wisata teh yang tak terlupakan</p>
        <a href="{{ route('kunjungan') }}" class="inline-block bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-gray-100 transition duration-300">Jadwalkan Kunjungan</a>
    </div>

    <!-- Gallery Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Galeri Kebun Rancabali</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-1.jpg" alt="Pemandangan Kebun Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-2.jpg" alt="Pemetik Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-3.jpg" alt="Pengolahan Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-4.jpg" alt="Produk Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-5.jpg" alt="Wisata Kebun Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-6.jpg" alt="Sunrise di Kebun Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-7.jpg" alt="Fasilitas Wisata Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
            </div>
            <div class="relative overflow-hidden rounded-lg aspect-w-1 aspect-h-1">
                <img src="/images/rancabali-gallery-8.jpg" alt="Kegiatan Edukasi Teh Rancabali" class="w-full h-full object-cover transform hover:scale-110 transition duration-500">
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
                    label: 'Produksi Teh (ton)',
                    data: [1100, 1200, 1250, 1320, 1400],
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
                    data: [85000, 95000, 70000, 105000, 120000],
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