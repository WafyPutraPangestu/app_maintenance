<x-layout>
    <div class="max-w-4xl mx-auto p-4">
        <!-- Breadcrumb -->
        <nav class="mb-8 flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition flex items-center">
                <i class="fas fa-users mr-1"></i> Users
            </a>
            <i class="fas fa-chevron-right mx-3 text-gray-400 text-xs"></i>
            <span class="text-gray-900 font-semibold">Tambah User Baru</span>
        </nav>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-indigo-100 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-user-plus mr-3 text-indigo-600"></i>
                        Formulir User Baru
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Tambahkan user baru ke dalam sistem</p>
                </div>
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-100 px-3 py-1 rounded-full">
                    * Wajib diisi
                </span>
            </div>
            
            <form action="{{ route('admin.users.store') }}" method="POST" class="p-8 space-y-8" x-data="{ role: '{{ old('role', 'tenant') }}' }">
                @csrf
                
                <!-- Basic Information Section -->
                <div class="space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-user text-indigo-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi Dasar</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition shadow-sm"
                                placeholder="Contoh: Budi Santoso">
                            @error('name') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition shadow-sm"
                                placeholder="nama@email.com">
                            @error('email') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">
                                Peran (Role) <span class="text-red-500">*</span>
                            </label>
                            <select name="role" id="role" x-model="role"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition shadow-sm bg-white">
                                <option value="tenant">Tenant (Penghuni)</option>
                                <option value="technician">Technician (Teknisi)</option>
                            </select>
                            @error('role') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="border-t-2 border-dashed border-gray-200 pt-8 space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-purple-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-lock text-purple-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Keamanan</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Password <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password" id="password" required
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition shadow-sm"
                                placeholder="Minimal 8 karakter">
                            @error('password') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                Konfirmasi Password <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition shadow-sm"
                                placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                <!-- Tenant Information -->
                <div x-show="role === 'tenant'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="border-t-2 border-dashed border-gray-200 pt-8 space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-home text-green-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi Tenant</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-green-50 p-6 rounded-xl border border-green-100">
                        <div>
                            <label for="unit_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor Unit <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="unit_number" id="unit_number" value="{{ old('unit_number') }}"
                                class="w-full px-4 py-3 rounded-xl border-2 border-green-200 focus:border-green-500 focus:ring-4 focus:ring-green-100 transition shadow-sm"
                                placeholder="Contoh: SQP-01">
                            @error('unit_number') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor Telepon/WA <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                class="w-full px-4 py-3 rounded-xl border-2 border-green-200 focus:border-green-500 focus:ring-4 focus:ring-green-100 transition shadow-sm"
                                placeholder="0812...">
                            @error('phone') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Technician Information -->
                <div x-show="role === 'technician'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;" class="border-t-2 border-dashed border-gray-200 pt-8 space-y-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-tools text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi Teknisi</h3>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 space-y-6">
                        <div>
                            <label for="specialization" class="block text-sm font-semibold text-gray-700 mb-2">
                                Spesialisasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}"
                                class="w-full px-4 py-3 rounded-xl border-2 border-blue-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition shadow-sm"
                                placeholder="Contoh: Listrik Arus Kuat, AC Split, Pipa Air">
                            @error('specialization') <p class="text-red-500 text-xs mt-2 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="flex items-center p-4 bg-white rounded-xl border-2 border-blue-200">
                            <input type="checkbox" name="is_available" id="is_available" value="1" checked
                                class="rounded-lg border-gray-300 text-blue-600 shadow-sm focus:border-blue-400 focus:ring-4 focus:ring-blue-100 h-5 w-5">
                            <label for="is_available" class="ml-3 flex-1 text-sm font-semibold text-gray-700">
                                <i class="fas fa-check-circle text-blue-500 mr-2"></i>
                                Teknisi siap menerima tugas (Available)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-200">
                    <a href="{{ route('admin.users.index') }}" class="px-6 py-3 bg-white border-2 border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 hover:border-gray-400 font-semibold transition-all duration-200 shadow-sm">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white rounded-xl font-bold shadow-lg transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>
                        Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>