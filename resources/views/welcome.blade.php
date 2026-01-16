<x-layout>
    <div class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-white overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-20 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-blue-500 blur-3xl mix-blend-screen"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-indigo-500 blur-3xl mix-blend-screen"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 text-center z-10">
            <div class="inline-flex items-center justify-center p-3 mb-6 bg-white/10 rounded-full backdrop-blur-sm border border-white/20 animate-fade-in-down">
                <i class="fas fa-building text-blue-300 mr-2"></i>
                <span class="text-sm font-medium tracking-wider uppercase text-blue-100">PT Lestari Mahadibya</span>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                Sistem Maintenance & <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-cyan-200">
                    Building Management
                </span>
            </h1>
            
            <p class="mt-4 max-w-2xl mx-auto text-xl text-blue-100/90 font-light mb-10">
                Mewujudkan ekosistem kota mandiri yang terintegrasi melalui pengelolaan fasilitas yang profesional, inovatif, dan berkelanjutan.
            </p>

            @guest
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" 
                       class="px-8 py-4 bg-white text-blue-900 rounded-full font-bold text-lg shadow-lg hover:bg-blue-50 transform hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login ke Portal
                    </a>
                </div>
            @else
                <div class="flex justify-center">
                    @can('isAdmin')
                        <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 bg-blue-500 text-white rounded-full font-bold shadow-lg hover:bg-blue-600 transition">Ke Dashboard Admin</a>
                    @endcan
                    @can('isTechnician')
                        <a href="{{ route('technician.dashboard') }}" class="px-8 py-4 bg-blue-500 text-white rounded-full font-bold shadow-lg hover:bg-blue-600 transition">Ke Dashboard Teknisi</a>
                    @endcan
                    @can('isTenant')
                        <a href="{{ route('tenant.dashboard') }}" class="px-8 py-4 bg-green-500 text-white rounded-full font-bold shadow-lg hover:bg-green-600 transition">Ke Dashboard Tenant</a>
                    @endcan
                </div>
            @endguest
        </div>
        
        <div class="absolute bottom-0 w-full text-gray-50">
            <svg class="w-full h-12 md:h-24" viewBox="0 0 1440 320" fill="currentColor" preserveAspectRatio="none">
                <path fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </div>

    <div class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-blue-600 transform translate-x-3 translate-y-3 rounded-2xl"></div>
                    <div class="relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 mr-4">
                                <i class="fas fa-history text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800">Sejarah Perusahaan</h3>
                        </div>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            PT Lestari Mahadibya didirikan pada tahun 2004 sebagai entitas strategis di bawah naungan <strong>PT Summarecon Agung Tbk</strong>. Lahir dari visi besar Soetjipto Nagaria, kami bertransformasi untuk memperkuat pengelolaan aset komersial dan menciptakan pendapatan berulang (recurring revenue).
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            Berawal dari pengelolaan Summarecon Mal Serpong (SMS), kami kini berkembang pesat mengelola fasilitas pendukung seperti Salsa Food City, Pasar Modern Sinpasa, hingga Scientia Square Park, menjadi pilar penting ekonomi kawasan Gading Serpong.
                        </p>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="group">
                        <h3 class="text-lg font-bold text-blue-600 uppercase tracking-wide mb-2">Visi Organisasi</h3>
                        <div class="bg-white border-l-4 border-blue-500 shadow-md p-6 rounded-r-xl group-hover:shadow-lg transition-all">
                            <p class="text-xl font-serif text-gray-800 italic">
                                "Menjadi teman sepanjang waktu bagi komunitasnya dengan menyediakan gaya hidup yang berkualitas."
                            </p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-blue-600 uppercase tracking-wide mb-3">Misi Organisasi</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-1 mr-3">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                                <span class="text-gray-700">Memberikan nilai optimal bagi pelanggan, karyawan, pemegang saham, dan stakeholder.</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-1 mr-3">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                                <span class="text-gray-700">Memberikan produk & layanan berkualitas serta inovatif secara berkelanjutan.</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-1 mr-3">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                                <span class="text-gray-700">Membangun komunitas melalui pengembangan kawasan yang terintegrasi.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white py-24">
        <div class=" mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm">Struktur Organisasi</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Tugas & Tanggung Jawab</h2>
                <div class="w-24 h-1 bg-blue-500 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fas fa-user-tie text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Head of Operational & Engineering</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Mengawasi operasional tenant.</li>
                        <li>Menetapkan kebijakan aktivitas.</li>
                        <li>Menyetujui laporan kinerja.</li>
                        <li>Menjamin kepatuhan tenant.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <i class="fas fa-cogs text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Engineering Manager</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Koordinasi kegiatan engineering.</li>
                        <li>Pengawasan pemeriksaan teknis.</li>
                        <li>Pengendalian pelaporan teknis.</li>
                        <li>Penghubung tenant & manajemen.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 mb-4 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <i class="fas fa-file-invoice text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Admin SMS, SDC, SQP</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Mengelola administrasi dokumen.</li>
                        <li>Menyusun laporan berkala.</li>
                        <li>Arsip data inspeksi & izin kerja.</li>
                        <li>Dukungan audit internal.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-orange-100 rounded-lg flex items-center justify-center text-orange-600 mb-4 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <i class="fas fa-hard-hat text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Section Head Engineering SMS</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan keselamatan kerja (K3).</li>
                        <li>Inspeksi keselamatan area.</li>
                        <li>Laporan temuan keselamatan.</li>
                        <li>Rekomendasi perbaikan.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-teal-100 rounded-lg flex items-center justify-center text-teal-600 mb-4 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        <i class="fas fa-clipboard-check text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Section Head Engineering SDC–SQP</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan mutu & standar teknis.</li>
                        <li>Pengendalian prosedur teknis.</li>
                        <li>Penilaian kelayakan operasional.</li>
                        <li>Laporan kualitas tenant.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center text-yellow-600 mb-4 group-hover:bg-yellow-600 group-hover:text-white transition-colors">
                        <i class="fas fa-bolt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Coordinator Power House</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pantau pasokan listrik tenant.</li>
                        <li>Pencatatan penggunaan daya.</li>
                        <li>Penanganan gangguan listrik.</li>
                        <li>Laporan utilitas tenant.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center text-yellow-600 mb-4 group-hover:bg-yellow-600 group-hover:text-white transition-colors">
                        <i class="fas fa-plug text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Coordinator Electric</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan instalasi listrik.</li>
                        <li>Standarisasi keselamatan instalasi.</li>
                        <li>Dukungan inspeksi teknis.</li>
                        <li>Dokumentasi pemeriksaan.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-slate-200 rounded-lg flex items-center justify-center text-slate-600 mb-4 group-hover:bg-slate-600 group-hover:text-white transition-colors">
                        <i class="fas fa-wrench text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Coordinator Mechanic, Civil, VAC</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan mekanik & sipil.</li>
                        <li>Memastikan fungsi sistem VAC.</li>
                        <li>Inspeksi teknis berkala.</li>
                        <li>Laporan kondisi fasilitas.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <i class="fas fa-network-wired text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Coord. Integrated Utilities (PH, Elec, Mech)</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan utilitas terpadu.</li>
                        <li>Monitor air, listrik, HVAC.</li>
                        <li>Laporan operasional & lingkungan.</li>
                        <li>Kepatuhan standar lingkungan.</li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group md:col-span-2 lg:col-span-1 lg:col-start-2">
                    <div class="w-14 h-14 bg-pink-100 rounded-lg flex items-center justify-center text-pink-600 mb-4 group-hover:bg-pink-600 group-hover:text-white transition-colors">
                        <i class="fas fa-paint-roller text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Coordinator Fit Out</h3>
                    <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>Pengawasan pekerjaan fit out.</li>
                        <li>Kesesuaian ketentuan perusahaan.</li>
                        <li>Rekomendasi persetujuan buka.</li>
                        <li>Laporan progres fit out.</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

  
</x-layout>