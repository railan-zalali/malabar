@extends('layouts.app')

@section('title', 'Tentang Kebun Model - PTPN I')

@section('meta-description', 'Informasi lengkap tentang Kebun Model PTPN I, sejarah, visi, misi, dan perkembangannya')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h1 class="text-3xl font-bold text-green-800 mb-6">Tentang Kebun Model PTPN I</h1>
        
        <div class="mb-8">
            <img src="https://source.unsplash.com/random/1200x600/?tea,plantation,landscape" alt="Panorama Kebun Model" class="w-full h-80 object-cover rounded-lg shadow-md mb-4">
            <p class="text-sm text-gray-500 italic">Panorama Kebun Model PTPN I yang menunjukkan keindahan alam dan kebun teh yang terawat</p>
        </div>
        
        <div class="prose max-w-none text-gray-700">
            <p class="mb-4 text-lg">Kebun Model PTPN I merupakan kebun percontohan yang dikembangkan sebagai pusat keunggulan (center of excellence) dalam pengelolaan kebun teh di Indonesia. Kebun model ini dirancang untuk menjadi acuan dan standar dalam praktik budidaya, pengelolaan, dan pengolahan teh yang berkelanjutan dan berkualitas tinggi.</p>
            
            <h2 class="text-2xl font-bold text-green-700 mt-8 mb-4">Sejarah Kebun Model</h2>
            <p class="mb-4">Kebun Model PTPN I mulai dikembangkan pada tahun 2010 sebagai bagian dari inisiatif strategis perusahaan untuk meningkatkan produktivitas dan kualitas teh Indonesia. Berawal dari kebun percobaan seluas 50 hektar, kini Kebun Model telah berkembang menjadi beberapa unit kebun percontohan yang tersebar di berbagai lokasi strategis dengan kondisi agroklimat yang ideal untuk budidaya teh.</p>
            
            <div class="my-8 bg-green-50 p-6 rounded-lg border-l-4 border-green-600">
                <h3 class="text-xl font-bold text-green-800 mb-3">Visi Kebun Model</h3>
                <p class="italic">"Menjadi pusat keunggulan dalam pengembangan dan pengelolaan kebun teh yang berkelanjutan, produktif, dan berkualitas tinggi di Indonesia."</p>
            </div>
            
            <h2 class="text-2xl font-bold text-green-700 mt-8 mb-4">Tujuan Pengembangan</h2>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Mengembangkan dan menerapkan praktik terbaik dalam budidaya dan pengelolaan kebun teh</li>
                <li>Meningkatkan produktivitas dan kualitas teh Indonesia</li>
                <li>Menjadi pusat pembelajaran dan transfer pengetahuan bagi petani dan pengelola kebun teh</li>
                <li>Mengembangkan inovasi teknologi dalam budidaya dan pengolahan teh</li>
                <li>Menerapkan praktik pertanian berkelanjutan yang ramah lingkungan</li>
                <li>Meningkatkan kesejahteraan petani dan masyarakat sekitar kebun</li>
            </ul>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                <div>
                    <img src="https://source.unsplash.com/random/600x400/?tea,harvest" alt="Pemetikan Teh" class="w-full h-64 object-cover rounded-lg shadow-md">
                    <p class="text-sm text-gray-500 italic mt-2">Proses pemetikan teh dengan metode selektif untuk menjaga kualitas</p>
                </div>
                <div>
                    <img src="https://source.unsplash.com/random/600x400/?tea,processing" alt="Pengolahan Teh" class="w-full h-64 object-cover rounded-lg shadow-md">
                    <p class="text-sm text-gray-500 italic mt-2">Fasilitas pengolahan teh modern dengan standar kualitas tinggi</p>
                </div>
            </div>
            
            <h2 class="text-2xl font-bold text-green-700 mt-8 mb-4">Lokasi Kebun Model</h2>
            <p class="mb-4">PTPN I telah mengembangkan beberapa kebun model yang tersebar di lokasi-lokasi strategis dengan kondisi agroklimat yang ideal untuk budidaya teh. Setiap kebun model memiliki karakteristik dan fokus pengembangan yang berbeda, disesuaikan dengan kondisi lokal dan kebutuhan pengembangan.</p>
            
            <div class="overflow-x-auto my-6">
                <table class="min-w-full bg-white rounded-lg overflow-hidden">
                    <thead class="bg-green-700 text-white">
                        <tr>
                            <th class="py-3 px-4 text-left">Nama Kebun</th>
                            <th class="py-3 px-4 text-left">Lokasi</th>
                            <th class="py-3 px-4 text-left">Luas (Ha)</th>
                            <th class="py-3 px-4 text-left">Fokus Pengembangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">Kebun Malabar</td>
                            <td class="py-3 px-4">Jawa Barat</td>
                            <td class="py-3 px-4">250</td>
                            <td class="py-3 px-4">Teh premium dan praktik budidaya organik</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">Kebun Kaligua</td>
                            <td class="py-3 px-4">Jawa Tengah</td>
                            <td class="py-3 px-4">200</td>
                            <td class="py-3 px-4">Inovasi teknologi dan efisiensi produksi</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">Kebun Pagaralam</td>
                            <td class="py-3 px-4">Sumatera Selatan</td>
                            <td class="py-3 px-4">180</td>
                            <td class="py-3 px-4">Adaptasi varietas dan ketahanan terhadap perubahan iklim</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">Kebun Sedep</td>
                            <td class="py-3 px-4">Jawa Barat</td>
                            <td class="py-3 px-4">150</td>
                            <td class="py-3 px-4">Pengembangan teh spesialti dan diversifikasi produk</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">Kebun Rancabali</td>
                            <td class="py-3 px-4">Jawa Barat</td>
                            <td class="py-3 px-4">220</td>
                            <td class="py-3 px-4">Praktik pertanian berkelanjutan dan konservasi lingkungan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <h2 class="text-2xl font-bold text-green-700 mt-8 mb-4">Pencapaian dan Prestasi</h2>
            <p class="mb-4">Sejak dikembangkan, Kebun Model PTPN I telah mencapai berbagai prestasi dan pengakuan, di antaranya:</p>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Peningkatan produktivitas hingga 30% dibandingkan kebun konvensional</li>
                <li>Sertifikasi Rainforest Alliance untuk praktik pertanian berkelanjutan</li>
                <li>Pengembangan 5 varietas teh unggulan dengan karakteristik khas</li>
                <li>Penerapan sistem irigasi tetes yang menghemat penggunaan air hingga 40%</li>
                <li>Pengurangan penggunaan pestisida kimia hingga 60% melalui penerapan pengendalian hama terpadu</li>
                <li>Peningkatan kesejahteraan petani dengan pendapatan 25% lebih tinggi dari rata-rata nasional</li>
            </ul>
            
            <div class="my-8 bg-green-50 p-6 rounded-lg">
                <h3 class="text-xl font-bold text-green-800 mb-3">Timeline Perkembangan</h3>
                <div class="relative border-l-2 border-green-600 pl-8 ml-4 space-y-6">
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2010 - Inisiasi Kebun Model</h4>
                        <p>Dimulainya pengembangan kebun percobaan seluas 50 hektar sebagai cikal bakal Kebun Model</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">2</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2012 - Ekspansi Kebun Model</h4>
                        <p>Perluasan area kebun model dan penerapan teknologi budidaya terbaru</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2015 - Sertifikasi Internasional</h4>
                        <p>Perolehan sertifikasi Rainforest Alliance dan pengembangan pasar ekspor</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2018 - Pusat Penelitian dan Pengembangan</h4>
                        <p>Pembangunan fasilitas penelitian dan pengembangan terintegrasi</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">5</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2020 - Digitalisasi Kebun Model</h4>
                        <p>Penerapan teknologi digital dan IoT untuk pemantauan dan pengelolaan kebun</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-10 top-1 w-6 h-6 rounded-full bg-green-600 flex items-center justify-center">
                            <span class="text-white font-bold">6</span>
                        </div>
                        <h4 class="text-lg font-bold text-green-700">2023 - Pengembangan Kebun Model Terintegrasi</h4>
                        <p>Integrasi seluruh kebun model dalam sistem pengelolaan terpadu berbasis teknologi</p>
                    </div>
                </div>
            </div>
            
            <h2 class="text-2xl font-bold text-green-700 mt-8 mb-4">Program Pendampingan</h2>
            <p class="mb-4">Kebun Model PTPN I juga menjalankan program pendampingan bagi petani dan pengelola kebun teh lainnya. Program ini bertujuan untuk mentransfer pengetahuan dan teknologi yang telah dikembangkan di Kebun Model kepada petani dan pengelola kebun teh di seluruh Indonesia.</p>
            <p class="mb-4">Untuk informasi lebih lanjut tentang program pendampingan, silakan kunjungi halaman <a href="{{ route('juklak') }}" class="text-green-600 hover:text-green-800 font-medium">Juklak Pendampingan Kebun Model</a>.</p>
            
            <div class="mt-8 mb-4 flex justify-center">
                <a href="{{ route('kunjungan') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center transition duration-300">
                    <span>Jadwalkan Kunjungan ke Kebun Model</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection