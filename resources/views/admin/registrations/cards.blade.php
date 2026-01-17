@extends('layouts.admin')

@section('content')
    <div class="p-6 cards-wrapper"
        style="background-image:url('https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1600&auto=format&fit=crop'); background-size:cover; background-position:center;">
        <div
            class="flex items-center justify-between mb-4 bg-white/70 backdrop-blur-sm rounded-xl px-4 py-3 border border-white/60">
            <div>
                <h1 class="text-2xl font-bold text-ink">🎟️ Member Card - Siap Cetak</h1>
                <p class="text-ink/60">Gunakan tombol cetak di browser (Ctrl+P) atau tombol Print di bawah.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.registrations.index') }}"
                    class="bg-white border border-rose-200 text-rose-700 px-4 py-2 rounded-lg">← Kembali</a>
                <button onclick="window.print()" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg">🖨
                    Print</button>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 print:grid-cols-3 cards-grid">
            @forelse ($cards as $card)
                <div class="relative bg-white/92 rounded-xl border border-rose-100 shadow-sm overflow-hidden member-card">
                    <div class="absolute inset-0 opacity-12 pointer-events-none"
                        style="background-image:url('https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1200&auto=format&fit=crop'); background-size:cover;">
                    </div>
                    <div class="relative p-3 flex gap-3 h-full">
                        <div class="w-16 h-20 rounded-lg overflow-hidden bg-rose-50 border border-rose-100 flex-shrink-0">
                            @if ($card->photo_path)
                                <img src="{{ asset('storage/' . $card->photo_path) }}" alt="{{ $card->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-rose-400 text-[11px]">No
                                    Photo</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-rose-500 font-semibold">Member Card</p>
                            <h2 class="text-base font-bold text-ink leading-tight">{{ $card->name }}</h2>
                            <p class="text-[11px] text-ink/70 mb-1 leading-tight">{{ $card->email }}</p>
                            <p class="text-[11px] font-semibold text-rose-700 leading-tight">Reg. No:
                                {{ $card->reg_number ?? 'Menunggu' }}</p>
                            <p class="text-[10px] text-ink/60">Approved: {{ optional($card->approved_at)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-ink/60">
                    Belum ada member card siap cetak.
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .member-card {
            width: 260px;
            height: 160px;
        }

        .cards-grid {
            align-items: start;
        }

        @media print {
            @page {
                size: A4;
                margin: 8mm;
            }

            body {
                background: #fff;
                margin: 0;
                padding: 0;
            }

            nav,
            aside,
            header,
            footer,
            button,
            a {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }

            .cards-wrapper {
                background: #fff !important;
                padding: 0 !important;
            }

            .cards-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 8px !important;
                padding: 0 !important;
            }

            .member-card {
                width: 100% !important;
                height: 150px !important;
            }

            .print\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .print\:grid-cols-3>* {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
@endsection
