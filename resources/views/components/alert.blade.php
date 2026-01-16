@props(['type' => 'info', 'message' => ''])

@php
    $styles = [
        'success' => 'bg-green-50 border-green-500 text-green-800',
        'error' => 'bg-red-50 border-red-500 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-500 text-yellow-800',
        'info' => 'bg-blue-50 border-blue-500 text-blue-800',
    ];
    
    $icons = [
        'success' => 'fa-check-circle',
        'error' => 'fa-exclamation-circle',
        'warning' => 'fa-exclamation-triangle',
        'info' => 'fa-info-circle',
    ];
    
    $style = $styles[$type] ?? $styles['info'];
    $icon = $icons[$type] ?? $icons['info'];
@endphp

<div x-data="{ show: true }" 
     x-show="show" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-y-2"
     x-transition:enter-end="opacity-100 transform translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="mb-6 rounded-lg border-l-4 {{ $style }} p-4 shadow-md">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <i class="fas {{ $icon }} text-xl"></i>
        </div>
        <div class="ml-3 flex-1">
            <div class="text-sm font-medium">
                @if($message)
                    {{ $message }}
                @else
                    {{ $slot }}
                @endif
            </div>
        </div>
        <div class="ml-auto pl-3">
            <button @click="show = false" 
                    class="inline-flex rounded-md p-1.5 hover:bg-opacity-20 hover:bg-gray-800 focus:outline-none">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
    </div>
</div>