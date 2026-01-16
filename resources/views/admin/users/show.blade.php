<x-layout>
    <div class="max-w-6xl mx-auto space-y-6 p-4">
        <!-- Breadcrumb -->
        <nav class="flex items-center text-sm text-gray-600">
            <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition flex items-center">
                <i class="fas fa-users mr-1"></i> Users
            </a>
            <i class="fas fa-chevron-right mx-3 text-gray-400 text-xs"></i>
            <span class="text-gray-900 font-semibold">Detail Profile</span>
        </nav>

        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <!-- Header Gradient -->
            <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-500 h-40">
                <div class="absolute inset-0 bg-black opacity-10"></div>
                <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
            
            <!-- Profile Content -->
            <div class="px-8 pb-8">
                <div class="flex flex-col lg:flex-row items-start lg:items-end -mt-16 mb-6 gap-6">
                    <!-- Avatar -->
                    <div class="relative">
                        <div class="w-32 h-32 rounded-2xl bg-white p-2 shadow-2xl ring-4 ring-white">
                            <div class="w-full h-full rounded-xl bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-4xl font-bold shadow-inner">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-green-500 w-8 h-8 rounded-full border-4 border-white shadow-lg"></div>
                    </div>
                    
                    <!-- User Info -->
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 mb-1">{{ $user->name }}</h1>
                        <p class="text-gray-500 flex items-center">
                            <i class="fas fa-envelope mr-2 text-gray-400"></i>
                            {{ $user->email }}
                        </p>
                    </div>
                    
                    <!-- Edit Button -->
                    <div class="lg:ml-auto">
                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                           class="inline-flex items-center px-6 py-3 bg-white border-2 border-gray-200 rounded-xl text-gray-700 hover:border-indigo-500 hover:text-indigo-600 hover:shadow-lg font-semibold transition-all duration-200 group">
                            <i class="fas fa-edit mr-2 text-gray-400 group-hover:text-indigo-500 transition"></i> 
                            Edit Profile
                        </a>
                    </div>
                </div>

                <!-- Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <!-- Role Card -->
                    <div class="relative overflow-hidden p-6 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl border border-indigo-100 hover:shadow-lg transition-all duration-300 group">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-indigo-200 rounded-full -mr-10 -mt-10 opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Role</span>
                                <i class="fas fa-user-tag text-indigo-300"></i>
                            </div>
                            <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-lg bg-indigo-600 text-white shadow-md capitalize">
                                <i class="fas fa-shield-alt mr-2"></i>
                                {{ $user->role }}
                            </span>
                        </div>
                    </div>

                    <!-- Additional Info Card -->
                    <div class="relative overflow-hidden p-6 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl border border-emerald-100 hover:shadow-lg transition-all duration-300 group">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-emerald-200 rounded-full -mr-10 -mt-10 opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            @if($user->role === 'tenant' && $user->tenant)
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Unit & Kontak</span>
                                    <i class="fas fa-building text-emerald-300"></i>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center text-gray-800 font-semibold">
                                        <i class="fas fa-door-open mr-2 text-emerald-500"></i> 
                                        {{ $user->tenant->unit_number }}
                                    </div>
                                    <div class="flex items-center text-gray-600 text-sm">
                                        <i class="fas fa-phone-alt mr-2 text-emerald-500"></i> 
                                        {{ $user->tenant->phone }}
                                    </div>
                                </div>
                            @elseif($user->role === 'technician' && $user->technician)
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Spesialisasi</span>
                                    <i class="fas fa-tools text-emerald-300"></i>
                                </div>
                                <div class="space-y-2">
                                    <div class="text-gray-800 font-semibold">{{ $user->technician->specialization }}</div>
                                    <div class="flex items-center text-sm">
                                        <span class="text-gray-600 mr-2">Status:</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $user->technician->is_available ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            {{ $user->technician->is_available ? 'Available' : 'Busy' }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Info Tambahan</span>
                                    <i class="fas fa-info-circle text-gray-300"></i>
                                </div>
                                <div class="text-gray-400 italic text-sm">Tidak ada data tambahan.</div>
                            @endif
                        </div>
                    </div>

                    <!-- Join Date Card -->
                    <div class="relative overflow-hidden p-6 bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl border border-amber-100 hover:shadow-lg transition-all duration-300 group">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-amber-200 rounded-full -mr-10 -mt-10 opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Bergabung Sejak</span>
                                <i class="fas fa-calendar-alt text-amber-300"></i>
                            </div>
                            <div class="text-gray-800 font-bold text-lg">
                                {{ $user->created_at->format('d M Y') }}
                            </div>
                            <div class="text-gray-500 text-xs mt-1">
                                {{ $user->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Table -->
        @if(isset($complaints) && ($user->role === 'tenant' || $user->role === 'technician'))
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas {{ $user->role === 'tenant' ? 'fa-clipboard-list' : 'fa-tasks' }} mr-3 text-indigo-600"></i>
                    {{ $user->role === 'tenant' ? 'Riwayat Keluhan (Complaints)' : 'Riwayat Tugas (Assigned Tasks)' }}
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tiket</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($complaints as $complaint)
                            <tr class="hover:bg-indigo-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-indigo-600">#{{ $complaint->ticket_code }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                    {{ Str::limit($complaint->title, 30) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                                        {{ $complaint->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                            'assigned' => 'bg-blue-100 text-blue-800 border-blue-300',
                                            'in_progress' => 'bg-purple-100 text-purple-800 border-purple-300',
                                            'completed' => 'bg-green-100 text-green-800 border-green-300',
                                            'rejected' => 'bg-red-100 text-red-800 border-red-300',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-bold rounded-full border {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-800 border-gray-300' }}">
                                        <i class="fas fa-circle mr-1 text-xs"></i>
                                        {{ str_replace('_', ' ', ucfirst($complaint->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500 font-medium">
                                    {{ $complaint->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-inbox text-gray-300 text-5xl mb-4"></i>
                                        <p class="text-gray-500 italic">Tidak ada riwayat data.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($complaints->hasPages())
                <div class="px-8 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>
        @endif
    </div>
</x-layout>