@php
    $brandingColors = $organization->getBrandingColors();
    $emailBranding = $organization->getEmailBranding();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                ⚙️ Organization Settings - {{ $organization->name }}
            </h2>
            <a href="{{ route('organization.show', $organization) }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                ← Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tabs Navigation -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex -mb-px overflow-x-auto" aria-label="Tabs">
                        <button onclick="showTab('organization-info')" class="tab-button active whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm" data-tab="organization-info">
                            🏢 Organization Info
                        </button>
                        <button onclick="showTab('branding-colors')" class="tab-button whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm" data-tab="branding-colors">
                            🎨 Branding Colors
                        </button>
                        <button onclick="showTab('email-branding')" class="tab-button whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm" data-tab="email-branding">
                            📧 Email Branding
                        </button>
                        <button onclick="showTab('booking-numbers')" class="tab-button whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm" data-tab="booking-numbers">
                            📋 Booking Numbers
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Tab Content -->
            <div id="tab-content">
                <!-- Organization Info Tab -->
                <div id="organization-info-tab" class="tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Main Form -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Organization Details -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        Organization Details
                                    </h3>
                                    <form action="{{ route('organization.settings.info.update', $organization) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Organization Name <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="name" id="name" value="{{ old('name', $organization->name) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                                @error('name')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Full Name (Optional)
                                                </label>
                                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $organization->full_name) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                @error('full_name')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Description
                                            </label>
                                            <textarea name="description" id="description" rows="3" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $organization->description) }}</textarea>
                                            @error('description')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="mt-4">
                                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Address
                                            </label>
                                            <textarea name="address" id="address" rows="2" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address', $organization->address) }}</textarea>
                                            @error('address')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="mt-4">
                                            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Location/City
                                            </label>
                                            <input type="text" name="location" id="location" value="{{ old('location', $organization->location) }}" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            @error('location')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                            <div>
                                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Phone Number
                                                </label>
                                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $organization->phone) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                @error('phone')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="fax" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Fax Number
                                                </label>
                                                <input type="tel" name="fax" id="fax" value="{{ old('fax', $organization->fax) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                @error('fax')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                            <div>
                                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Email Address
                                                </label>
                                                <input type="email" name="email" id="email" value="{{ old('email', $organization->email) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                @error('email')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Website
                                                </label>
                                                <input type="url" name="website" id="website" value="{{ old('website', $organization->website) }}" 
                                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                                    placeholder="https://example.com">
                                                @error('website')
                                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mt-6 flex justify-end">
                                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold">
                                                Save Organization Info
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Logo Upload Sidebar -->
                        <div class="space-y-6">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        Organization Logo
                                    </h3>

                                    <!-- Current Logo -->
                                    @if($organization->logo)
                                        <div class="mb-4">
                                            <img src="{{ $organization->getLogoUrl() }}" alt="Organization Logo" class="w-full h-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                            <form action="{{ route('organization.settings.logo.delete', $organization) }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to delete the logo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md font-semibold text-sm">
                                                    Delete Logo
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="mb-4 p-8 bg-gray-100 dark:bg-gray-900 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No logo uploaded</p>
                                        </div>
                                    @endif

                                    <!-- Upload Form -->
                                    <form action="{{ route('organization.settings.logo.update', $organization) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div>
                                            <label for="logo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Upload New Logo
                                            </label>
                                            <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/jpg,image/svg+xml" 
                                                class="block w-full text-sm text-gray-500 dark:text-gray-400
                                                file:mr-4 file:py-2 file:px-4
                                                file:rounded-md file:border-0
                                                file:text-sm file:font-semibold
                                                file:bg-blue-50 file:text-blue-700
                                                hover:file:bg-blue-100
                                                dark:file:bg-blue-900 dark:file:text-blue-300" required>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                PNG, JPG, JPEG or SVG (max 2MB)
                                            </p>
                                            @error('logo')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button type="submit" class="mt-4 w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold">
                                            Upload Logo
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Info Card -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">💡 Tips</h4>
                                <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-300">
                                    <li>• Use a square logo for best results</li>
                                    <li>• Recommended size: 500x500px</li>
                                    <li>• Logo appears in emails & widgets</li>
                                    <li>• SVG format for scalability</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Branding Colors Tab -->
                <div id="branding-colors-tab" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Color Settings Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                            Customize Widget Colors
                                        </h3>
                                        <form action="{{ route('organization.settings.colors.reset', $organization) }}" method="POST" onsubmit="return confirm('Reset to default colors?')">
                                            @csrf
                                            <button type="submit" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                                Reset to Default
                                            </button>
                                        </form>
                                    </div>

                                    <form action="{{ route('organization.settings.colors.update', $organization) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="space-y-4">
                                            <!-- Primary Color -->
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <div class="flex-1">
                                                    <label for="primary" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                        Primary Color
                                                    </label>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Main buttons and accents</p>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="color" name="primary" id="primary" value="{{ old('primary', $brandingColors['primary']) }}" 
                                                        class="h-10 w-20 rounded border-gray-300 dark:border-gray-700">
                                                    <input type="text" value="{{ old('primary', $brandingColors['primary']) }}" 
                                                        class="w-24 px-2 py-1 text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 font-mono" 
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Secondary Color -->
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <div class="flex-1">
                                                    <label for="secondary" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                        Secondary Color
                                                    </label>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Secondary elements</p>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="color" name="secondary" id="secondary" value="{{ old('secondary', $brandingColors['secondary']) }}" 
                                                        class="h-10 w-20 rounded border-gray-300 dark:border-gray-700">
                                                    <input type="text" value="{{ old('secondary', $brandingColors['secondary']) }}" 
                                                        class="w-24 px-2 py-1 text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 font-mono" 
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Accent Color -->
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <div class="flex-1">
                                                    <label for="accent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                        Accent Color
                                                    </label>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Highlights and success states</p>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="color" name="accent" id="accent" value="{{ old('accent', $brandingColors['accent']) }}" 
                                                        class="h-10 w-20 rounded border-gray-300 dark:border-gray-700">
                                                    <input type="text" value="{{ old('accent', $brandingColors['accent']) }}" 
                                                        class="w-24 px-2 py-1 text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 font-mono" 
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Text Color -->
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <div class="flex-1">
                                                    <label for="text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                        Text Color
                                                    </label>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Primary text color</p>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="color" name="text" id="text" value="{{ old('text', $brandingColors['text']) }}" 
                                                        class="h-10 w-20 rounded border-gray-300 dark:border-gray-700">
                                                    <input type="text" value="{{ old('text', $brandingColors['text']) }}" 
                                                        class="w-24 px-2 py-1 text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 font-mono" 
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Background Color -->
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <div class="flex-1">
                                                    <label for="background" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                        Background Color
                                                    </label>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Widget background</p>
                                                </div>
                                                <div class="flex items-center space-x-3">
                                                    <input type="color" name="background" id="background" value="{{ old('background', $brandingColors['background']) }}" 
                                                        class="h-10 w-20 rounded border-gray-300 dark:border-gray-700">
                                                    <input type="text" value="{{ old('background', $brandingColors['background']) }}" 
                                                        class="w-24 px-2 py-1 text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 font-mono" 
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-6 flex justify-end">
                                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold">
                                                Save Colors
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Sidebar -->
                        <div class="space-y-6">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        Color Preview
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="p-3 rounded" style="background-color: {{ $brandingColors['primary'] }}">
                                            <p class="text-white font-semibold text-sm">Primary Button</p>
                                        </div>
                                        <div class="p-3 rounded" style="background-color: {{ $brandingColors['secondary'] }}">
                                            <p class="text-white font-semibold text-sm">Secondary Element</p>
                                        </div>
                                        <div class="p-3 rounded" style="background-color: {{ $brandingColors['accent'] }}">
                                            <p class="text-white font-semibold text-sm">Accent/Success</p>
                                        </div>
                                        <div class="p-3 rounded border" style="background-color: {{ $brandingColors['background'] }}; color: {{ $brandingColors['text'] }}">
                                            <p class="font-semibold text-sm">Text on Background</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">🎨 Color Tips</h4>
                                <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-300">
                                    <li>• Colors apply to booking widgets</li>
                                    <li>• Ensure good contrast for readability</li>
                                    <li>• Test on light and dark backgrounds</li>
                                    <li>• Match your brand identity</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Branding Tab -->
                <div id="email-branding-tab" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Email Settings Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        Email Branding & Customization
                                    </h3>

                                    <form action="{{ route('organization.settings.email-branding.update', $organization) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <!-- Header Text -->
                                        <div class="mb-4">
                                            <label for="header_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Email Header Text
                                            </label>
                                            <textarea name="header_text" id="header_text" rows="2" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                                placeholder="Welcome to {{ $organization->name }}">{{ old('header_text', $emailBranding['header_text']) }}</textarea>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Appears at the top of all emails</p>
                                        </div>

                                        <!-- Footer Text -->
                                        <div class="mb-4">
                                            <label for="footer_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Email Footer Text
                                            </label>
                                            <textarea name="footer_text" id="footer_text" rows="2" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                                placeholder="Thank you for choosing {{ $organization->name }}">{{ old('footer_text', $emailBranding['footer_text']) }}</textarea>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Appears at the bottom of all emails</p>
                                        </div>

                                        <!-- Signature -->
                                        <div class="mb-4">
                                            <label for="signature" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Email Signature
                                            </label>
                                            <textarea name="signature" id="signature" rows="4" 
                                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                                placeholder="Best regards,&#10;{{ $organization->name }} Team&#10;{{ $organization->email }}&#10;{{ $organization->phone }}">{{ old('signature', $emailBranding['signature']) }}</textarea>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Your email signature (supports line breaks)</p>
                                        </div>

                                        <!-- Options -->
                                        <div class="space-y-3 mb-6">
                                            <div class="flex items-center">
                                                <input type="checkbox" name="show_logo" id="show_logo" value="1" 
                                                    {{ old('show_logo', $emailBranding['show_logo']) ? 'checked' : '' }}
                                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <label for="show_logo" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                    Show organization logo in emails
                                                </label>
                                            </div>

                                            <div class="flex items-center">
                                                <input type="checkbox" name="use_custom_template" id="use_custom_template" value="1" 
                                                    {{ old('use_custom_template', $emailBranding['use_custom_template']) ? 'checked' : '' }}
                                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <label for="use_custom_template" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                    Use custom email template (advanced)
                                                </label>
                                            </div>
                                        </div>

                                        <div class="flex justify-end">
                                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold">
                                                Save Email Branding
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Email Preview Sidebar -->
                        <div class="space-y-6">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        Email Preview
                                    </h3>
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 bg-gray-50 dark:bg-gray-900 text-sm">
                                        @if($emailBranding['show_logo'] && $organization->logo)
                                            <div class="mb-3 text-center">
                                                <img src="{{ $organization->getLogoUrl() }}" alt="Logo" class="h-12 mx-auto">
                                            </div>
                                        @endif
                                        
                                        @if($emailBranding['header_text'])
                                            <div class="mb-3 text-gray-600 dark:text-gray-400 italic">
                                                {{ $emailBranding['header_text'] }}
                                            </div>
                                        @endif

                                        <div class="my-4 p-3 bg-white dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-600">
                                            <p class="text-gray-700 dark:text-gray-300">Email content will appear here...</p>
                                        </div>

                                        @if($emailBranding['footer_text'])
                                            <div class="mt-3 text-gray-600 dark:text-gray-400 italic">
                                                {{ $emailBranding['footer_text'] }}
                                            </div>
                                        @endif

                                        @if($emailBranding['signature'])
                                            <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                                {{ $emailBranding['signature'] }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">📧 Email Tips</h4>
                                <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-300">
                                    <li>• Keep header/footer concise</li>
                                    <li>• Include contact information</li>
                                    <li>• Test emails before sending</li>
                                    <li>• Branding applies to all emails</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Numbers Tab (Existing Content) -->
                <div id="booking-numbers-tab" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Settings Form -->
                        <div class="lg:col-span-2">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        📋 Booking Number Configuration
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                        Format: <span class="font-mono font-bold text-blue-600 dark:text-blue-400">MASTER.ORG.CENTER.NUMBER</span>
                                    </p>

                                    <form action="{{ route('organization.settings.booking-numbers.update', $organization) }}" method="POST" id="settingsForm">
                                        @csrf
                                        @method('PUT')

                                        <!-- Master Prefix (Fixed, Read-only) -->
                                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                    Master Prefix (Fixed)
                                                </label>
                                                <div class="flex items-center">
                                                    <input type="checkbox" 
                                                           name="booking_number_show_master" 
                                                           id="booking_number_show_master"
                                                           value="1"
                                                           {{ old('booking_number_show_master', $showMasterPrefix) ? 'checked' : '' }}
                                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                    <label for="booking_number_show_master" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                                                        Show in booking number
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <!-- Hidden input for form submission -->
                                            <input type="hidden" 
                                                   name="booking_number_master_prefix" 
                                                   value="{{ $masterPrefix }}">
                                            
                                            <!-- Display-only field -->
                                            <div class="mt-1 block w-full rounded-md bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 px-3 py-2">
                                                <span class="font-mono font-bold text-gray-900 dark:text-white text-lg">{{ $masterPrefix }}</span>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                Fixed prefix for all bookings (cannot be edited)
                                            </p>
                                        </div>

                                        <!-- Organization Code (Read-only) -->
                                        <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Organization Code (Auto-generated)
                                            </label>
                                            <div class="mt-1 block w-full rounded-md bg-white dark:bg-gray-800 border-blue-300 dark:border-blue-700 px-3 py-2">
                                                <span class="font-mono font-bold text-blue-600 dark:text-blue-400 text-lg">{{ $orgCode }}</span>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                                Generated from: "{{ $organization->name }}" (Cannot be edited)
                                            </p>
                                        </div>

                                        <!-- Center Prefix (Custom) -->
                                        <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                                            <label for="booking_number_center_prefix" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Center Prefix (Custom) ⭐
                                            </label>
                                            <input type="text" 
                                                   name="booking_number_center_prefix" 
                                                   id="booking_number_center_prefix"
                                                   value="{{ old('booking_number_center_prefix', $centerPrefix) }}"
                                                   maxlength="5"
                                                   pattern="[A-Z]*"
                                                   class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 uppercase font-mono font-bold"
                                                   placeholder="OM (Optional)">
                                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                                Your custom code (e.g., OM, SVC, PRO) - Optional, leave empty if not needed
                                            </p>
                                            @error('booking_number_center_prefix')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Starting Number -->
                                        <div class="mb-6">
                                            <label for="booking_number_start" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Starting Number
                                            </label>
                                            <input type="number" 
                                                   name="booking_number_start" 
                                                   id="booking_number_start"
                                                   value="{{ old('booking_number_start', $currentStart) }}"
                                                   min="1"
                                                   max="99999"
                                                   class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                                                   required>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                First booking will start from this number (1-99999)
                                            </p>
                                            @error('booking_number_start')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Format Selection -->
                                        <div class="mb-6">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Number Format
                                            </label>
                                            <div class="space-y-3">
                                                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 {{ $currentFormat === 'dotted' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                                    <input type="radio" 
                                                           name="booking_number_format" 
                                                           value="dotted" 
                                                           {{ old('booking_number_format', $currentFormat) === 'dotted' ? 'checked' : '' }}
                                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                                    <div class="ml-3">
                                                        <span class="block text-sm font-medium text-gray-900 dark:text-white">Dotted Format (Recommended)</span>
                                                        <span class="block text-sm text-gray-500 dark:text-gray-400 font-mono">{{ $masterPrefix }}.{{ $orgCode }}.{{ $centerPrefix ?: 'XX' }}.00001</span>
                                                        <span class="block text-xs text-gray-400 dark:text-gray-500">Easy to read, professional</span>
                                                    </div>
                                                </label>

                                                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 {{ $currentFormat === 'compact' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                                    <input type="radio" 
                                                           name="booking_number_format" 
                                                           value="compact" 
                                                           {{ old('booking_number_format', $currentFormat) === 'compact' ? 'checked' : '' }}
                                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                                    <div class="ml-3">
                                                        <span class="block text-sm font-medium text-gray-900 dark:text-white">Compact Format</span>
                                                        <span class="block text-sm text-gray-500 dark:text-gray-400 font-mono">{{ $masterPrefix }}{{ $orgCode }}{{ $centerPrefix ?: 'XX' }}00001</span>
                                                        <span class="block text-xs text-gray-400 dark:text-gray-500">Shorter, no special characters</span>
                                                    </div>
                                                </label>
                                            </div>
                                            @error('booking_number_format')
                                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="flex items-center justify-end space-x-3">
                                            <button type="button" 
                                                    id="previewBtn"
                                                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md font-semibold">
                                                Preview Changes
                                            </button>
                                            <button type="submit" 
                                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold">
                                                Save Settings
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Panel -->
                        <div class="space-y-6">
                            <!-- Structure Diagram -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        📐 Structure
                                    </h3>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex items-center justify-between p-2 bg-gray-50 dark:bg-gray-900 rounded">
                                            <span class="text-gray-600 dark:text-gray-400">Master</span>
                                            <span class="font-mono font-bold text-gray-900 dark:text-white">{{ $masterPrefix }}</span>
                                        </div>
                                        <div class="flex items-center justify-between p-2 bg-blue-50 dark:bg-blue-900/20 rounded">
                                            <span class="text-gray-600 dark:text-gray-400">Org Code</span>
                                            <span class="font-mono font-bold text-blue-600 dark:text-blue-400">{{ $orgCode }}</span>
                                        </div>
                                        <div class="flex items-center justify-between p-2 bg-green-50 dark:bg-green-900/20 rounded">
                                            <span class="text-gray-600 dark:text-gray-400">Center</span>
                                            <span class="font-mono font-bold text-green-600 dark:text-green-400">{{ $centerPrefix ?: '(empty)' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between p-2 bg-purple-50 dark:bg-purple-900/20 rounded">
                                            <span class="text-gray-600 dark:text-gray-400">Number</span>
                                            <span class="font-mono font-bold text-purple-600 dark:text-purple-400">{{ str_pad($currentStart, 5, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sample Preview -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        🔍 Sample Booking Numbers
                                    </h3>
                                    <div id="samplePreview" class="space-y-2">
                                        @foreach($samples as $index => $sample)
                                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                                <span class="text-xs text-gray-500 dark:text-gray-400">Booking {{ $index + 1 }}</span>
                                                <span class="font-mono font-bold text-blue-600 dark:text-blue-400">{{ $sample }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Help & Tips -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-3">💡 Tips</h4>
                                <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-300">
                                    <li>• <strong>Master:</strong> Fixed prefix (BN, INV, TKT)</li>
                                    <li>• <strong>Org Code:</strong> Auto from name (cannot edit)</li>
                                    <li>• <strong>Center:</strong> Your custom code (OM, SVC, PRO)</li>
                                    <li>• <strong>Number:</strong> Sequential (00001, 00002...)</li>
                                    <li>• <strong>Example:</strong> BN.AV.OM.00001</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Switching Script -->
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active', 'border-blue-500', 'text-blue-600', 'dark:text-blue-400');
                btn.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active class to clicked button
            const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
            activeBtn.classList.add('active', 'border-blue-500', 'text-blue-600', 'dark:text-blue-400');
            activeBtn.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
        }

        // Initialize first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            showTab('organization-info');

            // Color picker sync
            document.querySelectorAll('input[type="color"]').forEach(colorInput => {
                colorInput.addEventListener('input', function() {
                    const textInput = this.parentElement.querySelector('input[type="text"]');
                    if (textInput) {
                        textInput.value = this.value;
                    }
                });
            });
        });

        // Booking number preview (existing functionality)
        document.getElementById('previewBtn')?.addEventListener('click', async function() {
            const masterPrefix = document.querySelector('input[name="booking_number_master_prefix"]').value;
            const showMaster = document.getElementById('booking_number_show_master').checked;
            const centerPrefix = document.getElementById('booking_number_center_prefix').value.toUpperCase();
            const start = parseInt(document.getElementById('booking_number_start').value);
            const format = document.querySelector('input[name="booking_number_format"]:checked').value;

            if (!masterPrefix || !start) {
                alert('Please fill in required fields');
                return;
            }

            try {
                const response = await fetch('{{ route('organization.settings.booking-numbers.preview', $organization) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ 
                        master_prefix: masterPrefix,
                        show_master: showMaster,
                        center_prefix: centerPrefix,
                        start: start,
                        format: format
                    })
                });

                const data = await response.json();

                if (data.success) {
                    const previewHtml = data.samples.map((sample, index) => `
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Booking ${index + 1}</span>
                            <span class="font-mono font-bold text-blue-600 dark:text-blue-400">${sample}</span>
                        </div>
                    `).join('');

                    document.getElementById('samplePreview').innerHTML = previewHtml;
                }
            } catch (error) {
                console.error('Preview error:', error);
                alert('Failed to generate preview');
            }
        });

        // Auto-uppercase center prefix input only
        document.getElementById('booking_number_center_prefix')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase().replace(/[^A-Z]/g, '');
        });
    </script>

    <style>
        .tab-button.active {
            border-color: #3B82F6;
            color: #3B82F6;
        }
        .tab-button:not(.active) {
            border-color: transparent;
            color: #6B7280;
        }
        .tab-button:not(.active):hover {
            color: #374151;
            border-color: #D1D5DB;
        }
    </style>
</x-app-layout>
