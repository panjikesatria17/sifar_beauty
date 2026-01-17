@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl space-y-4">
        <div>
            <p class="text-sm uppercase tracking-widest text-rose-500">Detail Pembayaran</p>
            <h1 class="text-2xl font-semibold text-ink">Ref: {{ $payment->reference }}</h1>
        </div>
        <div class="card p-4 space-y-2">
            <p class="text-sm text-ink/70">Jumlah</p>
            <p class="text-3xl font-semibold text-ink">{{ $payment->amount }} {{ $payment->currency }}</p>
            <p class="text-sm text-ink/60">Status: {{ $payment->status->label ?? 'Pending' }}</p>
            <p class="text-sm text-ink/60">Produk: {{ $payment->membership->name ?? ($payment->program->title ?? 'N/A') }}
            </p>
            <p class="text-sm text-ink/60">Gateway: {{ $payment->provider ?? 'tbd' }}</p>
        </div>
        <form action="{{ route('admin.payments.update', $payment) }}" method="post" class="card p-4 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid md:grid-cols-2 gap-3">
                <select name="status_id" class="input" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}" @selected($status->id === $payment->status_id)>{{ $status->label }}</option>
                    @endforeach
                </select>
                <input type="datetime-local" name="paid_at" class="input"
                    value="{{ optional($payment->paid_at)->format('Y-m-d\TH:i') }}">
            </div>
            <button type="submit" class="btn-primary">Update status</button>
        </form>
        @if ($payment->invoice)
            <div class="card p-4">
                <p class="font-semibold text-ink">Invoice {{ $payment->invoice->invoice_number }}</p>
                <p class="text-sm text-ink/60">Total: {{ $payment->invoice->total }}</p>
                <p class="text-sm text-ink/60">Jatuh tempo: {{ optional($payment->invoice->due_date)->format('d M Y') }}
                </p>
            </div>
        @endif
    </div>
@endsection
