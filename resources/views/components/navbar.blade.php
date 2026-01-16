<nav class="bg-white shadow-lg top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @auth
            @can('isAdmin')
                <x-nav.admin />
            @endcan

            @can('isTenant')
                <x-nav.tenant />
            @endcan

            @can('isTechnician')
                <x-nav.technician />
            @endcan
        @endauth

        @guest
        <div class="flex justify-between items-center h-16" x-data="{ mobileMenuOpen: false }">

            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white shadow-md group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-building text-lg"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-700 block leading-tight">
                            Sistem Maintenance
                        </span>
                        <span class="text-xs text-gray-500 font-medium tracking-wide">Building Management</span>
                    </div>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ url('/') }}" 
                   class="px-4 py-2 text-gray-600 font-medium hover:text-blue-600 transition-colors {{ request()->is('/') ? 'text-blue-600' : '' }}">
                    Home
                </a>
                
                <div class="h-6 w-px bg-gray-300 mx-2"></div> <a href="{{ route('login') }}" 
                   class="group relative inline-flex items-center justify-center px-6 py-2 overflow-hidden font-medium text-white transition duration-300 ease-out border-2 border-blue-600 rounded-lg shadow-md group">
                    <span class="absolute inset-0 flex items-center justify-center w-full h-full text-white duration-300 -translate-x-full bg-blue-600 group-hover:translate-x-0 ease">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                    <span class="absolute flex items-center justify-center w-full h-full text-blue-600 transition-all duration-300 transform group-hover:translate-x-full ease">Login</span>
                    <span class="relative invisible">Login</span>
                </a>
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" 
                    class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-blue-600 transition-colors focus:outline-none">
                <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars text-xl'"></i>
            </button>

            <div x-show="mobileMenuOpen" 
                 @click.away="mobileMenuOpen = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-4"
                 class="absolute top-16 left-0 right-0 bg-white shadow-xl border-t border-gray-100 md:hidden z-40 rounded-b-2xl">
                
                <div class="p-4 space-y-3">
                    <a href="{{ url('/') }}" 
                       class="flex items-center px-4 py-3 rounded-xl hover:bg-blue-50 transition-colors {{ request()->is('/') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700' }}">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3 text-blue-600">
                            <i class="fas fa-home text-sm"></i>
                        </div>
                        Home
                    </a>

                    <a href="{{ route('login') }}" 
                       class="flex items-center px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-200 hover:shadow-blue-300 transition-all transform active:scale-95">
                        <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center mr-3 text-white">
                            <i class="fas fa-sign-in-alt text-sm"></i>
                        </div>
                        <span class="font-medium">Masuk ke Sistem</span>
                    </a>
                </div>
            </div>

        </div>
        @endguest

    </div>
</nav>