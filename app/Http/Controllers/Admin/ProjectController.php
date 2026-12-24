<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects
     */
    public function index(): Response
    {
        $projects = Project::withoutBlob()->ordered()->get();

        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new project
     */
    public function create(): Response
    {
        $categories = Project::distinct()->pluck('category')->filter()->values();

        return Inertia::render('Admin/Projects/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created project
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'github_link' => 'nullable|url|max:255',
            'demo_link' => 'nullable|url|max:255',
            'category' => 'nullable|string|max:100',
            'completion_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $base64 = base64_encode(file_get_contents($file->path()));
            $mime = $file->getClientMimeType();
            $validated['image'] = 'data:' . $mime . ';base64,' . $base64;
        }

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Show the form for editing a project
     */
    public function edit(int $project): Response
    {
        $projectModel = Project::withoutBlob()->findOrFail($project);
        $categories = Project::distinct()->pluck('category')->filter()->values();

        return Inertia::render('Admin/Projects/Edit', [
            'project' => $projectModel,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified project
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'github_link' => 'nullable|url|max:255',
            'demo_link' => 'nullable|url|max:255',
            'category' => 'nullable|string|max:100',
            'completion_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($project->image && !str_starts_with($project->image, 'data:')) {
                Storage::disk('public')->delete($project->image);
            }
            $file = $request->file('image');
            $base64 = base64_encode(file_get_contents($file->path()));
            $mime = $file->getClientMimeType();
            $validated['image'] = 'data:' . $mime . ';base64,' . $base64;
        } else {
            unset($validated['image']);
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project
     */
    public function destroy(Project $project): RedirectResponse
    {
        if ($project->image && !str_starts_with($project->image, 'data:')) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    /**
     * Delete the project image
     */
    public function deleteImage(Project $project): RedirectResponse
    {
        if ($project->image) {
            if (!str_starts_with($project->image, 'data:')) {
                Storage::disk('public')->delete($project->image);
            }
            $project->update(['image' => null]);
        }

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Image deleted successfully.');
    }
}
