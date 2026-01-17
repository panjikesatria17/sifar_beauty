@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Program Gym</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Program</h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Daftar Program</h2>
                <span class="text-sm text-ink/60">{{ $programs->count() }} item</span>
            </div>
            <div class="divide-y divide-rose-100">
                @forelse ($programs as $program)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ $program->title }}</p>
                            <p class="text-sm text-ink/60">{{ $program->level ?? 'All level' }} ·
                                {{ $program->duration_weeks }} minggu</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="text-rose-600">Edit</a>
                            <form action="{{ route('admin.programs.destroy', $program) }}" method="post"
                                onsubmit="return confirm('Hapus program?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink/60">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Belum ada program.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Program' : 'Tambah Program' }}</h2>
            <form action="{{ $editing ? route('admin.programs.update', $editing) : route('admin.programs.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input class="input" name="title" value="{{ old('title', $editing->title ?? '') }}"
                        placeholder="Judul" required>
                    <input class="input" name="subtitle" value="{{ old('subtitle', $editing->subtitle ?? '') }}"
                        placeholder="Subjudul">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input class="input" name="level" value="{{ old('level', $editing->level ?? '') }}"
                        placeholder="Level (Beginner)" />
                    <input class="input" name="duration_weeks" type="number" min="1"
                        value="{{ old('duration_weeks', $editing->duration_weeks ?? 4) }}" placeholder="Durasi minggu" />
                    <input class="input" name="price" type="number" step="0.01" min="0"
                        value="{{ old('price', $editing->price ?? 0) }}" placeholder="Harga" />
                </div>
                <input class="input" name="featured_image"
                    value="{{ old('featured_image', $editing->featured_image ?? '') }}" placeholder="URL gambar">
                <textarea class="input" name="description" rows="3" placeholder="Deskripsi">{{ old('description', $editing->description ?? '') }}</textarea>
                <label class="flex items-center gap-2 text-sm text-ink/70">
                    <input type="checkbox" name="is_featured"
                        {{ old('is_featured', $editing->is_featured ?? false) ? 'checked' : '' }}>
                    Tandai sebagai featured
                </label>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.programs.index') }}" class="btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
