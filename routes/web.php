<?php

use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\TechnologyController;
use App\Models\Blog;
use App\Models\Services;
use App\Models\Technology;
use App\Http\Controllers\Visitor\VisitorController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

Route::middleware('auth')->get('cache', function () {
    $exitCode = Artisan::call('optimize:clear');

    if ($exitCode !== 0) {
        return "Something went wrong while clearing cache!";
    }

    return "Cache cleared successfully!";
});



// Visitor Routes
Route::get('/', [VisitorController::class, 'home'])->name('visitor.home');
Route::get('/about', [VisitorController::class, 'about'])->name('visitor.about');
Route::get('/our-work', [VisitorController::class, 'project'])->name('visitor.project');
Route::get('/api/visitor/projects/{id}', [VisitorController::class, 'projectDetail'])->whereNumber('id')->name('visitor.project.detail');
Route::get('/career', [VisitorController::class, 'career'])->name('visitor.career');
Route::post('/career/apply', [VisitorController::class, 'careerApply'])->name('visitor.careerApply');
Route::get('/service/{slug}', [VisitorController::class, 'service'])->name('visitor.service');
Route::get('/technology/{slug}', [VisitorController::class, 'technology'])->name('visitor.technology');
Route::get('/blogs', [VisitorController::class, 'blog'])->name('visitor.blog');
Route::get('/blog-detail/{id}', [VisitorController::class, 'blogDetail'])->name('visitor.blogdetail');
Route::get('/contact', [VisitorController::class, 'contact'])->name('visitor.contact');
Route::post('/contact-form', [VisitorController::class, 'contactStore'])->name('visitor.contactStore');
Route::post('/newsletter/subscribe', [VisitorController::class, 'newsletterSubscribe'])->name('visitor.newsletterSubscribe');
Route::get('/locations', [VisitorController::class, 'locations'])->name('visitor.locations');

Route::get('/robots.txt', function () {
    return response(\App\Helpers\SeoPresenter::robotsTxt(), 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('robots');

Route::get('/llms.txt', function () {
    return response(\App\Helpers\SeoPresenter::llmsTxt(), 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('llms');

Route::get('/sitemap.xml', function () {
    $xml = Cache::remember('sitemap_xml', now()->addHours(12), function () {
        $urls = collect([
            ['loc' => route('visitor.home'), 'lastmod' => now()->toDateString(), 'priority' => '1.0'],
            ['loc' => route('visitor.about'), 'lastmod' => now()->toDateString(), 'priority' => '0.9'],
            ['loc' => route('visitor.project'), 'lastmod' => now()->toDateString(), 'priority' => '0.9'],
            ['loc' => route('visitor.career'), 'lastmod' => now()->toDateString(), 'priority' => '0.8'],
            ['loc' => route('visitor.blog'), 'lastmod' => now()->toDateString(), 'priority' => '0.8'],
            ['loc' => route('visitor.contact'), 'lastmod' => now()->toDateString(), 'priority' => '0.9'],
            ['loc' => route('visitor.locations'), 'lastmod' => now()->toDateString(), 'priority' => '0.8'],
        ]);

        $localUrls = collect(array_keys(config('seo_local.pages', [])))
            ->map(fn (string $slug) => [
                'loc' => route('visitor.local', $slug),
                'lastmod' => now()->toDateString(),
                'priority' => '0.85',
            ]);

        $serviceUrls = Services::query()
            ->whereNotNull('slug')
            ->get(['slug', 'updated_at'])
            ->map(fn ($service) => [
                'loc' => route('visitor.service', $service->slug),
                'lastmod' => optional($service->updated_at)->toDateString() ?? now()->toDateString(),
                'priority' => '0.85',
            ]);

        $technologyUrls = Technology::query()
            ->whereNotNull('slug')
            ->get(['slug', 'updated_at'])
            ->map(fn ($technology) => [
                'loc' => route('visitor.technology', $technology->slug),
                'lastmod' => optional($technology->updated_at)->toDateString() ?? now()->toDateString(),
                'priority' => '0.8',
            ]);

        $blogUrls = Blog::query()
            ->whereNotNull('slug')
            ->get(['slug', 'updated_at'])
            ->map(fn ($blog) => [
                'loc' => route('visitor.blogdetail', $blog->slug),
                'lastmod' => optional($blog->updated_at)->toDateString() ?? now()->toDateString(),
                'priority' => '0.75',
            ]);

        $allUrls = $urls
            ->merge($localUrls)
            ->merge($serviceUrls)
            ->merge($technologyUrls)
            ->merge($blogUrls)
            ->values();

        return view('sitemap', ['urls' => $allUrls])->render();
    });

    return response($xml)->header('Content-Type', 'application/xml');
})->name('sitemap');


Auth::routes();

Route::get('/dashboard', function () {
    return view('home');
})->middleware('auth')->name('dashboard');



Route::middleware('auth')->group(function () {
    // Blog routes
    Route::get('/blog/index', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blogs/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blogs/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blogs/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::post('/blogs/update/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/blogs/delete/{id}', [BlogController::class, 'delete'])->name('blog.delete');
    Route::get('/blogs/{id}', [BlogController::class, 'show'])->name('blog.show');

    // Service routes
    Route::get('/services/index', [ServiceController::class, 'index'])->name('service.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('service.create');
    Route::post('/services/store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('/services/edit/{id}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::post('/services/update/{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::delete('/services/delete/{id}', [ServiceController::class, 'delete'])->name('service.delete');
    Route::get('/service/show/{id}', [ServiceController::class, 'show'])->name('service.show');

    // Projects routes
    Route::get('/projects/index', [ProjectsController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectsController::class, 'create'])->name('projects.create');
    Route::post('/projects/store', [ProjectsController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}/edit', [ProjectsController::class, 'edit'])->name('projects.edit');
    Route::post('/projects/{id}', [ProjectsController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [ProjectsController::class, 'delete'])->name('projects.delete');
    Route::get('/projects/show/{id}', [ProjectsController::class, 'show'])->name('projects.show');


    Route::get('technology/index/page', [TechnologyController::class, 'index'])->name('technology.index');
    Route::get('technology/create', [TechnologyController::class, 'create'])->name('technology.create');
    Route::post('technology/store', [TechnologyController::class, 'store'])->name('technology.store');
    Route::get('technology/edit/{id?}', [TechnologyController::class, 'edit'])->name('technology.edit');
    Route::post('technology/update', [TechnologyController::class, 'update'])->name('technology.update');
    Route::get('technology/delete/{id?}', [TechnologyController::class, 'delete'])->name('technology.delete');

    Route::get('career/index', [CareerController::class, 'index'])->name('career.index');
    Route::get('career/create', [CareerController::class, 'create'])->name('career.create');
    Route::post('career/store', [CareerController::class, 'store'])->name('career.store');
    Route::get('career/edit/{id?}', [CareerController::class, 'edit'])->name('career.edit');
    Route::post('career/update', [CareerController::class, 'update'])->name('career.update');
    Route::get('career/delete/{id?}', [CareerController::class, 'delete'])->name('career.delete');
});

// Local SEO landing pages (must be last — slug constraint prevents route conflicts)
Route::get('/{slug}', [VisitorController::class, 'localPage'])
    ->where('slug', implode('|', array_keys(config('seo_local.pages', []))))
    ->name('visitor.local');
