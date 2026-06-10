<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BannerController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/banners/Index', [
            'banners' => Banner::orderBy('type')
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/banners/Form', [
            'banner' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::create($this->validateBanner($request));

        return redirect()->route('admin.banners.index')
            ->with('toast', ['type' => 'success', 'message' => 'Banner created successfully.']);
    }

    public function edit(Banner $banner): Response
    {
        return Inertia::render('admin/banners/Form', [
            'banner' => $banner,
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->validateBanner($request));

        return redirect()->route('admin.banners.index')
            ->with('toast', ['type' => 'success', 'message' => 'Banner updated successfully.']);
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('toast', ['type' => 'success', 'message' => 'Banner deleted successfully.']);
    }

    private function validateBanner(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:hero,promo',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|string|max:2048',
            'cta_text' => 'nullable|string|max:100',
            'link' => 'nullable|string|max:2048',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }
}
