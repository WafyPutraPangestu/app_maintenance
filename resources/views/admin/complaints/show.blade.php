<x-layout>
    <div x-data="{ 
        showAssignModal: false, 
        showRejectModal: false,
        selectedTechnician: '',
        isSubmitting: false
    }" class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-7xl mx-auto">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center text-sm text-slate-600 hover:text-slate-900 mb-2 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Complaints
                    </a>
                    <h1 class="text-3xl sm:text-4xl font-bold text-slate-800">Complaint Detail</h1>
                </div>
                
                <div class="flex gap-3">
                    @if($complaint->status === 'pending')
                        <button @click="showAssignModal = true" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            Assign Technician
                        </button>
                        <button @click="showRejectModal = true" class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Reject
                        </button>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <h2 class="text-xl font-semibold text-white">{{ $complaint->title }}</h2>
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'assigned' => 'bg-blue-100 text-blue-700',
                                        'in_progress' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp
                                <span class="px-4 py-1 text-sm font-semibold rounded-full {{ $statusClasses[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                                </span>
                            </div>
                            <p class="text-blue-100 text-sm mt-1 font-mono tracking-wider">{{ $complaint->ticket_code }}</p>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Description</h3>
                                    <p class="text-slate-700 leading-relaxed text-base bg-slate-50 p-4 rounded-lg border border-slate-100">
                                        {{ $complaint->description }}
                                    </p>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Category</h3>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-purple-100 text-purple-700 font-medium text-sm">
                                            {{ $complaint->category->name }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Location</h3>
                                        <div class="flex items-center text-slate-700">
                                            <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            {{ $complaint->location ?? 'Not specified' }}
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Reported Date</h3>
                                        <div class="flex items-center text-slate-700">
                                            <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ $complaint->created_at->format('d F Y, H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2">Evidence Photos</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-sm font-semibold text-slate-600">Before (Condition)</h3>
                                    <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded">Rusak</span>
                                </div>
                                @if($complaint->photo_before)
                                    <div class="aspect-video w-full overflow-hidden rounded-lg border border-slate-200 bg-slate-100 relative group">
                                        <img src="{{ asset('storage/' . $complaint->photo_before) }}" 
                                             alt="Before" 
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    </div>
                                @else
                                    <div class="aspect-video w-full bg-slate-50 rounded-lg flex flex-col items-center justify-center border-2 border-dashed border-slate-200">
                                        <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-slate-400 text-sm">No photo available</p>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-sm font-semibold text-slate-600">After (Result)</h3>
                                    <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded">Perbaikan</span>
                                </div>
                                @if($complaint->photo_after)
                                    <div class="aspect-video w-full overflow-hidden rounded-lg border border-slate-200 bg-slate-100 relative group">
                                        <img src="{{ asset('storage/' . $complaint->photo_after) }}" 
                                             alt="After" 
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    </div>
                                @else
                                    <div class="aspect-video w-full bg-slate-50 rounded-lg flex flex-col items-center justify-center border-2 border-dashed border-slate-200">
                                        <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <p class="text-slate-400 text-sm">Work in progress / Not uploaded</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 border-b pb-2">Tenant Information</h2>
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-sm">
                                {{ substr($complaint->tenant->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="font-bold text-slate-900">{{ $complaint->tenant->name }}</p>
                                <p class="text-xs text-slate-500">{{ $complaint->tenant->email }}</p>
                            </div>
                        </div>
                        @if($complaint->tenant->tenant)
                            <div class="space-y-3 bg-slate-50 p-3 rounded-lg border border-slate-100">
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span class="text-slate-600">Unit: <span class="font-bold text-slate-800">{{ $complaint->tenant->tenant->unit_number }}</span></span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="text-slate-600">{{ $complaint->tenant->tenant->phone }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 border-b pb-2">Assigned Technician</h2>
                        @if($complaint->technician)
                            <div class="flex items-center mb-4">
                                <div class="h-12 w-12 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white text-xl font-bold shadow-sm">
                                    {{ substr($complaint->technician->name, 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <p class="font-bold text-slate-900">{{ $complaint->technician->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $complaint->technician->email }}</p>
                                </div>
                            </div>
                            @if($complaint->technician->technician)
                                <div class="bg-green-50 p-3 rounded-lg border border-green-100">
                                    <p class="text-xs text-green-600 mb-1 font-semibold uppercase">Specialization</p>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="text-sm font-medium text-green-800">{{ $complaint->technician->technician->specialization }}</span>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-6 bg-slate-50 rounded-lg border border-dashed border-slate-200">
                                <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="mt-2 text-sm text-slate-500 font-medium">No technician assigned</p>
                                <p class="text-xs text-slate-400">Click "Assign" to select one.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showAssignModal" 
             x-cloak
             @keydown.escape.window="showAssignModal = false"
             class="fixed inset-0 z-50 overflow-y-auto" 
             style="z-index: 9999;"
             aria-labelledby="modal-title" 
             role="dialog" 
             aria-modal="true">
            
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                
                <div x-show="showAssignModal" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity" 
                     @click="showAssignModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showAssignModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    
                    <form action="{{ route('admin.complaints.assign', $complaint) }}" method="POST" @submit="isSubmitting = true">
                        @csrf
                        <div class="bg-white px-6 pt-6 pb-4">
                            <div class="flex items-center mb-6">
                                <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-xl font-semibold text-slate-900">Assign Technician</h3>
                                    <p class="text-sm text-slate-500 mt-1">Select a technician for this complaint</p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-2">Select Technician</label>
                                <select name="technician_id" 
                                        x-model="selectedTechnician"
                                        required
                                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                    <option value="">Choose a technician...</option>
                                    @foreach($availableTechnicians as $tech)
                                        <option value="{{ $tech->id }}">
                                            {{ $tech->name }} - {{ $tech->technician->specialization }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-4 flex gap-3">
                            <button type="button" 
                                    @click="showAssignModal = false"
                                    class="flex-1 px-6 py-3 border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-100 transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                    :disabled="!selectedTechnician || isSubmitting"
                                    class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <span x-show="!isSubmitting">Assign Technician</span>
                                <span x-show="isSubmitting" class="flex items-center justify-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Processing...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div x-show="showRejectModal" 
             x-cloak
             @keydown.escape.window="showRejectModal = false"
             class="fixed inset-0 z-50 overflow-y-auto" 
             style="z-index: 9999;"
             aria-labelledby="modal-title" 
             role="dialog" 
             aria-modal="true">
            
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                
                <div x-show="showRejectModal" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity" 
                     @click="showRejectModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showRejectModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    
                    <form action="{{ route('admin.complaints.reject', $complaint) }}" method="POST" @submit="isSubmitting = true">
                        @csrf
                        <div class="bg-white px-6 pt-6 pb-4">
                            <div class="flex items-center mb-6">
                                <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-xl font-semibold text-slate-900">Reject Complaint</h3>
                                    <p class="text-sm text-slate-500 mt-1">Are you sure you want to reject this complaint?</p>
                                </div>
                            </div>

                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <p class="text-sm text-red-800">This action cannot be undone. The complaint will be marked as rejected and the tenant will be notified.</p>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-4 flex gap-3">
                            <button type="button" 
                                    @click="showRejectModal = false"
                                    class="flex-1 px-6 py-3 border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-100 transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    class="flex-1 px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <span x-show="!isSubmitting">Yes, Reject</span>
                                <span x-show="isSubmitting" class="flex items-center justify-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Processing...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-layout>