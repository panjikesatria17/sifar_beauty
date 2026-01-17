<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        return view('admin.content.index');
    }

    public function update(Request $request): RedirectResponse
    {
        // Placeholder for future CMS-style storage
        return back()->with('status', 'Content update scaffolding is ready. Connect to storage to persist changes.');
    }
}
