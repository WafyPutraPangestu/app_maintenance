<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">My Tasks</h1>
                        <p class="mt-1 text-sm text-slate-600">Manage and complete your assigned maintenance tasks</p>
                    </div>
                    
                    <!-- Availability Toggle -->
                    <div x-data="{ 
                        isAvailable: {{ auth()->user()->technician->is_available ? 'true' : 'false' }},
                        showModal: false,
                        toggleAvailability() {
                            this.showModal = true;
                        },
                        confirmToggle() {
                            this.$refs.toggleForm.submit();
                        }
                    }" class="flex items-center gap-3">
                        <span class="text-sm font-medium text-slate-700">Availability Status:</span>
                        <button 
                            @click="toggleAvailability()"
                            :class="isAvailable ? 'bg-green-500 hover:bg-green-600' : 'bg-slate-400 hover:bg-slate-500'"
                            class="relative inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                            <span x-text="isAvailable ? 'Available' : 'Unavailable'"></span>
                        </button>

                        <!-- Toggle Availability Modal -->
                        <div x-show="showModal" 
                            x-cloak
                            @click.self="showModal = false"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                            <div @click.away="showModal = false" 
                                x-transition
                                class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900">Change Availability</h3>
                                </div>
                                <p class="text-slate-600 mb-6">
                                    Are you sure you want to change your availability status to 
                                    <span class="font-semibold" x-text="isAvailable ? 'Unavailable' : 'Available'"></span>?
                                </p>
                                <div class="flex gap-3">
                                    <button @click="showModal = false" 
                                        class="flex-1 px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium transition-colors">
                                        Cancel
                                    </button>
                                    <button @click="confirmToggle()" 
                                        class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                                        Confirm
                                    </button>
                                </div>
                            </div>
                        </div>

                        <form x-ref="toggleForm" action="{{ route('technician.toggle.availability') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
                <form method="GET" action="{{ route('technician.tasks.index') }}" class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Filter by Status</label>
                        <select name="status" 
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">All Status</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <button type="submit" 
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors shadow-sm hover:shadow-md">
                        Apply Filter
                    </button>
                    <a href="{{ route('technician.tasks.index') }}" 
                        class="px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium transition-colors">
                        Reset
                    </a>
                </form>
            </div>

            <!-- Tasks Grid -->
            @if($tasks->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tasks as $task)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200 overflow-hidden group">
                            <!-- Card Header -->
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-blue-100 text-xs font-medium">Ticket #</p>
                                        <p class="text-white font-bold text-lg">{{ $task->ticket_code }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $task->status === 'assigned' ? 'bg-yellow-400 text-yellow-900' : '' }}
                                        {{ $task->status === 'in_progress' ? 'bg-blue-400 text-blue-900' : '' }}
                                        {{ $task->status === 'completed' ? 'bg-green-400 text-green-900' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-slate-900 mb-2 line-clamp-2">{{ $task->title }}</h3>
                                
                                <div class="space-y-2.5 mb-4">
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        <span class="font-medium">{{ $task->category->name }}</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>{{ $task->location ?? 'Not specified' }}</span>
                                    </div>

                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>{{ $task->tenant->tenant->unit_number ?? 'N/A' }}</span>
                                    </div>

                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $task->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('technician.tasks.show', $task) }}" 
                                    class="block w-full text-center px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-medium transition-colors group-hover:shadow-md">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $tasks->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-12 text-center">
                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">No Tasks Found</h3>
                    <p class="text-slate-600">You don't have any tasks at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</x-layout>