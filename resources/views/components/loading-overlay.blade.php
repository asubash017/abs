{{-- Full Page Loading Overlay --}}
@props(['message' => 'Loading...'])

<div x-data="{ show: false }" 
     x-show="show" 
     x-on:loading.window="show = true" 
     x-on:loaded.window="show = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 backdrop-blur-sm"
     style="display: none;">
    
    <div class="bg-white rounded-lg shadow-xl p-8 flex flex-col items-center space-y-4">
        <x-loading-spinner size="lg" color="blue" />
        <p class="text-gray-700 font-medium">{{ $message }}</p>
    </div>
</div>

{{-- Usage: Dispatch 'loading' event to show, 'loaded' event to hide --}}
{{-- Example: window.dispatchEvent(new Event('loading')); --}}
