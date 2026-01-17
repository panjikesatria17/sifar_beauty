@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Member</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Member</h1>
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 px-4 py-3 mb-4">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3 mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <!-- Member List -->
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Daftar Member</h2>
                <span class="text-sm text-ink/60">{{ $members->count() }}</span>
            </div>
            <div class="divide-y divide-rose-100 max-h-96 overflow-y-auto">
                @forelse ($members as $member)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex-1">
                            <p class="font-semibold text-ink text-sm">{{ $member->name }}</p>
                            <p class="text-xs text-ink/60">{{ $member->email }}</p>
                            <p class="text-xs text-ink/40">{{ $member->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('admin.members.index', ['edit' => $member->id]) }}"
                                class="text-rose-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.members.destroy', $member) }}" method="post"
                                onsubmit="return confirm('Hapus member?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink/60 hover:text-red-600">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-ink/60 text-center">Belum ada member.</p>
                @endforelse
            </div>
        </div>

        <!-- Form Add/Edit -->
        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Member' : 'Tambah Member' }}</h2>
            <form action="{{ $editing ? route('admin.members.update', $editing) : route('admin.members.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Nama</label>
                    <input class="input @error('name') border-red-500 @enderror" name="name"
                        value="{{ old('name', $editing?->name ?? '') }}" placeholder="Nama lengkap" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Email</label>
                    <input class="input @error('email') border-red-500 @enderror" type="email" name="email"
                        value="{{ old('email', $editing?->email ?? '') }}" placeholder="email@example.com" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">
                        Password {{ $editing ? '(Kosongkan jika tidak ingin ubah)' : '' }}
                    </label>
                    <input class="input @error('password') border-red-500 @enderror" type="password" name="password"
                        placeholder="Password minimal 6 karakter" {{ !$editing ? 'required' : '' }}>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary text-sm flex-1">{{ $editing ? 'Update' : 'Tambah' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.members.index') }}"
                            class="btn-secondary text-sm flex-1 text-center">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
