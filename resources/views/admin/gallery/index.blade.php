@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Galeri</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Galeri</h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Item Galeri</h2>
                <span class="text-sm text-ink/60">{{ $items->count() }} item</span>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                @forelse ($items as $item)
                    <div class="border border-rose-100 rounded-xl overflow-hidden shadow-sm">
                        <img src="{{ $item->media_url }}" alt="{{ $item->title }}" class="w-full h-32 object-cover">
                        <div class="p-3">
                            <p class="font-semibold text-ink">{{ $item->title }}</p>
                            <p class="text-xs text-ink/60">{{ $item->media_type }} · urutan {{ $item->display_order }}</p>
                            <div class="flex items-center gap-2 mt-2 text-sm">
                                <a href="{{ route('admin.gallery.edit', $item) }}" class="text-rose-600">Edit</a>
                                <form action="{{ route('admin.gallery.destroy', $item) }}" method="post"
                                    onsubmit="return confirm('Hapus item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-ink/60">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Belum ada galeri.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Item' : 'Tambah Item' }}</h2>
            <form action="{{ $editing ? route('admin.gallery.update', $editing) : route('admin.gallery.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <input class="input" name="title" value="{{ old('title', $editing->title ?? '') }}" placeholder="Judul"
                    required>
                <textarea class="input" name="description" rows="3" placeholder="Deskripsi">{{ old('description', $editing->description ?? '') }}</textarea>
                <input class="input" name="media_url" value="{{ old('media_url', $editing->media_url ?? '') }}"
                    placeholder="URL gambar/video" required>
                <div class="grid md:grid-cols-2 gap-3">
                    <select name="media_type" class="input">
                        <option value="image" @selected(old('media_type', $editing->media_type ?? 'image') === 'image')>Image</option>
                        <option value="video" @selected(old('media_type', $editing->media_type ?? '') === 'video')>Video</option>
                    </select>
                    <input class="input" name="display_order" type="number" min="0"
                        value="{{ old('display_order', $editing->display_order ?? 0) }}" placeholder="Urutan">
                </div>
                <label class="flex items-center gap-2 text-sm text-ink/70">
                    <input type="checkbox" name="is_visible"
                        {{ old('is_visible', $editing->is_visible ?? true) ? 'checked' : '' }}>
                    Tampilkan
                </label>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.gallery.index') }}" class="btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
