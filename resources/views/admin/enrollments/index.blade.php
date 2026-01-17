@extends('layouts.admin')

@section('content')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-ink">Kelola Member Enrollment</h1>
            <button onclick="toggleForm()" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg">
                + Tambah Enrollment
            </button>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add/Edit Form -->
        <div id="enrollForm" class="hidden bg-blush p-6 rounded-lg mb-6 border-2 border-sand">
            <h2 class="text-xl font-bold text-ink mb-4">{{ $editing ? 'Edit Enrollment' : 'Tambah Enrollment Baru' }}</h2>
            <form method="POST"
                action="{{ $editing ? route('admin.enrollments.update', $editing) : route('admin.enrollments.store') }}">
                @csrf
                @if ($editing)
                    @method('PATCH')
                @endif

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Member</label>
                        <select name="user_id"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            required>
                            <option value="">Pilih Member</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}"
                                    {{ $editing?->user_id == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Membership Package</label>
                        <select name="membership_id"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            required>
                            <option value="">Pilih Package</option>
                            @foreach ($memberships as $membership)
                                <option value="{{ $membership->id }}"
                                    {{ $editing?->membership_id == $membership->id ? 'selected' : '' }}>
                                    {{ $membership->name }} - Rp{{ number_format($membership->price) }}
                                </option>
                            @endforeach
                        </select>
                        @error('membership_id')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            value="{{ $editing?->start_date->format('Y-m-d') ?? now()->format('Y-m-d') }}" required>
                        @error('start_date')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Tanggal Expired</label>
                        <input type="date" name="end_date"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            value="{{ $editing?->end_date->format('Y-m-d') ?? now()->addDays(30)->format('Y-m-d') }}"
                            required>
                        @error('end_date')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Status</label>
                        <select name="status"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            required>
                            <option value="active" {{ $editing?->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="expired" {{ $editing?->status == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="cancelled" {{ $editing?->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                        @error('status')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink mb-2">Harga Dibayar</label>
                        <input type="number" step="0.01" name="price_paid"
                            class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600"
                            value="{{ $editing?->price_paid }}">
                        @error('price_paid')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-ink mb-2">Catatan</label>
                    <textarea name="notes"
                        class="w-full px-3 py-2 border-2 border-sand rounded-lg focus:outline-none focus:border-rose-600" rows="3">{{ $editing?->notes }}</textarea>
                    @error('notes')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg">
                        {{ $editing ? 'Update Enrollment' : 'Tambah Enrollment' }}
                    </button>
                    <button type="button" onclick="toggleForm()"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                        Batal
                    </button>
                </div>
            </form>
        </div>

        <!-- Enrollments List -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full border-collapse">
                <thead class="bg-rose-100">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Member</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Package</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Period</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Days Left</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Status</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Price</th>
                        <th class="px-6 py-3 text-left font-semibold text-ink">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr class="border-b border-sand hover:bg-blush transition">
                            <td class="px-6 py-3 font-semibold">{{ $enrollment->user->name }}</td>
                            <td class="px-6 py-3">{{ $enrollment->membership->name }}</td>
                            <td class="px-6 py-3 text-sm">
                                {{ $enrollment->start_date->format('d/m/Y') }} -
                                {{ $enrollment->end_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-3">
                                @if ($enrollment->isExpired())
                                    <span class="text-red-600 font-semibold">EXPIRED</span>
                                @elseif ($enrollment->expiringsoon())
                                    <span class="text-orange-600 font-semibold">{{ $enrollment->daysUntilExpired() }}
                                        hari</span>
                                @else
                                    <span class="text-green-600">{{ $enrollment->daysUntilExpired() }} hari</span>
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                <span
                                    class="px-3 py-1 rounded-full text-sm font-semibold
                                @if ($enrollment->status == 'active') bg-green-100 text-green-700
                                @elseif ($enrollment->status == 'expired')
                                    bg-red-100 text-red-700
                                @else
                                    bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 font-semibold">Rp{{ number_format($enrollment->price_paid ?? 0) }}</td>
                            <td class="px-6 py-3 text-sm space-x-2">
                                <button onclick="editEnrollment(this)"
                                    class="text-blue-600 hover:text-blue-800 font-semibold" data-id="{{ $enrollment->id }}"
                                    data-user="{{ $enrollment->user_id }}"
                                    data-membership="{{ $enrollment->membership_id }}"
                                    data-start="{{ $enrollment->start_date->format('Y-m-d') }}"
                                    data-end="{{ $enrollment->end_date->format('Y-m-d') }}"
                                    data-status="{{ $enrollment->status }}" data-price="{{ $enrollment->price_paid }}"
                                    data-notes="{{ $enrollment->notes }}">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}"
                                    class="inline" onsubmit="return confirm('Hapus enrollment ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Classes Section -->
                        <tr class="bg-sand">
                            <td colspan="7" class="px-6 py-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-semibold text-ink">📅 Kelas yang diikuti:</span>
                                    <form method="POST"
                                        action="{{ route('admin.enrollments.addSchedule', $enrollment) }}"
                                        class="inline flex gap-2">
                                        @csrf
                                        <select name="class_schedule_id"
                                            class="px-3 py-1 border border-sand rounded text-sm" required>
                                            <option value="">Pilih Kelas</option>
                                            @foreach ($schedules as $schedule)
                                                <option value="{{ $schedule->id }}">
                                                    {{ $schedule->program->name }} - {{ $schedule->day }}
                                                    {{ $schedule->time }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                            class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded text-sm">Tambah</button>
                                    </form>
                                </div>

                                @php
                                    $memberSchedules = \App\Models\MemberSchedule::where(
                                        'user_id',
                                        $enrollment->user_id,
                                    )
                                        ->with('classSchedule.program')
                                        ->get();
                                @endphp

                                @if ($memberSchedules->count() > 0)
                                    <div class="mt-2 space-y-1">
                                        @foreach ($memberSchedules as $schedule)
                                            <div
                                                class="flex justify-between items-center bg-white rounded px-3 py-2 text-sm">
                                                <span>• {{ $schedule->classSchedule->program->name }} -
                                                    {{ $schedule->classSchedule->day }}
                                                    {{ $schedule->classSchedule->time }}</span>
                                                <form method="POST"
                                                    action="{{ route('admin.enrollments.removeSchedule', $schedule) }}"
                                                    class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-800 text-xs">✕</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 text-sm mt-2">Belum ada kelas yang diikuti</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada enrollment data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $enrollments->links() }}
        </div>
    </div>

    <script>
        function toggleForm() {
            const form = document.getElementById('enrollForm');
            form.classList.toggle('hidden');
            if (!form.classList.contains('hidden')) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        }

        function editEnrollment(btn) {
            const form = document.getElementById('enrollForm');
            form.classList.remove('hidden');

            // Set form values
            document.querySelector('select[name="user_id"]').value = btn.dataset.user;
            document.querySelector('select[name="membership_id"]').value = btn.dataset.membership;
            document.querySelector('input[name="start_date"]').value = btn.dataset.start;
            document.querySelector('input[name="end_date"]').value = btn.dataset.end;
            document.querySelector('select[name="status"]').value = btn.dataset.status;
            document.querySelector('input[name="price_paid"]').value = btn.dataset.price;
            document.querySelector('textarea[name="notes"]').value = btn.dataset.notes;

            // Change form action to update route
            const form_elem = form.querySelector('form');
            form_elem.action = '{{ url('/admin/enrollments') }}/' + btn.dataset.id;
            form_elem.innerHTML = '@csrf @method('PATCH')' + form_elem.innerHTML.replace('@csrf', '').replace(
                '@method('PATCH')', '');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endsection
