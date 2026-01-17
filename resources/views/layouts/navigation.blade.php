<nav class="bg-white border-b border-rose-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-rose-600">
                        SIFAR Beauty
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-rose-600 transition">Home</a>
                    <a href="{{ route('programs') }}" class="text-gray-700 hover:text-rose-600 transition">Programs</a>
                    <a href="{{ route('membership') }}"
                        class="text-gray-700 hover:text-rose-600 transition">Membership</a>
                </div>
            </div>

            <!-- Right Navigation -->
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm text-gray-600">{{ Auth::user()->email }}</span>
                    <a href="{{ route('admin.dashboard') }}"
                        class="text-rose-600 font-semibold hover:text-rose-700">Admin</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-rose-600 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-rose-600 font-semibold">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
