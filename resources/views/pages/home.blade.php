@extends('layouts.public')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <section id="home" class="relative overflow-hidden">
        <!-- Background Image - Full Page -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=2070&auto=format&fit=crop"
                alt="Woman exercising" class="w-full h-full object-cover opacity-70">
            <div class="absolute inset-0 bg-gradient-to-b from-rose-100/60 via-white/60 to-white/80"></div>
        </div>

        <!-- Parallax Background -->
        <div class="parallax-bg opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-white/20"></div>
        </div>

        <div class="max-w-6xl mx-auto px-6 py-32 lg:py-40 grid lg:grid-cols-2 gap-10 relative z-10">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.4em] text-rose-500">Beauty Gym for Women</p>
                <h1 class="text-4xl lg:text-5xl font-semibold text-ink leading-tight">
                    sifar_beauty gym
                    <span class="block font-serif text-rose-600 text-4xl lg:text-5xl">Premium. Feminin. Modern.</span>
                </h1>
                <p class="text-lg text-ink/70 leading-relaxed">
                    Kombinasi fitness, beauty, dan wellness dengan ambience lembut pink baby. Fokus pada hasil, kenyamanan,
                    dan pengalaman premium khusus wanita.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#membership" class="btn-primary">Join Now</a>
                    <a href="#programs" class="btn-secondary">Lihat Program</a>
                    <a href="https://wa.me/6281234567890" class="btn-ghost">WhatsApp</a>
                </div>
                <div class="flex items-center gap-6 pt-4">
                    <div>
                        <p class="text-3xl font-semibold text-rose-600">30+</p>
                        <p class="text-sm text-ink/60">Kelas mingguan</p>
                    </div>
                    <div>
                        <p class="text-3xl font-semibold text-rose-600">4K</p>
                        <p class="text-sm text-ink/60">Member puas</p>
                    </div>
                    <div>
                        <p class="text-3xl font-semibold text-rose-600">5★</p>
                        <p class="text-sm text-ink/60">Testimoni</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="floating-card">
                    <div class="p-6 bg-white/90 backdrop-blur rounded-2xl shadow-xl border border-rose-100 space-y-4">
                        <p class="text-sm uppercase tracking-widest text-rose-500">Signature Program</p>
                        <h2 class="text-2xl font-semibold text-ink">Glow &amp; Strong</h2>
                        <p class="text-ink/70">Full-body sculpting + skin-friendly recovery ritual. Cocok untuk pemula
                            hingga intermediate.</p>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs">Ladies Only</span>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs">Coach Female</span>
                        </div>
                        <a href="#programs" class="btn-primary w-full text-center">Book Class</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <div class="section-header">
            <p class="eyebrow">Tentang Kami</p>
            <h2 class="section-title">Beauty Gym khusus wanita</h2>
            <p class="section-subtitle">Visi kami: membuat proses fitness terasa elegan, aman, dan menyenangkan tanpa
                mengorbankan hasil.</p>
        </div>
        <div class="grid lg:grid-cols-3 gap-8 max-w-6xl mx-auto px-6">
            <div class="info-card">
                <h3 class="info-title">Visi</h3>
                <p class="info-text">Memberikan pengalaman fitness dan beauty yang premium, inklusif, dan suportif untuk
                    setiap wanita.</p>
            </div>
            <div class="info-card">
                <h3 class="info-title">Misi</h3>
                <p class="info-text">Program terkurasi, coach wanita bersertifikat, ambience nyaman, dan teknologi booking
                    modern.</p>
            </div>
            <div class="info-card">
                <h3 class="info-title">Konsep</h3>
                <p class="info-text">Perpaduan kelas strength, sculpt, pilates, HIIT, dan beauty recovery dengan estetika
                    pink baby.</p>
            </div>
        </div>
    </section>

    <section id="programs" class="section bg-white">
        <div class="section-header">
            <p class="eyebrow">Program</p>
            <h2 class="section-title">Program Gym favorit</h2>
            <p class="section-subtitle">Pilih kelas sesuai body goals: toning, slimming, posture, atau energi boost.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <div class="card">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs uppercase tracking-widest text-rose-500">{{ $program->level ?? 'All Level' }}</p>
                        @if ($program->is_featured)
                            <span class="badge">Featured</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-ink mb-2">{{ $program->title }}</h3>
                    <p class="text-ink/70 text-sm leading-relaxed mb-4">{{ Str::limit($program->description, 120) }}</p>
                    <div class="flex items-center justify-between text-sm text-ink/70">
                        <span>Durasi {{ $program->duration_weeks }} minggu</span>
                        <span class="text-rose-600 font-semibold">IDR
                            {{ number_format($program->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-center text-ink/60">Program belum tersedia.</p>
            @endforelse
        </div>
    </section>

    <section id="schedule" class="section">
        <div class="section-header">
            <p class="eyebrow">Jadwal Kelas</p>
            <h2 class="section-title">Dinamis &amp; fleksibel</h2>
            <p class="section-subtitle">Pilih waktu terbaik. Booking mudah via WhatsApp atau portal member.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid gap-6 md:grid-cols-3">
            @forelse ($schedules as $day => $items)
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-ink capitalize">{{ $day }}</h3>
                        <span class="text-xs px-3 py-1 rounded-full bg-rose-100 text-rose-700">{{ $items->count() }}
                            kelas</span>
                    </div>
                    <div class="space-y-3">
                        @foreach ($items as $schedule)
                            <div class="p-3 rounded-lg bg-rose-50/60 border border-rose-100">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-ink">{{ $schedule->program->title ?? 'Kelas' }}</p>
                                    <p class="text-sm text-rose-600 font-semibold">{{ $schedule->start_time }} -
                                        {{ $schedule->end_time }}</p>
                                </div>
                                <p class="text-sm text-ink/70">Coach {{ $schedule->coach_name ?? 'TBA' }} ·
                                    {{ $schedule->intensity ?? 'Moderate' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-center text-ink/60">Jadwal belum tersedia.</p>
            @endforelse
        </div>
    </section>

    <section id="membership" class="section bg-white">
        <div class="section-header">
            <p class="eyebrow">Membership</p>
            <h2 class="section-title">Paket fleksibel</h2>
            <p class="section-subtitle">Pilih langganan bulanan atau tahunan dengan benefit premium.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid gap-6 md:grid-cols-3">
            @forelse ($memberships as $membership)
                <div
                    class="card {{ $membership->is_featured ? 'ring-2 ring-rose-200 shadow-lg translate-y-[-6px]' : '' }}">
                    <p class="text-xs uppercase tracking-widest text-rose-500 mb-2">
                        {{ $membership->is_featured ? 'Best Seller' : 'Membership' }}</p>
                    <h3 class="text-xl font-semibold text-ink mb-2">{{ $membership->name }}</h3>
                    <p class="text-sm text-ink/70 mb-4">{{ $membership->description }}</p>
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-3xl font-semibold text-ink">IDR
                            {{ number_format($membership->price_monthly, 0, ',', '.') }}</span>
                        <span class="text-sm text-ink/60">/ bulan</span>
                    </div>
                    @if ($membership->price_yearly)
                        <p class="text-xs text-emerald-600 mb-3">Hemat dengan paket tahunan: IDR
                            {{ number_format($membership->price_yearly, 0, ',', '.') }}</p>
                    @endif
                    <ul class="space-y-2 text-sm text-ink/70 mb-6">
                        @foreach ($membership->perks ?? [] as $perk)
                            <li class="flex items-start gap-2"><span
                                    class="text-rose-500">•</span><span>{{ $perk }}</span></li>
                        @endforeach
                    </ul>
                    <a href="https://wa.me/6281234567890?text=Halo%20Sifar%20Beauty%20Gym%2C%20saya%20ingin%20daftar%20{{ urlencode($membership->name) }}"
                        class="btn-primary w-full text-center">Daftar</a>
                </div>
            @empty
                <p class="text-center text-ink/60">Membership belum tersedia.</p>
            @endforelse
        </div>
    </section>

    <section id="gallery" class="section">
        <div class="section-header">
            <p class="eyebrow">Galeri</p>
            <h2 class="section-title">Suasana premium</h2>
            <p class="section-subtitle">Lihat ambience pink baby, studio bersih, dan peralatan modern.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleryItems as $item)
                <div class="overflow-hidden rounded-2xl border border-rose-100 shadow-sm group bg-white">
                    <img src="{{ $item->media_url }}" alt="{{ $item->title }}"
                        class="w-full h-52 object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-4">
                        <p class="font-semibold text-ink">{{ $item->title }}</p>
                        <p class="text-sm text-ink/70">{{ $item->description }}</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-ink/60">Galeri belum tersedia.</p>
            @endforelse
        </div>
    </section>

    <section id="testimonials" class="section bg-white">
        <div class="section-header">
            <p class="eyebrow">Testimoni</p>
            <h2 class="section-title">Cerita member</h2>
            <p class="section-subtitle">Member merasa nyaman, aman, dan mendapatkan hasil yang nyata.</p>
        </div>
        <div class="max-w-6xl mx-auto px-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($testimonials as $testimonial)
                <div class="card h-full flex flex-col">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 rounded-full bg-rose-100 overflow-hidden">
                            @if ($testimonial->avatar_url)
                                <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->member_name }}"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-ink">{{ $testimonial->member_name }}</p>
                            <p class="text-sm text-ink/60">{{ $testimonial->role }}</p>
                        </div>
                    </div>
                    <p class="text-ink/80 leading-relaxed flex-1">“{{ $testimonial->message }}”</p>
                    <div class="mt-4 text-rose-500 text-sm">Rating: {{ $testimonial->rating }}/5</div>
                </div>
            @empty
                <p class="text-center text-ink/60">Belum ada testimoni.</p>
            @endforelse
        </div>
    </section>

    <section id="contact" class="section">
        <div class="max-w-6xl mx-auto px-6 grid gap-10 lg:grid-cols-2 items-start">
            <div>
                <p class="eyebrow">Daftar</p>
                <h2 class="section-title">Jadilah Member</h2>
                <p class="section-subtitle">Isi form untuk pendaftaran member. Admin akan verifikasi dalam 24 jam kemudian
                    Anda bisa memilih membership package.</p>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="post" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="name" placeholder="Nama Lengkap"
                                class="input @error('name') border-red-500 @enderror" value="{{ old('name') }}"
                                required />
                            @error('name')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email"
                                class="input @error('email') border-red-500 @enderror" value="{{ old('email') }}"
                                required />
                            @error('email')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <input type="tel" name="phone" placeholder="No. WhatsApp (opsional)" class="input"
                            value="{{ old('phone') }}" />
                    </div>
                    <div>
                        <input type="file" name="photo" accept="image/*"
                            class="input @error('photo') border-red-500 @enderror" />
                        <p class="text-xs text-ink/50 mt-1">Disarankan upload foto wajah jelas, max 2 MB.</p>
                        @error('photo')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <input type="password" name="password" placeholder="Password"
                                class="input @error('password') border-red-500 @enderror" required />
                            @error('password')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                                class="input @error('password_confirmation') border-red-500 @enderror" required />
                            @error('password_confirmation')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="btn-primary">Daftar Sekarang</button>
                        <a href="https://wa.me/6281234567890?text=Halo%20Sifar%20Beauty%20Gym%2C%20saya%20ingin%20mendaftar"
                            class="btn-secondary">WhatsApp</a>
                    </div>
                </form>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-lg border border-rose-100">
                <iframe title="Lokasi sifar_beauty gym" class="w-full h-[360px]" loading="lazy" allowfullscreen
                    src="https://www.google.com/maps?q=-7.263777,106.628403&hl=id&z=15&output=embed"></iframe>
            </div>
        </div>
    </section>
@endsection
