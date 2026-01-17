<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentStatus;
use App\Models\PaymentTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $transactions = PaymentTransaction::with(['status', 'membership', 'program', 'invoice'])->orderByDesc('created_at')->paginate(15);
        $statuses = PaymentStatus::orderBy('label')->get();

        return view('admin.payments.index', compact('transactions', 'statuses'));
    }

    public function show(PaymentTransaction $payment): View
    {
        $payment->load(['status', 'membership', 'program', 'invoice']);
        $statuses = PaymentStatus::orderBy('label')->get();

        return view('admin.payments.show', [
            'payment' => $payment,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, PaymentTransaction $payment): RedirectResponse
    {
        $data = $request->validate([
            'status_id' => ['required', 'exists:payment_statuses,id'],
            'paid_at' => ['nullable', 'date'],
        ]);

        $payment->update($data);

        return back()->with('status', 'Payment status updated');
    }
}
