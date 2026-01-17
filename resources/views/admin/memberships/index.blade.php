@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Membership</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Membership</h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Daftar Membership</h2>
                <span class="text-sm text-ink/60">{{ $memberships->count() }} paket</span>
            </div>
            <div class="divide-y divide-rose-100">
                @forelse ($memberships as $membership)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ $membership->name }}</p>
                            <p class="text-sm text-ink/60">IDR {{ number_format($membership->price_monthly, 0, ',', '.') }}
                                / bulan</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('admin.memberships.edit', $membership) }}" class="text-rose-600">Edit</a>
                            <form action="{{ route('admin.memberships.destroy', $membership) }}" method="post"
                                onsubmit="return confirm('Hapus membership?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink/60">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Belum ada membership.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Membership' : 'Tambah Membership' }}</h2>
            <form action="{{ $editing ? route('admin.memberships.update', $editing) : route('admin.memberships.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <input class="input" name="name" value="{{ old('name', $editing->name ?? '') }}" placeholder="Nama"
                    required>
                <textarea class="input" name="description" rows="3" placeholder="Deskripsi">{{ old('description', $editing->description ?? '') }}</textarea>
                <div class="grid md:grid-cols-2 gap-3">
                    <input class="input" name="price_monthly" type="number" step="0.01" min="0"
                        value="{{ old('price_monthly', $editing->price_monthly ?? 0) }}" placeholder="Harga bulanan"
                        required>
                    <input class="input" name="price_yearly" type="number" step="0.01" min="0"
                        value="{{ old('price_yearly', $editing->price_yearly ?? '') }}"
                        placeholder="Harga tahunan (opsional)">
                </div>
                <input class="input" name="badge_color"
                    value="{{ old('badge_color', $editing->badge_color ?? '#f472b6') }}" placeholder="Warna badge">
                <textarea class="input" name="perks_text" rows="4" placeholder="Benefit (satu per baris)">{{ old('perks_text', isset($editing) && $editing?->perks ? implode("\n", $editing->perks) : '') }}</textarea>
                <label class="flex items-center gap-2 text-sm text-ink/70">
                    <input type="checkbox" name="is_featured"
                        {{ old('is_featured', $editing->is_featured ?? false) ? 'checked' : '' }}>
                    Tandai sebagai featured
                </label>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.memberships.index') }}" class="btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
