<div class="flex justify-between items-center h-16" x-data="{ mobileMenuOpen: false, profileOpen: false }">
    
    <!-- Logo & Brand -->
    <div class="flex items-center space-x-8">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 group">
            <i class="fas fa-tools text-primary text-2xl group-hover:scale-110 transition-transform"></i>
            <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Admin Panel
            </span>
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-1">
            <a href="{{ route('admin.dashboard') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-users mr-2"></i>Kelola User
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-tags mr-2"></i>Kategori
            </a>
            <a href="{{ route('admin.complaints.index') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.complaints.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-clipboard-list mr-2"></i>Keluhan
            </a>
            <a href="{{ route('admin.reports.index') }}" 
               class="px-4 py-2 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-chart-bar mr-2"></i>Laporan
            </a>
        </div>
    </div>
    
    <!-- Right Side (Profile & Logout) -->
    <div class="hidden md:flex items-center space-x-4">
        
        <!-- User Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="flex items-center space-x-3 px-4 py-2 rounded-lg hover:bg-gray-100">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">Administrator</p>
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
                </div>
                
                <!-- Menu Items -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-tachometer-alt w-5 mr-3 text-gray-400"></i>
                    Dashboard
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
            <a href="{{ route('admin.dashboard') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-users mr-2"></i>Kelola User
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-tags mr-2"></i>Kategori
            </a>
            <a href="{{ route('admin.complaints.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.complaints.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-clipboard-list mr-2"></i>Keluhan
            </a>
            <a href="{{ route('admin.reports.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-primary hover:text-white {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white' : '' }}">
                <i class="fas fa-chart-bar mr-2"></i>Laporan
            </a>
            
            <div class="border-t border-gray-200 pt-2 mt-2">
                <div class="px-4 py-2">
                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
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