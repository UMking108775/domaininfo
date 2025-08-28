<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- SEO Meta Tags -->
        <x-meta-tags />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white relative">
        <!-- Watermark -->
        <div class="fixed bottom-4 right-4 z-50 pointer-events-none">
            <div class="bg-black bg-opacity-10 text-black text-opacity-30 px-3 py-1 text-xs font-medium">
                Developed by SSA Technology
            </div>
        </div>
        
        <div class="min-h-screen">
            <!-- Navigation -->
            <nav class="bg-black border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <a href="{{ route('home') }}" class="flex items-center">
                                    <img src="{{ asset('images/logo.png') }}" alt="DomainInfo" class="h-8 w-auto" style="filter: brightness(0) invert(1);">
                                </a>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ route('domains.index') }}" class="text-white hover:text-gray-300 px-3 py-2 text-sm font-medium">
                                    My Domains
                                </a>
                                <div class="relative">
                                    <form method="POST" action="{{ route('logout') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-white hover:text-gray-300 px-3 py-2 text-sm font-medium">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-white hover:text-gray-300 px-3 py-2 text-sm font-medium">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="text-white hover:text-gray-300 px-3 py-2 text-sm font-medium">
                                    Register
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3">
                            {{ session('info') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
