<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Keluhan Saya</h1>
                    <p class="mt-2 text-slate-600">Kelola dan pantau status keluhan maintenance Anda</p>
                </div>
                <a href="{{ route('tenant.complaints.create') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Laporan Baru
                </a>
            </div>

            <!-- Filter & Stats -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- All -->
                <a href="{{ route('tenant.complaints.index') }}" 
                   class="bg-white rounded-xl p-4 shadow-md hover:shadow-lg transition-all duration-200 {{ !request('status') ? 'ring-2 ring-blue-500' : '' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Semua</p>
                            <p class="text-2xl font-bold text-slate-900">{{ $complaints->total() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-lg bg-slate-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Pending -->
                <a href="{{ route('tenant.complaints.index', ['status' => 'pending']) }}" 
                   class="bg-white rounded-xl p-4 shadow-md hover:shadow-lg transition-all duration-200 {{ request('status') == 'pending' ? 'ring-2 ring-yellow-500' : '' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Pending</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ \App\Models\Complaint::where('tenant_id', Auth::id())->where('status', 'pending')->count() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Assigned -->
                <a href="{{ route('tenant.complaints.index', ['status' => 'assigned']) }}" 
                   class="bg-white rounded-xl p-4 shadow-md hover:shadow-lg transition-all duration-200 {{ request('status') == 'assigned' ? 'ring-2 ring-blue-500' : '' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Ditugaskan</p>
                            <p class="text-2xl font-bold text-blue-600">{{ \App\Models\Complaint::where('tenant_id', Auth::id())->where('status', 'assigned')->count() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- In Progress -->
                <a href="{{ route('tenant.complaints.index', ['status' => 'in_progress']) }}" 
                   class="bg-white rounded-xl p-4 shadow-md hover:shadow-lg transition-all duration-200 {{ request('status') == 'in_progress' ? 'ring-2 ring-purple-500' : '' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Dikerjakan</p>
                            <p class="text-2xl font-bold text-purple-600">{{ \App\Models\Complaint::where('tenant_id', Auth::id())->where('status', 'in_progress')->count() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-lg bg-purple-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Completed -->
                <a href="{{ route('tenant.complaints.index', ['status' => 'completed']) }}" 
                   class="bg-white rounded-xl p-4 shadow-md hover:shadow-lg transition-all duration-200 {{ request('status') == 'completed' ? 'ring-2 ring-green-500' : '' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 font-medium">Selesai</p>
                            <p class="text-2xl font-bold text-green-600">{{ \App\Models\Complaint::where('tenant_id', Auth::id())->where('status', 'completed')->count() }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-lg bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Complaints List -->
            @if($complaints->count() > 0)
                <div class="space-y-4">
                    @foreach($complaints as $complaint)
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-200 overflow-hidden">
                            <div class="p-6">
                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                    <!-- Main Content -->
                                    <div class="flex-1">
                                        <div class="flex items-start gap-4">
                                            <!-- Icon -->
                                            <div class="flex-shrink-0">
                                                <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="flex-1">
                                                <div class="flex items-start justify-between gap-2 mb-2">
                                                    <div>
                                                        <h3 class="text-lg font-bold text-slate-900 hover:text-blue-600 transition-colors">
                                                            <a href="{{ route('tenant.complaints.show', $complaint) }}">
                                                                {{ $complaint->title }}
                                                            </a>
                                                        </h3>
                                                        <p class="text-sm text-slate-600 font-mono">{{ $complaint->ticket_code }}</p>
                                                    </div>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600 mb-3">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                        </svg>
                                                        {{ $complaint->category->name }}
                                                    </span>
                                                    <span class="inline-flex items-center">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        {{ $complaint->location }}
                                                    </span>
                                                    <span class="inline-flex items-center">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        {{ $complaint->created_at->format('d M Y, H:i') }}
                                                    </span>
                                                </div>

                                                @if($complaint->technician)
                                                    <div class="flex items-center text-sm text-slate-600">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                        Teknisi: <span class="font-semibold ml-1">{{ $complaint->technician->name }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status & Actions -->
                                    <div class="flex flex-col gap-3 lg:items-end">
                                        <!-- Status Badge -->
                                        @php
                                            $statusConfig = [
                                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'label' => 'Pending'],
                                                'assigned' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Ditugaskan'],
                                                'in_progress' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'label' => 'Dikerjakan'],
                                                'completed' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'Selesai'],
                                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'label' => 'Ditolak'],
                                            ];
                                            $status = $statusConfig[$complaint->status] ?? $statusConfig['pending'];
                                        @endphp
                                        <span class="inline-flex items-center px-4 py-2 rounded-xl {{ $status['bg'] }} {{ $status['text'] }} text-sm font-bold">
                                            {{ $status['label'] }}
                                        </span>

                                        <!-- Actions -->
                                        <div class="flex gap-2">
                                            <a href="{{ route('tenant.complaints.show', $complaint) }}" 
                                               class="inline-flex items-center px-4 py-2 rounded-xl border-2 border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-all duration-200">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Detail
                                            </a>

                                            @if($complaint->status === 'pending')
                                                <button type="button"
                                                        @click="$dispatch('cancel-complaint', { id: {{ $complaint->id }}, code: '{{ $complaint->ticket_code }}' })"
                                                        class="inline-flex items-center px-4 py-2 rounded-xl bg-red-100 text-red-700 text-sm font-semibold hover:bg-red-200 transition-all duration-200">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    Batalkan
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $complaints->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="h-24 w-24 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">
                            @if(request('status'))
                                Tidak Ada Keluhan dengan Status Ini
                            @else
                                Belum Ada Keluhan
                            @endif
                        </h3>
                        <p class="text-slate-600 mb-6">
                            @if(request('status'))
                                Saat ini tidak ada keluhan dengan status yang dipilih.
                            @else
                                Anda belum pernah membuat laporan keluhan. Mulai buat laporan baru untuk kerusakan yang perlu diperbaiki.
                            @endif
                        </p>
                        @if(request('status'))
                            <a href="{{ route('tenant.complaints.index') }}" 
                               class="inline-flex items-center px-6 py-3 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition-all duration-200">
                                Lihat Semua Keluhan
                            </a>
                        @else
                            <a href="{{ route('tenant.complaints.create') }}" 
                               class="inline-flex items-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 transition-all duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Buat Laporan Pertama
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Cancel Modal -->
    <div x-data="{ 
            show: false, 
            complaintId: null, 
            ticketCode: '' 
         }"
         @cancel-complaint.window="show = true; complaintId = $event.detail.id; ticketCode = $event.detail.code"
         x-show="show"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="show = false">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-slate-900 bg-opacity-75"
                 @click="show = false"></div>

            <!-- Modal panel -->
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
                                Apakah Anda yakin ingin membatalkan keluhan dengan kode tiket <span class="font-mono font-semibold" x-text="ticketCode"></span>? Tindakan ini tidak dapat dibatalkan.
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
                    <form :action="`/tenant/complaints/${complaintId}/cancel`" method="POST">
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