<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $schedules = ClassSchedule::with('program')->orderBy('day_of_week')->orderBy('start_time')->get();
        $editing = $request->integer('edit') ? ClassSchedule::find($request->integer('edit')) : null;
        $programs = Program::orderBy('title')->get();

        return view('admin.schedules.index', compact('schedules', 'programs', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.schedules.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        ClassSchedule::create($data);

        return redirect()->route('admin.schedules.index')->with('status', 'Schedule created');
    }

    public function edit(ClassSchedule $schedule): RedirectResponse
    {
        return redirect()->route('admin.schedules.index', ['edit' => $schedule->id]);
    }

    public function update(Request $request, ClassSchedule $schedule): RedirectResponse
    {
        $data = $this->validated($request);
        $schedule->update($data);

        return redirect()->route('admin.schedules.index')->with('status', 'Schedule updated');
    }

    public function destroy(ClassSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Schedule removed');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'day_of_week' => ['required', 'string', 'max:15'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'coach_name' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'intensity' => ['nullable', 'string', 'max:60'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
