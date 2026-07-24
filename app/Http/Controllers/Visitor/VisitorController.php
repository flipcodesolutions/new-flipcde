<?php

namespace App\Http\Controllers\Visitor;

use App\Helpers\BlogPresenter;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\Contact;
use App\Models\NewsLetters;
use App\Models\Projects;
use App\Models\Services;
use App\Models\Technology;
use App\Services\LocalSeoService;
use App\Services\ServiceService;
use App\Services\TechnologyService;
use Illuminate\Support\Facades\Cache;
use App\Mail\CareerApplicationSubmitted;
use App\Mail\ContactFormSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VisitorController extends Controller
{
    //

    public function home(ServiceService $serviceService, TechnologyService $technologyService)
    {
        $services = $serviceService->getHomeServices();
        $technology = $technologyService->getActiveTechnologies();

        return view('Visitor.home.home', compact('services', 'technology'));
    }
    public function about()
    {
        return view('Visitor.about.about');
    }
    public function project()
    {
        $projects = Cache::remember('visitor_projects', now()->addHours(6), function () {
            return Projects::query()
                ->select(['id', 'title', 'image', 'image_mobile', 'platform', 'status', 'detail'])
                ->where(function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                })
                ->orderByDesc('id')
                ->get();
        });

        return view('Visitor.project.project', compact('projects'));
    }

    public function projectDetail(int $id)
    {
        $project = Cache::remember("visitor_project_{$id}", now()->addHours(6), function () use ($id) {
            return Projects::query()
                ->select([
                    'id', 'title', 'platform', 'status',
                    'image', 'image_mobile', 'image_seo', 'image_social_media',
                    'detail', 'detail_mobile', 'detail_seo', 'detail_social_media',
                ])
                ->findOrFail($id);
        });

        $html = view('Visitor.project._modal_content', compact('project'))->render();

        return response()->json(['html' => $html]);
    }
    public function career()
    {
        $careers = Cache::remember('visitor_careers', now()->addHours(6), function () {
            return Career::query()->select(['id', 'title', 'detail', 'created_at'])->orderByDesc('id')->get();
        });
        return view('Visitor.career.career', compact('careers'));
    }

    public function careerApply(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'city' => 'required|string|max:100',
            'position' => 'required|string|max:200',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'fullname.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'city.required' => 'Please enter your city.',
            'position.required' => 'Please enter the position you are applying for.',
            'cv.required' => 'Please upload your CV.',
            'cv.mimes' => 'CV must be a PDF, DOC, or DOCX file.',
        ]);

        $cvPath = $request->file('cv')->store('career-cvs', 'public');

        $application = CareerApplication::create([
            'full_name' => $validated['fullname'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'position' => $validated['position'],
            'cv_path' => $cvPath,
        ]);

        $recipients = config('contact.notification_recipients', []);
        if ($recipients !== []) {
            try {
                Mail::to($recipients)->send(new CareerApplicationSubmitted($application));
            } catch (\Throwable $e) {
                Log::error('Career application notification email failed.', [
                    'message' => $e->getMessage(),
                    'career_application_id' => $application->id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Thank you! Your application has been submitted successfully.');
    }

    public function blog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', '');
        $tag = (string) $request->query('tag', '');
        $sort = (string) $request->query('sort', 'latest');
        $page = max(1, (int) $request->query('page', 1));

        $filters = compact('search', 'category', 'tag', 'sort');
        $hasFilters = $search !== '' || $category !== '' || $tag !== '' || $sort !== 'latest';

        $cacheKey = 'visitor_blogs_v2_' . md5(json_encode([$search, $category, $tag, $sort, $page]));

        $payload = Cache::remember($cacheKey, now()->addMinutes($hasFilters ? 15 : 120), function () use ($search, $category, $tag, $sort, $page) {
            $query = Blog::query()->select(['id', 'title', 'slug', 'image', 'detail', 'created_at']);

            if ($search !== '') {
                $query->where(function ($builder) use ($search) {
                    $builder->where('title', 'like', '%' . $search . '%')
                        ->orWhere('detail', 'like', '%' . $search . '%');
                });
            }

            if ($category !== '' && array_key_exists($category, BlogPresenter::CATEGORIES)) {
                BlogPresenter::applyCategoryScope($query, $category);
            }

            if ($tag !== '') {
                BlogPresenter::applyTagScope($query, $tag);
            }

            if ($sort === 'popular') {
                $query->orderByRaw('(id * 47 + CHAR_LENGTH(detail)) DESC');
            } elseif ($sort === 'trending') {
                $query->orderByDesc('created_at')->orderByDesc('id');
            } else {
                $query->orderByDesc('id');
            }

            $blogs = $query->paginate(9)->withQueryString();

            $featured = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->first();

            $featuredPosts = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->limit(3)
                ->get();

            $trending = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->limit(5)
                ->get()
                ->sortByDesc(fn (Blog $blog) => BlogPresenter::trendingScore($blog))
                ->values();

            $recent = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            return compact('blogs', 'featured', 'featuredPosts', 'trending', 'recent');
        });

        $categoryCounts = Cache::remember('visitor_blog_category_counts', now()->addHours(6), fn () => BlogPresenter::categoryCounts());

        return view('Visitor.blog.blog', array_merge($payload, [
            'filters' => $filters,
            'hasFilters' => $hasFilters,
            'categoryCounts' => $categoryCounts,
            'tags' => BlogPresenter::TAGS,
        ]));
    }

    public function blogDetail($slug)
    {
        $blog = Cache::remember("visitor_blog_{$slug}", now()->addHours(6), function () use ($slug) {
            return Blog::where('slug', $slug)->firstOrFail();
        });

        $sidebarData = Cache::remember('visitor_blog_detail_sidebar_v1', now()->addHours(2), function () {
            $recent = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            $popular = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByRaw('(id * 47 + CHAR_LENGTH(detail)) DESC')
                ->limit(5)
                ->get();

            $trending = Blog::query()
                ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
                ->orderByDesc('id')
                ->limit(8)
                ->get()
                ->sortByDesc(fn (Blog $item) => BlogPresenter::trendingScore($item))
                ->values()
                ->take(5);

            return compact('recent', 'popular', 'trending');
        });

        $related = Blog::query()
            ->select(['id', 'title', 'slug', 'image', 'detail', 'created_at'])
            ->where('id', '!=', $blog->id)
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $prev = Blog::query()
            ->select(['id', 'title', 'slug'])
            ->where('id', '<', $blog->id)
            ->orderByDesc('id')
            ->first();

        $next = Blog::query()
            ->select(['id', 'title', 'slug'])
            ->where('id', '>', $blog->id)
            ->orderBy('id')
            ->first();

        $categoryCounts = Cache::remember('visitor_blog_category_counts', now()->addHours(6), fn () => BlogPresenter::categoryCounts());

        $toc = BlogPresenter::tableOfContents($blog->detail);
        $content = BlogPresenter::contentWithHeadingIds($blog->detail);

        return view('Visitor.blog.blogDetail', array_merge($sidebarData, [
            'blog' => $blog,
            'content' => $content,
            'toc' => $toc,
            'related' => $related,
            'prev' => $prev,
            'next' => $next,
            'categoryCounts' => $categoryCounts,
            'tags' => BlogPresenter::TAGS,
            'blogTags' => BlogPresenter::tags($blog),
            'filters' => ['category' => '', 'tag' => ''],
        ]));
    }

    public function contact()
    {
        return view('Visitor.contact.contact');
    }
    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:100',
            'lastName'  => 'required|string|max:100',
            'email'     => 'required|email|max:150',
            'phone'     => 'required|regex:/^[0-9]{10,15}$/',
            'subject'   => 'required|string|max:150',
            'message'   => 'required|string|max:1000',
            'g-recaptcha-response' => 'required|string',
        ], [
            'firstName.required' => 'Please enter your first name.',
            'lastName.required'  => 'Please enter your last name.',
            'email.required'     => 'Please enter your email address.',
            'email.email'        => 'Please enter a valid email address.',
            'phone.required'     => 'Please enter your phone number.',
            'subject.required'   => 'Please enter a subject.',
            'message.required'   => 'Please enter your message.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $recaptchaSecret = config('services.recaptcha.secret_key');
        if (!empty($recaptchaSecret)) {
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecret,
                'response' => $validated['g-recaptcha-response'],
                'remoteip' => $request->ip(),
            ]);

            $recaptchaPassed = (bool) data_get($recaptchaResponse->json(), 'success', false);
            if (!$recaptchaPassed) {
                return back()
                    ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])
                    ->withInput();
            }
        }

        $contact = new Contact();
        $contact->firstName = $request->firstName;
        $contact->lastName = $request->lastName;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        $recipients = config('contact.notification_recipients', []);
        if ($recipients !== []) {
            try {
                Mail::to($recipients)->send(new ContactFormSubmitted($contact));
            } catch (\Throwable $e) {
                Log::error('Contact form notification email failed.', [
                    'message' => $e->getMessage(),
                    'contact_id' => $contact->id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
    }

    public function newsletterSubscribe(Request $request)
    {
        $validated = $request->validateWithBag('newsletter', [
            'email' => 'required|email|max:150|unique:newsletters,email',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already subscribed.',
        ]);

        NewsLetters::create([
            'email' => $validated['email'],
        ]);

        return redirect()->back()->with('newsletter_success', 'Thanks for subscribing to our newsletter.');
    }

    public function service($slug)
    {
        $service = Cache::remember("visitor_service_{$slug}", now()->addHours(6), function () use ($slug) {
            return Services::where('slug', $slug)->firstOrFail();
        });

        return view('Visitor.service.service', compact('service'));
    }

    public function technology($slug)
    {
        $technology = Cache::remember("visitor_technology_{$slug}", now()->addHours(6), function () use ($slug) {
            return Technology::where('slug', $slug)->firstOrFail();
        });

        return view('Visitor.technology.technology', compact('technology'));
    }

    public function locations(LocalSeoService $localSeoService)
    {
        $pages = $localSeoService->allPages();

        return view('Visitor.local.index', compact('pages'));
    }

    public function localPage(string $slug, LocalSeoService $localSeoService)
    {
        $page = $localSeoService->getPage($slug);

        if (!$page) {
            abort(404);
        }

        $related = $localSeoService->relatedPages($page);
        $structuredDataSchemas = $localSeoService->structuredDataSchemas($page);

        return view('Visitor.local.page', compact('page', 'related', 'structuredDataSchemas'));
    }
}
