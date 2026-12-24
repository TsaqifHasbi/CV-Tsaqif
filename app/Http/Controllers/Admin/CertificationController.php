<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController extends Controller
{
    /**
     * Display a listing of certifications
     */
    public function index(): Response
    {
        $certifications = Certification::withoutBlob()->ordered()->get();

        return Inertia::render('Admin/Certifications/Index', [
            'certifications' => $certifications,
        ]);
    }

    /**
     * Show the form for creating a new certification
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Certifications/Create');
    }

    /**
     * Store a newly created certification
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|string|max:10',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['order'] = $validated['order'] ?? 0;

        // Auto-determine is_active based on validity period
        if (!empty($validated['valid_until'])) {
            $validated['is_active'] = Carbon::parse($validated['valid_until'])->greaterThanOrEqualTo(Carbon::today());
        } else {
            $validated['is_active'] = $request->boolean('is_active', true);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $base64 = base64_encode(file_get_contents($file->path()));
            $mime = $file->getClientMimeType();
            $validated['image'] = 'data:' . $mime . ';base64,' . $base64;
        }

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Certification created successfully.');
    }

    /**
     * Show the form for editing a certification
     */
    public function edit(int $certification): Response
    {
        $certificationModel = Certification::withoutBlob()->findOrFail($certification);

        return Inertia::render('Admin/Certifications/Edit', [
            'certification' => $certificationModel,
        ]);
    }

    /**
     * Update the specified certification
     */
    public function update(Request $request, Certification $certification): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|string|max:10',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Auto-determine is_active based on validity period
        if (!empty($validated['valid_until'])) {
            $validated['is_active'] = Carbon::parse($validated['valid_until'])->greaterThanOrEqualTo(Carbon::today());
        } else {
            $validated['is_active'] = $request->boolean('is_active', true);
        }

        if ($request->hasFile('image')) {
            if ($certification->image && !str_starts_with($certification->image, 'data:')) {
                Storage::disk('public')->delete($certification->image);
            }
            $file = $request->file('image');
            $base64 = base64_encode(file_get_contents($file->path()));
            $mime = $file->getClientMimeType();
            $validated['image'] = 'data:' . $mime . ';base64,' . $base64;
        } else {
            unset($validated['image']);
        }

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Certification updated successfully.');
    }

    /**
     * Remove the specified certification
     */
    public function destroy(Certification $certification): RedirectResponse
    {
        if ($certification->image && !str_starts_with($certification->image, 'data:')) {
            Storage::disk('public')->delete($certification->image);
        }

        $certification->delete();

        return redirect()->route('admin.certifications.index')->with('success', 'Certification deleted successfully.');
    }

    /**
     * Delete the certification image
     */
    public function deleteImage(Certification $certification): RedirectResponse
    {
        if ($certification->image) {
            if (!str_starts_with($certification->image, 'data:')) {
                Storage::disk('public')->delete($certification->image);
            }
            $certification->update(['image' => null]);
        }

        return redirect()->route('admin.certifications.edit', $certification)->with('success', 'Image deleted successfully.');
    }
}
