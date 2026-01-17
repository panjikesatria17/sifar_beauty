@extends('layouts.admin')

@section('content')
    <!-- Header dengan gradient pink baby -->
    <div class="bg-gradient-to-r from-rose-50 via-pink-50 to-blush rounded-2xl p-8 mb-6 shadow-sm border border-rose-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-rose-400 mb-2">✨ Dashboard</p>
                <h1 class="text-3xl font-serif text-ink mb-1">Selamat datang, Beauty Admin</h1>
                <p class="text-ink/60">Kelola sifar_beauty gym dengan elegan & efisien</p>
            </div>
            <div class="hidden md:block">
                <div
                    class="w-20 h-20 rounded-full bg-gradient-to-br from-rose-400 to-pink-500 flex items-center justify-center shadow-lg">
                    <span class="text-3xl">💖</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards - Lebih feminin dengan icons & gradients -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4 mb-6">
        <!-- Total Members -->
        <div
            class="bg-gradient-to-br from-rose-50 to-pink-50 rounded-xl p-6 border border-rose-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div
                    class="w-12 h-12 rounded-full bg-rose-200/50 flex items-center justify-center group-hover:scale-110 transition">
                    <span class="text-2xl">👥</span>
                </div>
                <a href="{{ route('admin.members.index') }}"
                    class="text-xs text-rose-600 hover:text-rose-700 font-semibold">Lihat →</a>
            </div>
            <p class="text-sm text-ink/60 mb-1 font-medium">Total Members</p>
            <p class="text-3xl font-bold text-rose-600">{{ $totalMembers }}</p>
        </div>

        <!-- Active Enrollments -->
        <div
            class="bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl p-6 border border-pink-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div
                    class="w-12 h-12 rounded-full bg-pink-200/50 flex items-center justify-center group-hover:scale-110 transition">
                    <span class="text-2xl">🎯</span>
                </div>
                <a href="{{ route('admin.enrollments.index') }}"
                    class="text-xs text-pink-600 hover:text-pink-700 font-semibold">Lihat →</a>
            </div>
            <p class="text-sm text-ink/60 mb-1 font-medium">Membership Aktif</p>
            <p class="text-3xl font-bold text-pink-600">{{ $activeEnrollments }}</p>
        </div>

        <!-- Expiring Soon -->
        <div
            class="bg-gradient-to-br from-orange-50 to-rose-50 rounded-xl p-6 border border-orange-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div
                    class="w-12 h-12 rounded-full bg-orange-200/50 flex items-center justify-center group-hover:scale-110 transition">
                    <span class="text-2xl">⏰</span>
                </div>
                <a href="{{ route('admin.enrollments.index') }}"
                    class="text-xs text-orange-600 hover:text-orange-700 font-semibold">Cek →</a>
            </div>
            <p class="text-sm text-ink/60 mb-1 font-medium">Expiring 7 Hari</p>
            <p class="text-3xl font-bold text-orange-600">{{ $expiringSoon }}</p>
        </div>

        <!-- Pending Registrations -->
        <div
            class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div
                    class="w-12 h-12 rounded-full bg-purple-200/50 flex items-center justify-center group-hover:scale-110 transition">
                    <span class="text-2xl">📋</span>
                </div>
                <a href="{{ route('admin.registrations.index') }}"
                    class="text-xs text-purple-600 hover:text-purple-700 font-semibold">Review →</a>
            </div>
            <p class="text-sm text-ink/60 mb-1 font-medium">Pending Approval</p>
            <p class="text-3xl font-bold text-purple-600">{{ $pendingRegistrations }}</p>
        </div>
    </div>

    <!-- Content Stats - Grid 2 kolom -->
    <div class="grid gap-6 lg:grid-cols-2 mb-6">
        <!-- Programs & Schedules -->
        <div class="bg-white rounded-xl p-6 border border-rose-100 shadow-sm">
            <h3 class="text-lg font-semibold text-ink mb-4 flex items-center gap-2">
                <span class="text-xl">💪</span> Konten Gym
            </h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-lg bg-rose-50 border border-rose-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-rose-200/50 flex items-center justify-center">
                            <span class="text-lg">🏋️</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink">Program Gym</p>
                            <p class="text-xs text-ink/60">Total program tersedia</p>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-rose-600">{{ $programCount }}</p>
                </div>

                <div class="flex items-center justify-between p-3 rounded-lg bg-pink-50 border border-pink-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-pink-200/50 flex items-center justify-center">
                            <span class="text-lg">📅</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink">Jadwal Kelas</p>
                            <p class="text-xs text-ink/60">Total jadwal mingguan</p>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-pink-600">{{ $scheduleCount }}</p>
                </div>

                <div class="flex items-center justify-between p-3 rounded-lg bg-purple-50 border border-purple-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-200/50 flex items-center justify-center">
                            <span class="text-lg">💎</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink">Membership Package</p>
                            <p class="text-xs text-ink/60">Paket membership</p>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-purple-600">{{ $membershipCount }}</p>
                </div>

                <div class="flex items-center justify-between p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-200/50 flex items-center justify-center">
                            <span class="text-lg">⭐</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-ink">Testimoni</p>
                            <p class="text-xs text-ink/60">Review member</p>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-emerald-600">{{ $testimonialCount }}</p>
                </div>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="bg-white rounded-xl p-6 border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-ink flex items-center gap-2">
                    <span class="text-xl">✨</span> Enrollment Terbaru
                </h3>
                <a href="{{ route('admin.enrollments.index') }}"
                    class="text-sm text-rose-600 hover:text-rose-700 font-semibold">Lihat semua →</a>
            </div>

            <div class="space-y-3">
                @forelse ($recentEnrollments as $enrollment)
                    <div
                        class="p-3 rounded-lg border transition hover:shadow-sm
                        @if ($enrollment->expiringsoon()) border-orange-200 bg-orange-50
                        @elseif($enrollment->isExpired()) border-red-200 bg-red-50
                        @else border-rose-100 bg-rose-50/50 @endif">
                        <div class="flex items-center justify-between mb-2">
                            <p class="font-semibold text-ink text-sm">{{ $enrollment->user->name }}</p>
                            <span
                                class="text-xs px-2 py-1 rounded-full
                                @if ($enrollment->status == 'active') bg-green-100 text-green-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-ink/70">
                            <span>{{ $enrollment->membership->name }}</span>
                            <span
                                class="
                                @if ($enrollment->expiringsoon()) text-orange-600 font-semibold
                                @elseif($enrollment->isExpired()) text-red-600 font-semibold
                                @else text-green-600 @endif">
                                @if ($enrollment->isExpired())
                                    Expired
                                @else
                                    {{ $enrollment->daysUntilExpired() }} hari lagi
                                @endif
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-ink/60">
                        <span class="text-4xl block mb-2">💝</span>
                        <p class="text-sm">Belum ada enrollment</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-rose-50 via-pink-50 to-purple-50 rounded-xl p-6 border border-rose-100 shadow-sm">
        <h3 class="text-lg font-semibold text-ink mb-4 flex items-center gap-2">
            <span class="text-xl">🚀</span> Quick Actions
        </h3>
        <div class="grid gap-3 md:grid-cols-4">
            <a href="{{ route('admin.registrations.index') }}"
                class="p-4 rounded-lg bg-white border border-rose-100 hover:shadow-md transition text-center group">
                <span class="text-3xl block mb-2 group-hover:scale-110 transition">📋</span>
                <p class="text-sm font-semibold text-ink">Approval</p>
            </a>
            <a href="{{ route('admin.enrollments.index') }}"
                class="p-4 rounded-lg bg-white border border-pink-100 hover:shadow-md transition text-center group">
                <span class="text-3xl block mb-2 group-hover:scale-110 transition">🎯</span>
                <p class="text-sm font-semibold text-ink">Enrollment</p>
            </a>
            <a href="{{ route('admin.programs.index') }}"
                class="p-4 rounded-lg bg-white border border-purple-100 hover:shadow-md transition text-center group">
                <span class="text-3xl block mb-2 group-hover:scale-110 transition">💪</span>
                <p class="text-sm font-semibold text-ink">Program</p>
            </a>
            <a href="{{ route('admin.schedules.index') }}"
                class="p-4 rounded-lg bg-white border border-emerald-100 hover:shadow-md transition text-center group">
                <span class="text-3xl block mb-2 group-hover:scale-110 transition">📅</span>
                <p class="text-sm font-semibold text-ink">Jadwal</p>
            </a>
        </div>
    </div>
@endsection
