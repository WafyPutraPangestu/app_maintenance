<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            
            <div class="mb-8">
                <a href="{{ route('tenant.complaints.index') }}" class="inline-flex items-center text-slate-600 hover:text-slate-900 transition-colors duration-200 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Daftar Keluhan
                </a>
                <h1 class="text-3xl font-bold text-slate-900">Laporkan Keluhan Baru</h1>
                <p class="mt-2 text-slate-600">Silakan isi form di bawah untuk melaporkan keluhan maintenance</p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                
                <form action="{{ route('tenant.complaints.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      x-ref="formComplaint"
                      x-data="{ 
                          previewImage: null,
                          showModal: false,
                          handleSubmit(e) {
                              e.preventDefault(); // Mencegah submit langsung
                              this.showModal = true; // Munculkan modal
                          },
                          confirmSubmit() {
                              // Submit form secara native menggunakan referensi x-ref
                              this.$refs.formComplaint.submit(); 
                          }
                      }"
                      @submit="handleSubmit">
                    
                    @csrf
                    
                    <div class="p-8 space-y-6">
                        
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                Kategori Keluhan <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 outline-none">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">
                                Judul Keluhan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                   placeholder="Contoh: AC Ruang Meeting Tidak Dingin"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 outline-none">
                            @error('title')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-semibold text-slate-700 mb-2">
                                Lokasi Kerusakan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="location" id="location" value="{{ old('location') }}" required
                                   placeholder="Contoh: Lantai 2, Ruang Meeting A"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 outline-none">
                            @error('location')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                                Deskripsi Keluhan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" id="description" rows="5" required
                                      placeholder="Jelaskan detail keluhan Anda..."
                                      class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 outline-none resize-none">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Foto Bukti Kerusakan <span class="text-red-500">*</span>
                            </label>
                            <div class="mt-2">
                                <div class="flex items-center justify-center w-full">
                                    <label class="flex flex-col items-center justify-center w-full h-64 border-2 border-slate-300 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-all duration-200 overflow-hidden relative group">
                                        
                                        <div x-show="!previewImage" class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-12 h-12 mb-4 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                            <p class="mb-2 text-sm text-slate-600">
                                                <span class="font-semibold">Klik untuk upload</span> atau drag and drop
                                            </p>
                                            <p class="text-xs text-slate-500">PNG, JPG, JPEG (MAX. 2MB)</p>
                                        </div>

                                        <img x-show="previewImage" :src="previewImage" class="absolute inset-0 w-full h-full object-cover" style="display: none;">
                                        
                                        <input type="file" name="photo_before" accept="image/jpeg,image/png,image/jpg" required
                                               class="hidden"
                                               @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => previewImage = e.target.result; reader.readAsDataURL(file); }">
                                    </label>
                                </div>
                            </div>
                            @error('photo_before')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="bg-slate-50 px-8 py-6 flex items-center justify-between border-t border-slate-200">
                        <p class="text-sm text-slate-600">
                            <span class="text-red-500">*</span> Wajib diisi
                        </p>
                        <div class="flex gap-3">
                            <a href="{{ route('tenant.complaints.index') }}"
                               class="px-6 py-3 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition-all duration-200">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 transition-all duration-200">
                                Kirim Laporan
                            </button>
                        </div>
                    </div>

                    <div x-show="showModal" 
                         x-cloak
                         class="fixed inset-0 z-50 overflow-y-auto"
                         style="z-index: 9999;" 
                         @keydown.escape.window="showModal = false">
                        
                        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                            
                            <div x-show="showModal"
                                 x-transition:enter="ease-out duration-300"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="ease-in duration-200"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="fixed inset-0 transition-opacity bg-slate-900 bg-opacity-75"
                                 @click="showModal = false"></div>

                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                            <div x-show="showModal"
                                 x-transition:enter="ease-out duration-300"
                                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                 x-transition:leave="ease-in duration-200"
                                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                 class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                
                                <div class="bg-white px-6 pt-6 pb-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-xl bg-blue-100">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <h3 class="text-lg font-bold text-slate-900">
                                                Konfirmasi Laporan
                                            </h3>
                                            <p class="mt-2 text-sm text-slate-600">
                                                Apakah Anda yakin ingin mengirim laporan keluhan ini? Laporan akan segera diproses oleh tim maintenance.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-slate-50 px-6 py-4 flex gap-3 justify-end">
                                    <button type="button"
                                            @click="showModal = false"
                                            class="px-5 py-2.5 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition-all duration-200">
                                        Batal
                                    </button>
                                    <button type="button"
                                            @click="confirmSubmit()"
                                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 transition-all duration-200">
                                        Ya, Kirim Laporan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-layout>