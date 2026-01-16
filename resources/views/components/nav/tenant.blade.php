<div class="flex justify-between items-center h-16" x-data="{ mobileMenuOpen: false }">
    
    <!-- Logo & Brand -->
    <div class="flex items-center space-x-8">
        <a href="{{ route('tenant.dashboard') }}" class="flex items-center space-x-2 group">
            <i class="fas fa-home text-green-600 text-2xl group-hover:scale-110 transition-transform"></i>
            <div>
                <span class="text-xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                    Portal Tenant
                </span>
                <p class="text-xs text-gray-500">Unit: {{ auth()->user()->tenant->unit_number ?? '-' }}</p>
            </div>
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-1">
            <a href="{{ route('tenant.dashboard') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-green-600 hover:text-white {{ request()->routeIs('tenant.dashboard') ? 'bg-green-600 text-white' : '' }}">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            <a href="{{ route('tenant.complaints.index') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-green-600 hover:text-white {{ request()->routeIs('tenant.complaints.index') || request()->routeIs('tenant.complaints.show') ? 'bg-green-600 text-white' : '' }}">
                <i class="fas fa-list mr-2"></i>Keluhan Saya
            </a>
            <a href="{{ route('tenant.complaints.create') }}" 
               class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 {{ request()->routeIs('tenant.complaints.create') ? 'ring-2 ring-green-300' : '' }}">
                <i class="fas fa-plus-circle mr-2"></i>Buat Laporan
            </a>
        </div>
    </div>
    
    <!-- Right Side (Profile & Logout) -->
    <div class="hidden md:flex items-center space-x-4">
        
        <!-- User Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="flex items-center space-x-3 px-4 py-2 rounded-lg hover:bg-gray-100">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-600 to-emerald-600 flex items-center justify-center text-white font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">Tenant - {{ auth()->user()->tenant->unit_number ?? '-' }}</p>
                </div>
                <i class="fas fa-chevron-down text-gray-400 text-sm" :class="{ 'rotate-180': open }"></i>
            </button>
            
            <!-- Dropdown Menu -->
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50">
                
                <!-- User Info -->
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    <div class="mt-2 inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs">
                        <i class="fas fa-home mr-1"></i>
                        {{ auth()->user()->tenant->unit_number ?? '-' }}
                    </div>
                </div>
                
                <!-- Menu Items -->
                <a href="{{ route('tenant.dashboard') }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-tachometer-alt w-5 mr-3 text-gray-400"></i>
                    Dashboard
                </a>
                <a href="{{ route('tenant.complaints.index') }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-clipboard-list w-5 mr-3 text-gray-400"></i>
                    Keluhan Saya
                </a>
                
                <div class="border-t border-gray-100 my-1"></div>
                
                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt w-5 mr-3"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu Button -->
    <button @click="mobileMenuOpen = !mobileMenuOpen" 
            class="md:hidden p-2 rounded-lg hover:bg-gray-100">
        <i class="fas text-gray-600" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
    </button>
    
    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" 
         @click.away="mobileMenuOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="absolute top-16 left-0 right-0 bg-white shadow-lg border-t border-gray-200 md:hidden">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('tenant.dashboard') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-green-600 hover:text-white {{ request()->routeIs('tenant.dashboard') ? 'bg-green-600 text-white' : '' }}">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            <a href="{{ route('tenant.complaints.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-green-600 hover:text-white {{ request()->routeIs('tenant.complaints.index') ? 'bg-green-600 text-white' : '' }}">
                <i class="fas fa-list mr-2"></i>Keluhan Saya
            </a>
            <a href="{{ route('tenant.complaints.create') }}" 
               class="block px-4 py-3 rounded-lg bg-green-600 text-white hover:bg-green-700">
                <i class="fas fa-plus-circle mr-2"></i>Buat Laporan
            </a>
            
            <div class="border-t border-gray-200 pt-2 mt-2">
                <div class="px-4 py-2">
                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    <p class="text-xs text-green-600 mt-1">Unit: {{ auth()->user()->tenant->unit_number ?? '-' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full text-left px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
    
</div>