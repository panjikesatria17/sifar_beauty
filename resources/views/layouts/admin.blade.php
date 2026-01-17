<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | {{ config('app.name', 'sifar_beauty gym') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-sand text-ink font-sans">
    <!-- Background Image -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=2070&auto=format&fit=crop"
            alt="Background" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-br from-sand/80 via-rose-50/70 to-pink-50/80"></div>
    </div>

    <div class="relative z-10 min-h-screen grid grid-cols-1 lg:grid-cols-[260px_1fr]">
        <aside
            class="bg-gradient-to-b from-white via-rose-50/30 to-pink-50/30 border-r border-rose-100 p-6 flex flex-col gap-6 shadow-sm">
            <div
                class="flex items-center gap-3 p-3 rounded-xl bg-gradient-to-r from-rose-100 to-pink-100 border border-rose-200 shadow-sm">
                <div
                    class="w-12 h-12 rounded-full bg-gradient-to-br from-rose-400 to-pink-500 flex items-center justify-center text-white font-bold text-lg shadow-md">
                    SB
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-rose-400 font-semibold">Admin Panel</p>
                    <p class="text-base font-bold text-ink">Beauty Gym</p>
                </div>
            </div>
            <nav class="flex-1 flex flex-col gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="admin-link">Dashboard</a>
                <a href="{{ route('admin.registrations.index') }}" class="admin-link">📋 Approval Pendaftaran</a>
                <a href="{{ route('admin.members.index') }}" class="admin-link">👥 Kelola Member</a>
                <a href="{{ route('admin.enrollments.index') }}" class="admin-link">🎯 Enrollment Members</a>
                <a href="{{ route('admin.programs.index') }}" class="admin-link">Program Gym</a>
                <a href="{{ route('admin.schedules.index') }}" class="admin-link">Jadwal Kelas</a>
                <a href="{{ route('admin.memberships.index') }}" class="admin-link">Membership</a>
                <a href="{{ route('admin.gallery.index') }}" class="admin-link">Galeri</a>
                <a href="{{ route('admin.testimonials.index') }}" class="admin-link">Testimoni</a>
                <a href="{{ route('admin.contents.index') }}" class="admin-link">Konten Website</a>
                <a href="{{ route('admin.payments.index') }}" class="admin-link">Pembayaran</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="pt-6 border-t border-rose-100">
                @csrf
                <button type="submit"
                    class="admin-link w-full text-left hover:bg-red-50 hover:text-red-600 flex items-center gap-2">
                    <span>🚪</span> Logout
                </button>
            </form>
        </aside>
        <main class="p-6 md:p-10 space-y-6">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>

</html>
