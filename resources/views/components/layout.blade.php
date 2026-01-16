<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Maintenance' }}</title>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Cara memanggilnya di file .blade.php -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

    
    <!-- Custom Tailwind Config -->
   
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
    </style>
    
    {{ $head ?? '' }}
</head>
<body class="bg-gray-50 font-sans antialiased">
    
    <!-- Navbar -->
    <x-navbar />
    
    <!-- Main Content -->
    <main class="min-h-screen pb-10">
        <div class="max-w-10xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
            <!-- Alert Messages -->
            @if(session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            
            @if(session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            
            @if($errors->any())
                <x-alert type="error">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif
            
            <!-- Page Content -->
            {{ $slot }}
        </div>
    </main>
    
    <!-- Footer (Optional) -->
    <footer class="bg-white border-t border-gray-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Sistem Maintenance Keluhan Tenan. All rights reserved.
            </p>
        </div>
    </footer>
    
    {{ $scripts ?? '' }}
</body>
</html>