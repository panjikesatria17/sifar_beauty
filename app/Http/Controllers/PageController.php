<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\GalleryItem;
use App\Models\Membership;
use App\Models\Program;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

class PageController extends Controller
{
    public function home()
    {
        return $this->page('home');
    }

    public function about()
    {
        return $this->page('about');
    }

    public function programs()
    {
        return $this->page('programs');
    }

    public function schedule()
    {
        return $this->page('schedule');
    }

    public function membership()
    {
        return $this->page('membership');
    }

    public function gallery()
    {
        return $this->page('gallery');
    }

    public function testimonials()
    {
        return $this->page('testimonials');
    }

    public function contact()
    {
        return $this->page('contact');
    }

    private function page(string $activeSection)
    {
        $programs = Program::query()->orderByDesc('is_featured')->orderBy('title')->get();
        $schedules = ClassSchedule::with('program')->orderBy('day_of_week')->orderBy('start_time')->get();
        $memberships = Membership::orderByDesc('is_featured')->orderBy('price_monthly')->get();
        $galleryItems = GalleryItem::where('is_visible', true)->orderBy('display_order')->take(12)->get();
        $testimonials = Testimonial::orderByDesc('is_featured')->orderByDesc('published_at')->take(6)->get();

        return view('pages.home', [
            'activeSection' => $activeSection,
            'programs' => $programs,
            'schedules' => $this->groupSchedules($schedules),
            'memberships' => $memberships,
            'galleryItems' => $galleryItems,
            'testimonials' => $testimonials,
        ]);
    }

    private function groupSchedules(Collection $schedules): Collection
    {
        return $schedules->groupBy(fn ($item) => strtolower($item->day_of_week));
    }
}
