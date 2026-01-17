<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberEnrollment;
use App\Models\User;
use App\Models\Membership;
use App\Models\ClassSchedule;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = MemberEnrollment::with(['user', 'membership'])
            ->orderBy('end_date', 'asc')
            ->paginate(20);

        $members = User::where('id', '!=', 1)->get(); // Exclude admin
        $memberships = Membership::all();
        $schedules = ClassSchedule::all();
        $editing = null;

        return view('admin.enrollments.index', compact('enrollments', 'members', 'memberships', 'schedules', 'editing'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'membership_id' => 'required|exists:memberships,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired,cancelled',
            'price_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        MemberEnrollment::create($validated);

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created successfully');
    }

    public function update(Request $request, MemberEnrollment $enrollment)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'membership_id' => 'required|exists:memberships,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired,cancelled',
            'price_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $enrollment->update($validated);

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment updated successfully');
    }

    public function destroy(MemberEnrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment deleted successfully');
    }

    public function addSchedule(Request $request, MemberEnrollment $enrollment)
    {
        $validated = $request->validate([
            'class_schedule_id' => 'required|exists:class_schedules,id',
        ]);

        // Check if already enrolled
        \App\Models\MemberSchedule::firstOrCreate([
            'user_id' => $enrollment->user_id,
            'class_schedule_id' => $validated['class_schedule_id'],
        ]);

        return redirect()->route('admin.enrollments.index')->with('success', 'Class added to member schedule');
    }

    public function removeSchedule(\App\Models\MemberSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.enrollments.index')->with('success', 'Class removed from member schedule');
    }
}
