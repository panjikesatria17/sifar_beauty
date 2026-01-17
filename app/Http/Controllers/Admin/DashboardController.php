<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Membership;
use App\Models\PaymentTransaction;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\MemberEnrollment;
use App\Models\MemberRegistration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMembers = User::where('id', '!=', 1)->count();
        $activeEnrollments = MemberEnrollment::where('status', 'active')->count();
        $expiringSoon = MemberEnrollment::where('status', 'active')
            ->whereDate('end_date', '<=', now()->addDays(7))
            ->count();
        $pendingRegistrations = MemberRegistration::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'totalMembers' => $totalMembers,
            'activeEnrollments' => $activeEnrollments,
            'expiringSoon' => $expiringSoon,
            'pendingRegistrations' => $pendingRegistrations,
            'programCount' => Program::count(),
            'scheduleCount' => ClassSchedule::count(),
            'membershipCount' => Membership::count(),
            'testimonialCount' => Testimonial::count(),
            'recentEnrollments' => MemberEnrollment::with(['user', 'membership'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
