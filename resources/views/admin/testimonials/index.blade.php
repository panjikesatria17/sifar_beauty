@extends('layouts.admin')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Testimoni</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Testimoni</h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Daftar Testimoni</h2>
                <span class="text-sm text-ink/60">{{ $testimonials->count() }}</span>
            </div>
            <div class="divide-y divide-rose-100">
                @forelse ($testimonials as $testimonial)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ $testimonial->member_name }}</p>
                            <p class="text-sm text-ink/60">{{ Str::limit($testimonial->message, 60) }}</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('admin.testimonials.index', ['edit' => $testimonial->id]) }}"
                                class="text-rose-600">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="post"
                                onsubmit="return confirm('Hapus testimoni?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink/60">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Testimoni' : 'Tambah Testimoni' }}</h2>
            <form action="{{ $editing ? route('admin.testimonials.update', $editing) : route('admin.testimonials.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="grid md:grid-cols-2 gap-3">
                    <input class="input" name="member_name" value="{{ old('member_name', $editing?->member_name ?? '') }}"
                        placeholder="Nama" required>
                    <input class="input" name="role" value="{{ old('role', $editing?->role ?? '') }}"
                        placeholder="Pekerjaan / Peran">
                </div>
                <textarea class="input" name="message" rows="4" placeholder="Pesan" required>{{ old('message', $editing?->message ?? '') }}</textarea>
                <div class="grid md:grid-cols-2 gap-3">
                    <input class="input" name="rating" type="number" min="1" max="5" step="0.1"
                        value="{{ old('rating', $editing?->rating ?? 5) }}" placeholder="Rating" />
                    <input class="input" name="avatar_url" value="{{ old('avatar_url', $editing?->avatar_url ?? '') }}"
                        placeholder="Avatar URL">
                </div>
                <input class="input" type="date" name="published_at"
                    value="{{ old('published_at', $editing?->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                <label class="flex items-center gap-2 text-sm text-ink/70">
                    <input type="checkbox" name="is_featured"
                        {{ old('is_featured', $editing?->is_featured ?? false) ? 'checked' : '' }}>
                    Tandai sebagai featured
                </label>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.testimonials.index') }}" class="btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
