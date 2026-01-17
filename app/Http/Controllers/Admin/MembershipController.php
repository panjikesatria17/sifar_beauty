<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(Request $request): View
    {
        $memberships = Membership::orderByDesc('is_featured')->orderBy('price_monthly')->get();
        $editing = $request->integer('edit') ? Membership::find($request->integer('edit')) : null;

        return view('admin.memberships.index', compact('memberships', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.memberships.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['perks'] = array_filter(array_map('trim', explode('\n', $request->input('perks_text', ''))));

        Membership::create($data);

        return redirect()->route('admin.memberships.index')->with('status', 'Membership created');
    }

    public function edit(Membership $membership): RedirectResponse
    {
        return redirect()->route('admin.memberships.index', ['edit' => $membership->id]);
    }

    public function update(Request $request, Membership $membership): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['perks'] = array_filter(array_map('trim', explode('\n', $request->input('perks_text', ''))));

        $membership->update($data);

        return redirect()->route('admin.memberships.index')->with('status', 'Membership updated');
    }

    public function destroy(Membership $membership): RedirectResponse
    {
        $membership->delete();

        return redirect()->route('admin.memberships.index')->with('status', 'Membership removed');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'price_monthly' => ['required', 'numeric', 'min:0'],
            'price_yearly' => ['nullable', 'numeric', 'min:0'],
            'badge_color' => ['nullable', 'string', 'max:20'],
            'perks_text' => ['nullable', 'string'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);
    }
}
