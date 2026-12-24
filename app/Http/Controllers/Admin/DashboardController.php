<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\SiteSetting;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index(): Response
    {
        // Consolidate counts into single ANSI-SQL queries per table (works on MySQL, PostgreSQL/Supabase, and SQLite)
        $eduCounts = Education::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active')->first();
        $expCounts = Experience::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active')->first();
        $skillCounts = Skill::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active')->first();
        $projCounts = Project::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active, COALESCE(SUM(CASE WHEN is_featured THEN 1 ELSE 0 END), 0) as featured')->first();
        $certCounts = Certification::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active')->first();
        $socialCounts = SocialLink::selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_active THEN 1 ELSE 0 END), 0) as active')->first();

        $stats = [
            'education' => [
                'total' => (int) ($eduCounts->total ?? 0),
                'active' => (int) ($eduCounts->active ?? 0),
            ],
            'experiences' => [
                'total' => (int) ($expCounts->total ?? 0),
                'active' => (int) ($expCounts->active ?? 0),
            ],
            'skills' => [
                'total' => (int) ($skillCounts->total ?? 0),
                'active' => (int) ($skillCounts->active ?? 0),
            ],
            'projects' => [
                'total' => (int) ($projCounts->total ?? 0),
                'active' => (int) ($projCounts->active ?? 0),
                'featured' => (int) ($projCounts->featured ?? 0),
            ],
            'certifications' => [
                'total' => (int) ($certCounts->total ?? 0),
                'active' => (int) ($certCounts->active ?? 0),
            ],
            'socialLinks' => [
                'total' => (int) ($socialCounts->total ?? 0),
                'active' => (int) ($socialCounts->active ?? 0),
            ],
        ];

        $profile = Profile::summary()->first();
        
        // Calculate profile completion percentage without transferring multi-MB base64 blobs
        $profileCompletion = 0;
        if ($profile) {
            $textFields = ['full_name', 'headline', 'short_intro', 'biography', 'email', 'phone', 'location'];
            $filled = 0;
            foreach ($textFields as $field) {
                if (!empty($profile->$field)) {
                    $filled++;
                }
            }
            if (!empty($profile->getAttributes()['has_photo'])) {
                $filled++;
            }
            if (!empty($profile->getAttributes()['has_cv'])) {
                $filled++;
            }
            $profileCompletion = round(($filled / 9) * 100);
        }

        // Fetch recent items for tabs without fetching LONGTEXT base64 columns
        $recentProjects = Project::withoutBlob()->latest()->take(5)->get();
        $recentExperiences = Experience::latest()->take(5)->get();
        $recentSkills = Skill::withoutBlob()->latest()->take(5)->get();
        $recentCertifications = Certification::withoutBlob()->latest()->take(5)->get();

        $memo = SiteSetting::get('admin_memo', '');

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'profile' => $profile,
            'profileCompletion' => $profileCompletion,
            'recentProjects' => $recentProjects,
            'recentExperiences' => $recentExperiences,
            'recentSkills' => $recentSkills,
            'recentCertifications' => $recentCertifications,
            'memo' => $memo,
        ]);
    }

    /**
     * Update the dashboard scratchpad memo.
     */
    public function updateMemo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'memo' => 'nullable|string|max:5000',
        ]);

        SiteSetting::set('admin_memo', $validated['memo'] ?? '', 'text');

        return back()->with('success', 'Memo updated successfully.');
    }
}
