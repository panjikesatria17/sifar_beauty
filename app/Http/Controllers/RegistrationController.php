<?php

namespace App\Http\Controllers;

use App\Models\MemberRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:member_registrations',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'photo' => 'nullable|image|max:2048',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('member_photos', 'public');
        }

        MemberRegistration::create($validated);

        return redirect()->back()->with('success', 'Pendaftaran berhasil! Admin akan memverifikasi dalam 24 jam.');
    }
}
