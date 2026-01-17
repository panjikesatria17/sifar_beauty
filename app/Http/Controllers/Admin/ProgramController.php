<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $programs = Program::orderByDesc('is_featured')->orderBy('title')->get();
        $editing = $request->integer('edit') ? Program::find($request->integer('edit')) : null;

        return view('admin.programs.index', compact('programs', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.programs.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'level' => ['nullable', 'string', 'max:100'],
            'duration_weeks' => ['nullable', 'integer', 'min:1', 'max:52'],
            'price' => ['required', 'numeric', 'min:0'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program created');
    }

    public function edit(Program $program): RedirectResponse
    {
        return redirect()->route('admin.programs.index', ['edit' => $program->id]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'level' => ['nullable', 'string', 'max:100'],
            'duration_weeks' => ['nullable', 'integer', 'min:1', 'max:52'],
            'price' => ['required', 'numeric', 'min:0'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program updated');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Program removed');
    }
}
