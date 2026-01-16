<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-slate-800 mb-2">Monthly Report</h1>
                <p class="text-slate-600">Comprehensive complaint statistics and analytics</p>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Month</label>
                        <select name="month" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Year</label>
                        <select name="year" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @for($y = now()->year; $y >= now()->year - 5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                        Generate Report
                    </button>
                    <button type="button" onclick="window.print()" class="px-8 py-2 bg-slate-600 hover:bg-slate-700 text-white font-medium rounded-lg transition-colors">
                        Print
                    </button>
                </form>
            </div>

            <!-- Statistics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium opacity-90">Total Complaints</h3>
                        <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold">{{ $totalComplaints }}</p>
                    <p class="text-xs mt-2 opacity-80">{{ DateTime::createFromFormat('!m', $month)->format('F') }} {{ $year }}</p>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium opacity-90">Completed</h3>
                        <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold">{{ $completedComplaints }}</p>
                    <p class="text-xs mt-2 opacity-80">
                        {{ $totalComplaints > 0 ? round(($completedComplaints / $totalComplaints) * 100, 1) : 0 }}% completion rate
                    </p>
                </div>

                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium opacity-90">Pending</h3>
                        <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold">{{ $pendingComplaints }}</p>
                    <p class="text-xs mt-2 opacity-80">Requires attention</p>
                </div>

                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-medium opacity-90">Rejected</h3>
                        <svg class="w-8 h-8 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold">{{ $rejectedComplaints }}</p>
                    <p class="text-xs mt-2 opacity-80">
                        {{ $totalComplaints > 0 ? round(($rejectedComplaints / $totalComplaints) * 100, 1) : 0 }}% rejection rate
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Complaints by Category -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-xl font-semibold text-slate-800 mb-6">Complaints by Category</h2>
                    @if($complaintsByCategory->count() > 0)
                        <div class="space-y-4">
                            @foreach($complaintsByCategory as $categoryName => $categoryComplaints)
                                @php
                                    $count = $categoryComplaints->count();
                                    $percentage = $totalComplaints > 0 ? ($count / $totalComplaints) * 100 : 0;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-medium text-slate-700">{{ $categoryName }}</span>
                                        <span class="text-sm font-semibold text-slate-900">{{ $count }} ({{ round($percentage, 1) }}%)</span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2.5">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2.5 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-slate-500">No data available</p>
                        </div>
                    @endif
                </div>

                <!-- Complaints by Technician -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h2 class="text-xl font-semibold text-slate-800 mb-6">Complaints by Technician</h2>
                    @if($complaintsByTechnician->count() > 0)
                        <div class="space-y-4">
                            @foreach($complaintsByTechnician as $techName => $techComplaints)
                                @php
                                    $count = $techComplaints->count();
                                    $completed = $techComplaints->where('status', 'completed')->count();
                                    $completionRate = $count > 0 ? ($completed / $count) * 100 : 0;
                                @endphp
                                <div class="border border-slate-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold mr-3">
                                                {{ substr($techName, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-900">{{ $techName }}</p>
                                                <p class="text-xs text-slate-500">{{ $count }} complaints handled</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-semibold text-green-600">{{ $completed }} completed</p>
                                            <p class="text-xs text-slate-500">{{ round($completionRate, 1) }}% rate</p>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full transition-all duration-300" style="width: {{ $completionRate }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <p class="mt-2 text-sm text-slate-500">No technician data available</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detailed Complaints Table -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="text-xl font-semibold text-slate-800">Detailed Complaint List</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Ticket</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Tenant</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Title</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Category</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Technician</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($complaints as $index => $complaint)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-mono text-xs font-semibold text-blue-600">{{ $complaint->ticket_code }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-900">{{ $complaint->tenant->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $complaint->tenant->tenant->unit_number ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-900">{{ Str::limit($complaint->title, 40) }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                            {{ $complaint->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($complaint->technician)
                                            <p class="text-sm text-slate-900">{{ $complaint->technician->name }}</p>
                                        @else
                                            <span class="text-xs text-slate-400">Not assigned</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'assigned' => 'bg-blue-100 text-blue-700',
                                                'in_progress' => 'bg-indigo-100 text-indigo-700',
                                                'completed' => 'bg-green-100 text-green-700',
                                                'rejected' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($complaint->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                        {{ $complaint->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="mt-4 text-lg font-medium text-slate-600">No complaints found</p>
                                        <p class="mt-2 text-sm text-slate-500">for the selected period</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .bg-gradient-to-br {
                background: white !important;
            }
        }
    </style>
</x-layout>