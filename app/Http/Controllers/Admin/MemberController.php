<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        // Get all non-admin users (exclude the first admin user)
        $members = User::where('email', '!=', 'admin@sifarbeauty.gym')
            ->orderByDesc('created_at')
            ->get();
        $editing = $request->integer('edit') ? User::find($request->integer('edit')) : null;

        return view('admin.members.index', compact('members', 'editing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['password'] = bcrypt($data['password']);
        User::create($data);

        return redirect()->route('admin.members.index')->with('status', 'Member created successfully');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // Prevent editing the admin user
        if ($user->email === 'admin@sifarbeauty.gym') {
            return redirect()->route('admin.members.index')->with('error', 'Cannot edit admin account');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.members.index')->with('status', 'Member updated successfully');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting the admin user
        if ($user->email === 'admin@sifarbeauty.gym') {
            return redirect()->route('admin.members.index')->with('error', 'Cannot delete admin account');
        }

        $user->delete();

        return redirect()->route('admin.members.index')->with('status', 'Member deleted successfully');
    }
}
