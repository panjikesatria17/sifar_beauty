<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationApprovalController extends Controller
{
    public function index()
    {
        $pending = MemberRegistration::where('status', 'pending')->orderBy('created_at', 'desc')->get();
        $approved = MemberRegistration::where('status', 'approved')->orderBy('approved_at', 'desc')->paginate(10);
        $rejected = MemberRegistration::where('status', 'rejected')->orderBy('updated_at', 'desc')->paginate(10);

        return view('admin.registrations.index', compact('pending', 'approved', 'rejected'));
    }

    public function cards()
    {
        $cards = MemberRegistration::where('status', 'approved')
            ->whereNotNull('reg_number')
            ->orderBy('approved_at', 'desc')
            ->get();

        return view('admin.registrations.cards', compact('cards'));
    }

    public function approve(MemberRegistration $registration)
    {
        $regNumber = $registration->reg_number ?? $this->generateRegNumber();

        // Create user account
        $user = User::create([
            'name' => $registration->name,
            'email' => $registration->email,
            'password' => $registration->password, // Already hashed from registration
            'phone' => $registration->phone,
        ]);

        // Update registration status
        $registration->update([
            'status' => 'approved',
            'approved_at' => now(),
            'reg_number' => $regNumber,
            'card_ready_at' => now(),
        ]);

        return redirect()->route('admin.registrations.index')->with('success', "Pendaftaran {$registration->name} disetujui! User account sudah dibuat.");
    }

    private function generateRegNumber(): string
    {
        $prefix = 'SBG-' . now()->format('ymd');
        $count = MemberRegistration::whereDate('created_at', now()->toDateString())->count() + 1;
        return sprintf('%s-%04d', $prefix, $count);
    }

    public function reject(Request $request, MemberRegistration $registration)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        $registration->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.registrations.index')->with('success', 'Pendaftaran ditolak.');
    }

    public function destroy(MemberRegistration $registration)
    {
        $registration->delete();
        return redirect()->route('admin.registrations.index')->with('success', 'Pendaftaran dihapus.');
    }
}
