<x-auth-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blush to-white px-4">
        <div class="w-full max-w-md">
            <div class="card shadow-lg">
                <!-- Header -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-ink mb-2">
                        <span class="text-rose-600">SIFAR</span> Beauty
                    </h1>
                    <p class="text-gray-500 text-sm">Admin Panel</p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Field -->
                    <div class="mb-5">
                        <label for="email" class="block text-sm font-semibold text-ink mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="input w-full @error('email') border-red-500 @enderror"
                            placeholder="admin@sifarbeauty.gym" required autofocus />
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-semibold text-ink mb-2">
                            Password
                        </label>
                        <input type="password" id="password" name="password"
                            class="input w-full @error('password') border-red-500 @enderror" placeholder="••••••••"
                            required />
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-6 flex items-center">
                        <input type="checkbox" id="remember" name="remember"
                            class="w-4 h-4 text-rose-600 rounded border-gray-300 focus:ring-rose-600" />
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Remember me
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-primary w-full mb-4">
                        Login
                    </button>

                    <!-- Demo Credentials -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-gray-600">
                        <p class="font-semibold text-blue-700 mb-2">📧 Demo Credentials:</p>
                        <p><strong>Email:</strong> admin@sifarbeauty.gym</p>
                        <p><strong>Password:</strong> password</p>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <p class="text-center text-sm text-gray-500 mt-6">
                © 2026 SIFAR Beauty Gym. All rights reserved.
            </p>
        </div>
    </div>
</x-auth-layout>
