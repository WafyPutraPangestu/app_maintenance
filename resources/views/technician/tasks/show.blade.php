<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8" 
        x-data="{
            showStartModal: false,
            showCompleteModal: false,
            photoPreview: null,
            handlePhotoChange(event) {
                const file = event.target.files[0];
                if (file) {
                    this.photoPreview = URL.createObjectURL(file);
                }
            }
        }">
        <div class="max-w-5xl mx-auto">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('technician.tasks.index') }}" 
                    class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-medium transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Tasks
                </a>
            </div>

            <!-- Header Card -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">Ticket Number</p>
                            <h1 class="text-3xl font-bold text-white">{{ $complaint->ticket_code }}</h1>
                        </div>
                        <span class="px-4 py-2 rounded-lg text-sm font-semibold
                            {{ $complaint->status === 'assigned' ? 'bg-yellow-400 text-yellow-900' : '' }}
                            {{ $complaint->status === 'in_progress' ? 'bg-blue-400 text-blue-900' : '' }}
                            {{ $complaint->status === 'completed' ? 'bg-green-400 text-green-900' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">{{ $complaint->title }}</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Category</p>
                                <p class="font-semibold text-slate-900">{{ $complaint->category->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Location</p>
                                <p class="font-semibold text-slate-900">{{ $complaint->location ?? 'Not specified' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Unit Number</p>
                                <p class="font-semibold text-slate-900">{{ $complaint->tenant->tenant->unit_number ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Created Date</p>
                                <p class="font-semibold text-slate-900">{{ $complaint->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4">
                        <h3 class="text-sm font-semibold text-slate-700 mb-2">Description</h3>
                        <p class="text-slate-600 leading-relaxed">{{ $complaint->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Photos Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Photo Before -->
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                    <div class="bg-slate-800 p-4">
                        <h3 class="text-lg font-bold text-white">Photo Before Repair</h3>
                    </div>
                    <div class="p-4">
                        @if($complaint->photo_before)
                            <img src="{{ Storage::url($complaint->photo_before) }}" 
                                alt="Before" 
                                class="w-full h-64 object-cover rounded-lg shadow-md">
                        @else
                            <div class="w-full h-64 bg-slate-100 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-slate-500">No photo available</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Photo After -->
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                    <div class="bg-slate-800 p-4">
                        <h3 class="text-lg font-bold text-white">Photo After Repair</h3>
                    </div>
                    <div class="p-4">
                        @if($complaint->photo_after)
                            <img src="{{ Storage::url($complaint->photo_after) }}" 
                                alt="After" 
                                class="w-full h-64 object-cover rounded-lg shadow-md">
                        @else
                            <div class="w-full h-64 bg-slate-100 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-slate-500">Upload after completion</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <div class="flex flex-wrap gap-3">
                    @if($complaint->status === 'assigned')
                        <button @click="showStartModal = true"
                            class="flex-1 min-w-[200px] px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                            Start Working
                        </button>
                    @endif

                    @if($complaint->status === 'in_progress')
                        <button @click="showCompleteModal = true"
                            class="flex-1 min-w-[200px] px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                            Mark as Complete
                        </button>
                    @endif

                    @if($complaint->status === 'completed')
                        <div class="flex-1 px-6 py-3 bg-green-100 border-2 border-green-500 text-green-700 rounded-lg font-semibold text-center">
                            ✓ Task Completed
                        </div>
                    @endif
                </div>
            </div>

            <!-- Start Work Modal -->
            <div x-show="showStartModal" 
                x-cloak
                @click.self="showStartModal = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                <div @click.away="showStartModal = false" 
                    x-transition
                    class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Start Task</h3>
                    </div>
                    <p class="text-slate-600 mb-6">
                        Are you ready to start working on this task? The status will be changed to "In Progress".
                    </p>
                    <div class="flex gap-3">
                        <button @click="showStartModal = false" 
                            class="flex-1 px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium transition-colors">
                            Cancel
                        </button>
                        <form action="{{ route('technician.tasks.start', $complaint) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                                Start Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Complete Task Modal -->
            <div x-show="showCompleteModal" 
                x-cloak
                @click.self="showCompleteModal = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                <div @click.away="showCompleteModal = false" 
                    x-transition
                    class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Complete Task</h3>
                    </div>
                    
                    <form action="{{ route('technician.tasks.complete', $complaint) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Upload Photo After Repair <span class="text-red-500">*</span>
                            </label>
                            <input type="file" 
                                name="photo_after" 
                                accept="image/*"
                                @change="handlePhotoChange($event)"
                                required
                                class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                            <p class="text-xs text-slate-500 mt-1">Maximum file size: 2MB (JPEG, PNG, JPG)</p>
                            
                            <!-- Photo Preview -->
                            <div x-show="photoPreview" class="mt-3">
                                <img :src="photoPreview" alt="Preview" class="w-full h-48 object-cover rounded-lg shadow-md">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="button"
                                @click="showCompleteModal = false; photoPreview = null" 
                                class="flex-1 px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                                Complete Task
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>