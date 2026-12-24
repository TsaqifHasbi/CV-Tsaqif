<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Get common data for all pages (excludes multi-MB base64 blobs from DB & JSON)
     */
    private function getCommonData(): array
    {
        return [
            'profile' => Profile::summary()->first(),
            'socialLinks' => SocialLink::active()->ordered()->get(),
        ];
    }

    /**
     * Display the Home/Hero page
     */
    public function index(): Response
    {
        $data = $this->getCommonData();

        return Inertia::render('Public/Home', $data);
    }

    /**
     * Display the About page
     */
    public function about(): Response
    {
        $data = $this->getCommonData();

        return Inertia::render('Public/About', $data);
    }

    /**
     * Display the Education & Skills page
     */
    public function education(): Response
    {
        $data = $this->getCommonData();
        $data['education'] = Education::active()->ordered()->get();

        // Fetch categories and all active skills in 2 lightweight queries (no N+1, no LONGTEXT base64 blobs)
        $categories = \App\Models\SkillCategory::orderBy('order', 'asc')->get();
        $allSkills = Skill::withoutBlob()
            ->active()
            ->ordered()
            ->get()
            ->groupBy('category');

        $skillsGrouped = [];
        $toolsGrouped = [];
        $knownCategoryNames = [];

        foreach ($categories as $cat) {
            $knownCategoryNames[$cat->name] = true;
            $catSkills = $allSkills->get($cat->name);

            if (!$catSkills || $catSkills->isEmpty()) {
                continue;
            }

            if ($cat->type === 'tool') {
                $toolsGrouped[$cat->name] = $catSkills->values()->toArray();
            } else {
                $skillsGrouped[$cat->name] = $catSkills->values()->toArray();
            }
        }

        // Include any active skills whose category hasn't been registered in skill_categories yet without writing on GET
        foreach ($allSkills as $categoryName => $catSkills) {
            if ($categoryName && !isset($knownCategoryNames[$categoryName]) && $catSkills->isNotEmpty()) {
                $skillsGrouped[$categoryName] = $catSkills->values()->toArray();
            }
        }

        $data['skills'] = $skillsGrouped;
        $data['tools'] = $toolsGrouped;

        return Inertia::render('Public/Education', $data);
    }

    /**
     * Display the Experience, Projects & Certifications page
     */
    public function experience(): Response
    {
        $data = $this->getCommonData();
        $data['experiences'] = Experience::active()->ordered()->get();
        $data['projects'] = Project::withoutBlob()->active()->ordered()->get();
        $data['certifications'] = Certification::withoutBlob()
            ->where(function ($q) {
                // Show active certifications (no expiry or not yet expired)
                $q->where('is_active', true)
                // Also show expired certifications (have valid_until date that has passed)
                ->orWhere(function ($q2) {
                    $q2->whereNotNull('valid_until')
                       ->where('valid_until', '<', now()->toDateString());
                });
            })
            ->ordered()
            ->get();

        return Inertia::render('Public/Experience', $data);
    }

    /**
     * Display the Contact page
     */
    public function contact(): Response
    {
        $data = $this->getCommonData();

        return Inertia::render('Public/Contact', $data);
    }

    /**
     * Helper method to serve binary file/image from DB column with aggressive Edge CDN caching
     */
    private function serveBinaryFromDatabase(?string $binaryContent, string $defaultMime = 'image/png', ?string $inlineFilename = null): \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Routing\ResponseFactory
    {
        if (!$binaryContent) {
            abort(404);
        }

        // If it's a URL or path, redirect directly
        if (str_starts_with($binaryContent, 'http://') || str_starts_with($binaryContent, 'https://') || str_starts_with($binaryContent, '/')) {
            return redirect($binaryContent);
        }

        $cacheHeader = 'public, max-age=31536000, s-maxage=31536000, immutable';
        $headers = [
            'Cache-Control' => $cacheHeader,
            'CDN-Cache-Control' => $cacheHeader,
            'Vercel-CDN-Cache-Control' => $cacheHeader,
        ];

        if ($inlineFilename) {
            $headers['Content-Disposition'] = 'inline; filename="' . $inlineFilename . '"';
        }

        // Match data URI scheme e.g. data:image/svg+xml;base64,... or data:application/pdf;base64,...
        if (preg_match('/^data:([^;]+);base64,(.+)$/s', $binaryContent, $matches)) {
            $mime = trim($matches[1]);
            $data = base64_decode($matches[2]);
            $headers['Content-Type'] = $mime;

            return response($data, 200, $headers);
        }

        // Raw SVG markup
        if (str_starts_with(trim($binaryContent), '<svg')) {
            $headers['Content-Type'] = 'image/svg+xml';
            return response($binaryContent, 200, $headers);
        }

        // Raw base64 content
        $decoded = base64_decode($binaryContent, true);
        if ($decoded !== false && !empty($decoded)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($decoded) ?: $defaultMime;
            $headers['Content-Type'] = $mime;
            return response($decoded, 200, $headers);
        }

        abort(404);
    }

    /**
     * Serve profile photo from DB without loading cv_file
     */
    public function serveProfilePhoto()
    {
        $photo = Profile::query()->value('profile_photo');
        \Illuminate\Support\Facades\DB::disconnect();

        return $this->serveBinaryFromDatabase($photo, 'image/jpeg');
    }

    /**
     * Serve profile CV PDF from DB without loading profile_photo
     */
    public function serveProfileCv()
    {
        $profile = Profile::query()->select(['full_name', 'cv_file'])->first();
        \Illuminate\Support\Facades\DB::disconnect();

        $filename = 'CV of ' . ($profile?->full_name ?: 'Portfolio') . '.pdf';
        return $this->serveBinaryFromDatabase($profile?->cv_file, 'application/pdf', $filename);
    }

    /**
     * Serve a skill logo by ID (queries only the logo column & closes DB connection immediately)
     */
    public function serveSkillLogo(int $skill)
    {
        $logo = Skill::whereKey($skill)->value('logo');
        \Illuminate\Support\Facades\DB::disconnect();

        return $this->serveBinaryFromDatabase($logo);
    }

    /**
     * Serve a project image by ID (queries only the image column & closes DB connection immediately)
     */
    public function serveProjectImage(int $project)
    {
        $image = Project::whereKey($project)->value('image');
        \Illuminate\Support\Facades\DB::disconnect();

        return $this->serveBinaryFromDatabase($image);
    }

    /**
     * Serve a certification image by ID (queries only the image column & closes DB connection immediately)
     */
    public function serveCertificationImage(int $certification)
    {
        $image = Certification::whereKey($certification)->value('image');
        \Illuminate\Support\Facades\DB::disconnect();

        return $this->serveBinaryFromDatabase($image);
    }

    /**
     * Send Contact Message
     */
    public function sendContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
            '_honey' => 'nullable|string', // Spam protection
        ]);

        if (!empty($validated['_honey'])) {
            return back()->with('error', 'Spam detected.');
        }

        try {
            \Illuminate\Support\Facades\Mail::to('tsaqifhasbi17@gmail.com')
                ->send(new \App\Mail\ContactMessage($validated));

            return back()->with('success', 'Your message has been sent successfully! I will get back to you as soon as possible.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact form error: ' . $e->getMessage());
            return back()->with('error', 'Sorry, an error occurred while sending your message. Please try again later.');
        }
    }
}
