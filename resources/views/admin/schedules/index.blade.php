@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Jadwal Kelas</p>
            <h1 class="text-2xl font-semibold text-ink">Kelola Jadwal</h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1.2fr_1fr] gap-6">
        <div class="card p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-ink">Daftar Jadwal</h2>
                <span class="text-sm text-ink/60">{{ $schedules->count() }} slot</span>
            </div>
            <div class="divide-y divide-rose-100">
                @forelse ($schedules as $schedule)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ $schedule->program->title ?? 'Kelas' }}</p>
                            <p class="text-sm text-ink/60">{{ $schedule->day_of_week }} · {{ $schedule->start_time }} -
                                {{ $schedule->end_time }}</p>
                            <p class="text-xs text-ink/50">Coach {{ $schedule->coach_name ?? 'TBA' }} ·
                                {{ $schedule->location ?? 'Studio' }}</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-rose-600">Edit</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="post"
                                onsubmit="return confirm('Hapus jadwal?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-ink/60">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Belum ada jadwal.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-4">
            <h2 class="text-lg font-semibold text-ink mb-3">{{ $editing ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</h2>
            <form action="{{ $editing ? route('admin.schedules.update', $editing) : route('admin.schedules.store') }}"
                method="post" class="space-y-3">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="grid grid-cols-1 gap-3">
                    <select name="program_id" class="input" required>
                        <option value="">Pilih program</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id', $editing->program_id ?? '') == $program->id)>{{ $program->title }}
                            </option>
                        @endforeach
                    </select>
                    <div class="grid md:grid-cols-2 gap-3">
                        <input class="input" name="day_of_week"
                            value="{{ old('day_of_week', $editing->day_of_week ?? '') }}" placeholder="Hari (Senin)"
                            required>
                        <input class="input" name="location" value="{{ old('location', $editing->location ?? '') }}"
                            placeholder="Lokasi" />
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <input class="input" type="time" name="start_time"
                            value="{{ old('start_time', $editing->start_time ?? '') }}" required>
                        <input class="input" type="time" name="end_time"
                            value="{{ old('end_time', $editing->end_time ?? '') }}" required>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <input class="input" name="coach_name" value="{{ old('coach_name', $editing->coach_name ?? '') }}"
                            placeholder="Coach">
                        <input class="input" name="intensity" value="{{ old('intensity', $editing->intensity ?? '') }}"
                            placeholder="Intensitas" />
                    </div>
                    <input class="input" name="capacity" type="number" min="1"
                        value="{{ old('capacity', $editing->capacity ?? '') }}" placeholder="Kapasitas">
                    <label class="flex items-center gap-2 text-sm text-ink/70">
                        <input type="checkbox" name="is_active"
                            {{ old('is_active', $editing->is_active ?? true) ? 'checked' : '' }}>
                        Aktifkan jadwal
                    </label>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editing ? 'Update' : 'Simpan' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.schedules.index') }}" class="btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
