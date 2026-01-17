<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $items = GalleryItem::orderBy('display_order')->get();
        $editing = $request->integer('edit') ? GalleryItem::find($request->integer('edit')) : null;

        return view('admin.gallery.index', compact('items', 'editing'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.gallery.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');

        GalleryItem::create($data);

        return redirect()->route('admin.gallery.index')->with('status', 'Gallery item created');
    }

    public function edit(GalleryItem $gallery): RedirectResponse
    {
        return redirect()->route('admin.gallery.index', ['edit' => $gallery->id]);
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('status', 'Gallery item updated');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('status', 'Gallery item removed');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'media_url' => ['required', 'string', 'max:255'],
            'media_type' => ['required', 'string', 'in:image,video'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['sometimes', 'boolean'],
        ]);
    }
}
