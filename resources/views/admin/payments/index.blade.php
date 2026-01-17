@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Pembayaran</p>
            <h1 class="text-2xl font-semibold text-ink">Transaksi</h1>
        </div>
    </div>

    <div class="card p-4 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-ink/60">
                <tr>
                    <th class="text-left py-2">Ref</th>
                    <th class="text-left py-2">Amount</th>
                    <th class="text-left py-2">Status</th>
                    <th class="text-left py-2">Produk</th>
                    <th class="text-left py-2">Updated</th>
                    <th class="text-left py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rose-100">
                @forelse ($transactions as $payment)
                    <tr>
                        <td class="py-2 font-semibold text-ink">{{ $payment->reference }}</td>
                        <td class="py-2">{{ $payment->amount }} {{ $payment->currency }}</td>
                        <td class="py-2"><span class="badge">{{ $payment->status->label ?? 'Pending' }}</span></td>
                        <td class="py-2">{{ $payment->membership->name ?? ($payment->program->title ?? 'N/A') }}</td>
                        <td class="py-2 text-ink/60">{{ $payment->updated_at->diffForHumans() }}</td>
                        <td class="py-2"><a href="{{ route('admin.payments.show', $payment) }}"
                                class="text-rose-600">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-3 text-ink/60">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
@endsection
