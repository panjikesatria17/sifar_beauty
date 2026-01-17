<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIFAR Beauty Gym') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-sand text-ink">
    <header class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-11/12 max-w-5xl">
        <div
            class="bg-white/60 backdrop-blur-md border border-white/40 rounded-full shadow-lg px-6 md:px-8 py-3 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-2xl font-bold">
                <span class="text-rose-600">SIFAR</span>
                <span class="text-ink">Beauty</span>
            </a>

            <!-- Hamburger (mobile only) -->
            <button id="mobileToggle"
                class="block md:hidden w-10 h-10 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center border border-rose-200">
                ☰
            </button>

            <!-- Menu Desktop -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="#about" class="nav-link">About</a>
                <a href="#programs" class="nav-link">Programs</a>
                <a href="#schedule" class="nav-link">Schedule</a>
                <a href="#membership" class="nav-link">Membership</a>
                <a href="#gallery" class="nav-link">Gallery</a>
                <a href="#testimonials" class="nav-link">Testimonials</a>
                <a href="#contact" class="nav-link">Contact</a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm px-4 py-2">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary text-sm px-4 py-2">Login</a>
                @endauth
            </nav>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu"
            class="hidden mt-3 bg-white/95 backdrop-blur rounded-2xl shadow-lg border border-rose-100 py-3 px-4 md:hidden">

            <div class="flex flex-col gap-3 text-sm">
                <a href="#about" class="nav-link">About</a>
                <a href="#programs" class="nav-link">Programs</a>
                <a href="#schedule" class="nav-link">Schedule</a>
                <a href="#membership" class="nav-link">Membership</a>
                <a href="#gallery" class="nav-link">Gallery</a>
                <a href="#testimonials" class="nav-link">Testimonials</a>
                <a href="#contact" class="nav-link">Contact</a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm px-4 py-2 text-center">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary text-sm px-4 py-2 text-center">Login</a>
                @endauth
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="bg-gradient-to-b from-rose-100/80 via-pink-100/60 to-white text-ink py-10 mt-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="space-y-2">
                    <h3 class="text-2xl font-bold mb-3">
                        <span class="text-rose-600">SIFAR</span> <span class="text-ink">Beauty</span>
                    </h3>
                    <p class="text-ink/60 text-xs leading-relaxed">Premium beauty gym khusus wanita dengan ambience
                        feminin dan fasilitas modern.</p>
                </div>
                <div class="space-y-2">
                    <h4 class="text-ink font-semibold mb-2 text-sm">Quick Links</h4>
                    <ul class="space-y-1 text-xs">
                        <li><a href="#about" class="text-ink/60 hover:text-rose-600 transition">About Us</a></li>
                        <li><a href="#programs" class="text-ink/60 hover:text-rose-600 transition">Programs</a></li>
                        <li><a href="#schedule" class="text-ink/60 hover:text-rose-600 transition">Schedule</a></li>
                        <li><a href="#membership" class="text-ink/60 hover:text-rose-600 transition">Membership</a></li>
                    </ul>
                </div>
                <div class="space-y-2">
                    <h4 class="text-ink font-semibold mb-2 text-sm">Contact</h4>
                    <ul class="space-y-1 text-xs">
                        <li class="flex items-center gap-1">
                            <span class="text-rose-500">📧</span>
                            <span class="text-ink/60">info@sifarbeauty.gym</span>
                        </li>
                        <li class="flex items-center gap-1">
                            <span class="text-rose-500">📞</span>
                            <span class="text-ink/60">+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-1">
                            <span class="text-rose-500">📍</span>
                            <span class="text-ink/60">Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
                <div class="space-y-2">
                    <h4 class="text-ink font-semibold mb-2 text-sm">Hours</h4>
                    <ul class="space-y-1 text-xs text-ink/60">
                        <li><span class="font-semibold text-ink text-xs">Mon - Fri:</span> 06:00 - 22:00</li>
                        <li><span class="font-semibold text-ink text-xs">Sat - Sun:</span> 07:00 - 20:00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-rose-200/40 pt-6 text-center">
                <p class="text-ink/50 text-xs">© 2026 SIFAR Beauty Gym. All rights reserved.</p>
            </div>
        </div>
    </footer>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobileToggle');
            const menu = document.getElementById('mobileMenu');
            if (btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script> --}}
    <!-- Script toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobileToggle');
            const menu = document.getElementById('mobileMenu');

            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        });
    </script>

    <!-- FORCE hide hamburger in desktop if Bootstrap overrides -->
    <style>
        @media (min-width: 768px) {
            #mobileToggle {
                display: none !important;
            }
        }
    </style>
</body>

</html>
