<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LimbaHost - Reliable Web Hosting')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 font-sans">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-2xl font-bold text-blue-600">Limba<span class="text-gray-800">Host</span></span>
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                    <a href="#hosting" class="hover:text-blue-600 transition">Hosting</a>
                    <a href="#domains" class="hover:text-blue-600 transition">Domains</a>
                    <a href="#features" class="hover:text-blue-600 transition">Features</a>
                    <a href="#contact" class="hover:text-blue-600 transition">Contact</a>
                </div>
                <a href="{{ route('admin.login') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Admin Panel
                </a>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-10">
                <div>
                    <h3 class="text-white font-bold text-lg mb-3">LimbaHost</h3>
                    <p class="text-sm text-gray-400">Reliable, fast and secure web hosting for everyone.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Hosting</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Web Hosting</a></li>
                        <li><a href="#" class="hover:text-white transition">Reseller Hosting</a></li>
                        <li><a href="#" class="hover:text-white transition">VPS Hosting</a></li>
                        <li><a href="#" class="hover:text-white transition">Dedicated Server</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Knowledge Base</a></li>
                        <li><a href="#" class="hover:text-white transition">Live Chat</a></li>
                        <li><a href="#" class="hover:text-white transition">Ticket System</a></li>
                        <li><a href="#" class="hover:text-white transition">Status Page</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} LimbaHost. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
