@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl">
        <p class="text-sm uppercase tracking-widest text-rose-500">Konten Website</p>
        <h1 class="text-2xl font-semibold text-ink mb-4">Manajemen Konten</h1>
        <div class="card p-4 space-y-3">
            <p class="text-ink/70 text-sm">Struktur siap untuk CMS sederhana. Simpan konten ke storage, database, atau
                headless CMS lalu hubungkan di controller.</p>
            <form action="{{ route('admin.contents.update', 1) }}" method="post">
                @csrf
                @method('PUT')
                <textarea name="content" class="input" rows="6" placeholder="Masukkan blok konten..."></textarea>
                <button type="submit" class="btn-primary mt-3">Simpan Draft</button>
            </form>
        </div>
    </div>
@endsection
