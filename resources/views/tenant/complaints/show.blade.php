<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('tenant.complaints.index') }}" class="inline-flex items-center text-slate-600 hover:text-slate-900 transition-colors duration-200 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Daftar Keluhan
                </a>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">Detail Keluhan</h1>
                        <p class="mt-2 text-slate-600 font-mono text-lg">{{ $complaint->ticket_code }}</p>
                    </div>
                    @if($complaint->status === 'pending')
                        <button type="button"
                                @click="$dispatch('cancel-complaint', { id: {{ $complaint->id }}, code: '{{ $complaint->ticket_code }}' })"
                                class="inline-flex items-center px-6 py-3 rounded-xl bg-red-100 text-red-700 font-semibold hover:bg-red-200 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batalkan Keluhan
                        </button>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Complaint Details -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                            <h2 class="text-xl font-bold text-white">Informasi Keluhan</h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Status Badge -->
                            @php
                                $statusConfig = [
                                    'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'Menunggu Penugasan', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Telah Ditugaskan', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                                    'in_progress' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'label' => 'Sedang Dikerjakan', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                                    'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'Selesai Diperbaiki', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'label' => 'Ditolak', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                ];
                                $status = $statusConfig[$complaint->status] ?? $statusConfig['pending'];
                            @endphp
                            <div class="flex items-center gap-3 p-4 rounded-xl {{ $status['bg'] }}">
                                <div class="flex-shrink-0">
                                    <svg class="w-8 h-8 {{ $status['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $status['icon'] }}"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm {{ $status['text'] }} font-medium">Status</p>
                                    <p class="text-lg font-bold {{ $status['text'] }}">{{ $status['label'] }}</p>
                                </div>
                            </div>

                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Keluhan</label>
                                <p class="text-lg font-bold text-slate-900">{{ $complaint->title }}</p>
                            </div>

                            <!-- Category & Location -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        <span class="text-slate-900 font-medium">{{ $complaint->category->name }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Lokasi</label>
                                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-slate-900 font-medium">{{ $complaint->location }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="text-slate-900 whitespace-pre-line">{{ $complaint->description }}</p>
                                </div>
                            </div>

                            <!-- Photos -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @if($complaint->photo_before)
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Sebelum</label>
                                        <div class="relative group rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                             @click="$dispatch('open-image', { url: '{{ Storage::url($complaint->photo_before) }}' })">
                                            <img src="{{ Storage::url($complaint->photo_before) }}" 
                                                 alt="Foto Sebelum" 
                                                 class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                                            <div class="absolute inset-0 bg-black/30 bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                                                <svg class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($complaint->photo_after)
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Sesudah</label>
                                        <div class="relative group rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                             @click="$dispatch('open-image', { url: '{{ Storage::url($complaint->photo_after) }}' })">
                                            <img src="{{ Storage::url($complaint->photo_after) }}" 
                                                 alt="Foto Sesudah" 
                                                 class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                                                <svg class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Timeline -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-6 py-4">
                            <h2 class="text-lg font-bold text-white">Timeline</h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <!-- Created -->
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-slate-900">Keluhan Dibuat</p>
                                        <p class="text-xs text-slate-600">{{ $complaint->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>

                                @if($complaint->status !== 'pending')
                                    <div class="flex gap-3">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-slate-900">Status: {{ $status['label'] }}</p>
                                            <p class="text-xs text-slate-600">{{ $complaint->updated_at->format('d M Y, H:i') }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Technician Info -->
                    @if($complaint->technician)
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                                <h2 class="text-lg font-bold text-white">Teknisi</h2>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg">
                                            <span class="text-2xl font-bold text-white">
                                                {{ strtoupper(substr($complaint->technician->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-lg font-bold text-slate-900">{{ $complaint->technician->name }}</p>
                                        @if($complaint->technician->technician)
                                            <p class="text-sm text-slate-600">{{ $complaint->technician->technician->specialization }}</p>
                                            <div class="mt-2">
                                                @if($complaint->technician->technician->is_available)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                        <span class="h-2 w-2 rounded-full bg-green-500 mr-2"></span>
                                                        Available
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                        <span class="h-2 w-2 rounded-full bg-red-500 mr-2"></span>
                                                        Busy
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Info Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border-2 border-blue-200">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-blue-900 mb-1">Informasi</h3>
                                <p class="text-xs text-blue-800">
                                    @if($complaint->status === 'pending')
                                        Keluhan Anda sedang menunggu untuk ditugaskan ke teknisi.
                                    @elseif($complaint->status === 'assigned')
                                        Teknisi telah ditugaskan dan akan segera memproses keluhan Anda.
                                    @elseif($complaint->status === 'in_progress')
                                        Teknisi sedang mengerjakan perbaikan.
                                    @elseif($complaint->status === 'completed')
                                        Keluhan Anda telah selesai diperbaiki.
                                    @else
                                        Keluhan Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div x-data="{ show: false, imageUrl: '' }"
         @open-image.window="show = true; imageUrl = $event.detail.url"
         x-show="show"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="show = false">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-black bg-opacity-90"
                 @click="show = false"></div>

            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative max-w-5xl w-full">
                <button @click="show = false" 
                        class="absolute top-4 right-4 text-white hover:text-slate-300 transition-colors z-10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <img :src="imageUrl" class="w-full h-auto rounded-xl shadow-2xl" alt="Preview">
            </div>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div x-data="{ show: false }"
         @cancel-complaint.window="show = true"
         x-show="show"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="show = false">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-slate-900 bg-opacity-75"
                 @click="show = false"></div>

            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-xl bg-red-100">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-lg font-bold text-slate-900">
                                Batalkan Keluhan
                            </h3>
                            <p class="mt-2 text-sm text-slate-600">
                                Apakah Anda yakin ingin membatalkan keluhan dengan kode tiket <span class="font-mono font-semibold">{{ $complaint->ticket_code }}</span>? Tindakan ini tidak dapat dibatalkan.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex gap-3 justify-end">
                    <button type="button"
                            @click="show = false"
                            class="px-5 py-2.5 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition-all duration-200">
                        Tidak
                    </button>
                    <form action="{{ route('tenant.complaints.cancel', $complaint) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold hover:from-red-700 hover:to-red-800 shadow-lg shadow-red-500/30 transition-all duration-200">
                            Ya, Batalkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-layout>