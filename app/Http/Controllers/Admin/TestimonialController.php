<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $testimonials = Testimonial::orderByDesc('published_at')->get();
        $editing = $request->integer('edit') ? Testimonial::find($request->integer('edit')) : null;

        return view('admin.testimonials.index', compact('testimonials', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.testimonials.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');

        // Set published_at to today if not provided
        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial created');
    }

    public function edit(Testimonial $testimonial): RedirectResponse
    {
        return redirect()->route('admin.testimonials.index', ['edit' => $testimonial->id]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial updated');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial removed');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'member_name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string'],
            'rating' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'avatar_url' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);
    }
}
