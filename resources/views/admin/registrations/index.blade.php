@extends('layouts.admin')

@section('content')
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-ink">📋 Approval Pendaftaran Member</h1>
            <a href="{{ route('admin.registrations.cards') }}"
                class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg">🎟️ Lihat Member Card</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- PENDING REGISTRATIONS -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="bg-orange-100 border-b-2 border-orange-300 px-6 py-3">
                <h2 class="text-xl font-bold text-orange-900">⏳ Menunggu Approval ({{ $pending->count() }})</h2>
            </div>

            @if ($pending->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-orange-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Nama</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Email</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">WhatsApp</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Waktu Daftar</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pending as $registration)
                                <tr class="border-b hover:bg-orange-50 transition">
                                    <td class="px-6 py-3 font-semibold">{{ $registration->name }}</td>
                                    <td class="px-6 py-3">{{ $registration->email }}</td>
                                    <td class="px-6 py-3">
                                        @if ($registration->phone)
                                            <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', $registration->phone) }}"
                                                target="_blank" class="text-green-600 hover:underline">
                                                {{ $registration->phone }}
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm text-ink/70">
                                        {{ $registration->created_at->diffForHumans() }}</td>
                                    <td class="px-6 py-3 text-sm space-x-2">
                                        <form method="POST"
                                            action="{{ route('admin.registrations.approve', $registration) }}"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-semibold"
                                                onclick="return confirm('Setujui pendaftaran {{ $registration->name }}?')">
                                                ✓ Approve
                                            </button>
                                        </form>

                                        <button onclick="showRejectForm('{{ $registration->id }}')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-semibold">
                                            ✕ Tolak
                                        </button>

                                        <!-- Reject Modal -->
                                        <div id="reject-{{ $registration->id }}"
                                            class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
                                            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                                                <h3 class="text-lg font-bold text-ink mb-4">Tolak Pendaftaran</h3>
                                                <form method="POST"
                                                    action="{{ route('admin.registrations.reject', $registration) }}"
                                                    class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-sm font-semibold text-ink mb-2">Alasan
                                                            Penolakan</label>
                                                        <textarea name="rejection_reason"
                                                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600" rows="3"
                                                            required></textarea>
                                                    </div>
                                                    <div class="flex gap-3">
                                                        <button type="submit"
                                                            class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">
                                                            Tolak
                                                        </button>
                                                        <button type="button"
                                                            onclick="closeRejectForm('{{ $registration->id }}')"
                                                            class="flex-1 bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-semibold">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-8 text-center text-gray-500">
                    ✅ Tidak ada pendaftaran yang menunggu approval
                </div>
            @endif
        </div>

        <!-- APPROVED REGISTRATIONS -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="bg-green-100 border-b-2 border-green-300 px-6 py-3">
                <h2 class="text-xl font-bold text-green-900">✓ Sudah Disetujui ({{ $approved->total() }})</h2>
            </div>

            @if ($approved->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-green-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Nama</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Email</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Status</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Disetujui Pada</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($approved as $registration)
                                <tr class="border-b hover:bg-green-50 transition">
                                    <td class="px-6 py-3 font-semibold">{{ $registration->name }}</td>
                                    <td class="px-6 py-3">{{ $registration->email }}</td>
                                    <td class="px-6 py-3">
                                        <span
                                            class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Approved
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-ink/70">
                                        {{ $registration->approved_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        <form method="POST"
                                            action="{{ route('admin.registrations.destroy', $registration) }}"
                                            class="inline" onsubmit="return confirm('Hapus pendaftaran ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t">
                    {{ $approved->links() }}
                </div>
            @else
                <div class="px-6 py-8 text-center text-gray-500">
                    Belum ada pendaftaran yang disetujui
                </div>
            @endif
        </div>

        <!-- REJECTED REGISTRATIONS -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-red-100 border-b-2 border-red-300 px-6 py-3">
                <h2 class="text-xl font-bold text-red-900">✕ Ditolak ({{ $rejected->total() }})</h2>
            </div>

            @if ($rejected->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-red-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Nama</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Email</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Alasan</th>
                                <th class="px-6 py-3 text-left font-semibold text-ink">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rejected as $registration)
                                <tr class="border-b hover:bg-red-50 transition">
                                    <td class="px-6 py-3 font-semibold">{{ $registration->name }}</td>
                                    <td class="px-6 py-3">{{ $registration->email }}</td>
                                    <td class="px-6 py-3 text-sm text-ink/70">{{ $registration->rejection_reason }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        <form method="POST"
                                            action="{{ route('admin.registrations.destroy', $registration) }}"
                                            class="inline" onsubmit="return confirm('Hapus pendaftaran ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t">
                    {{ $rejected->links() }}
                </div>
            @else
                <div class="px-6 py-8 text-center text-gray-500">
                    Belum ada pendaftaran yang ditolak
                </div>
            @endif
        </div>
    </div>

    <script>
        function showRejectForm(id) {
            document.getElementById('reject-' + id).classList.remove('hidden');
        }

        function closeRejectForm(id) {
            document.getElementById('reject-' + id).classList.add('hidden');
        }
    </script>
@endsection
