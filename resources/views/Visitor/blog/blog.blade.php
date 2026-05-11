 @extends('Visitor.layouts.app')
 @section('title', 'Blog | Mobile App, Web App, CRM & Ecommerce Insights')
 @section('meta_description', "Explore FlipCode Solutions' blog for insights on mobile application development, web
     application development, CRM portals, custom software development, and ecommerce website growth.")
 @section('meta_keywords', 'mobile application blog, web application blog, CRM development insights, custom software
     development articles, ecommerce website tips, FlipCode Solutions blog')
 @section('og_title', 'Our Blog - FlipCode Solutions | Tech Insights & Industry News')
 @section('og_description', "Stay updated with FlipCode Solutions' latest blogs on technology, software development, and
     IT solutions.")
 @section('og_image', asset('images/blog-banner.jpg'))
 @section('twitter_title', 'Our Blog - FlipCode Solutions | Tech Insights & Updates')
 @section('twitter_description', 'Discover tech blogs, tutorials, and insights from FlipCode Solutions - your trusted IT
     partner.')
 @section('twitter_image', asset('images/blog-banner.jpg'))
 @section('content')
     <style>
         .newsletter-toast-wrap {
             position: fixed;
             top: 1rem;
             right: 1rem;
             z-index: 99999;
             display: flex;
             flex-direction: column;
             gap: .5rem;
         }

         .newsletter-toast {
             min-width: 260px;
             max-width: 360px;
             border-radius: .5rem;
             color: #fff;
             padding: .75rem 1rem;
             box-shadow: 0 10px 25px rgba(0, 0, 0, .2);
             animation: newsletter-slide-in .25s ease-out;
         }

         .newsletter-toast-success {
             background: #16a34a;
         }

         .newsletter-toast-error {
             background: #dc2626;
         }

         @keyframes newsletter-slide-in {
             from {
                 opacity: 0;
                 transform: translateY(-8px);
             }

             to {
                 opacity: 1;
                 transform: translateY(0);
             }
         }
     </style>
     <main>


         <!-- Page Banner -->
         <section class="section"
             style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/blog-banner.jpg') center/cover no-repeat; padding: 100px 0;">
             <div class="container text-center">
                 <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Our Blog</h1>
                 <p style="color: white; max-width: 600px; margin: 0 auto;">
                     Stay ahead with insights, expert tips, and the latest in technology and IT solutions.
                 </p>
             </div>
         </section>

         <!-- Blog Posts Section -->
         <section class="section">
             <div class="container">
                 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                     @foreach ($blogs as $blog)
                         <!-- Blog Post 1 -->
                         <article
                             class="card overflow-hidden rounded-lg border border-primary transform transition-transform duration-300 hover:scale-105 hover:shadow-lg">
                             <div class="relative aspect-w-16 aspect-h-9">
                                 <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}"
                                     class="w-full h-48 object-cover">
                             </div>
                             <div class="card-body p-6">
                                 <div class="flex items-center text-sm text-gray-500 mb-3">
                                     <i class="fas fa-calendar-alt mr-2" aria-hidden="true"></i>
                                     <time datetime="{{ $blog->created_at->diffForHumans() }}">
                                         {{ $blog->created_at->diffForHumans() }}
                                     </time>

                                 </div>
                                 <h3 class="text-xl font-bold mb-3 text-gray-800">
                                     {{ $blog->title }}
                                 </h3>
                                 <p class="text-gray-600 mb-4">
                                     {{ Str::limit(strip_tags($blog->detail), 100, '...') }}
                                 </p>
                                 <a href="{{ route('visitor.blogdetail', $blog->slug) }}"
                                     class="text-primary font-semibold hover:text-primary/80 transition-colors duration-300">
                                     Read More <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                                 </a>
                             </div>
                         </article>
                     @endforeach
                 </div>

                 <!-- Pagination -->
                 <div class="flex justify-center mt-12">
                     <nav class="flex items-center space-x-2" aria-label="Pagination">
                         <!-- Pagination -->
                         @if ($blogs->hasPages())
                             <div class="flex justify-center mt-12">
                                 {{ $blogs->links('pagination::tailwind') }}
                             </div>
                         @endif

                     </nav>
                 </div>
             </div>
         </section>


         <!-- Newsletter Section -->
         <section class="section" style="background-color: #f9f9f9;">
             <div class="container">
                 <div class="text-center mb-8">
                     <h3 class="section-subtitle">Stay Updated</h3>
                     <h2 class="section-title">Subscribe to Our Newsletter</h2>
                     <p class="text-lg text-gray-600 max-w-2xl mx-auto">Get the latest blog posts, tech insights, and
                         industry news
                         delivered directly to your inbox.</p>
                 </div>

                 <form id="newsletterForm" action="{{ route('visitor.newsletterSubscribe') }}" method="POST"
                     class="max-w-md mx-auto" data-newsletter-form>
                     @csrf
                     <div class="flex gap-4">
                         <input type="email" name="email" value="{{ old('email') }}" placeholder="Your Email Address"
                             required
                             class="w-full px-4 py-3 border rounded-md @error('email', 'newsletter') border-red-500 @enderror"
                             style="border-color: #ddd;">
                         <button type="submit" class="btn btn-primary whitespace-nowrap" data-newsletter-submit>
                             <span data-newsletter-btn-text>Subscribe</span>
                             <span data-newsletter-btn-loader class="hidden">
                                 <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Subscribing...
                             </span>
                         </button>
                     </div>
                     {{-- @error('email', 'newsletter')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror --}}
                 </form>
             </div>
         </section>
     </main>
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             function showNewsletterToast(message, type) {
                 if (!message) return;
                 let wrap = document.querySelector('.newsletter-toast-wrap');
                 if (!wrap) {
                     wrap = document.createElement('div');
                     wrap.className = 'newsletter-toast-wrap';
                     document.body.appendChild(wrap);
                 }
                 const toast = document.createElement('div');
                 toast.className = 'newsletter-toast ' + (type === 'error' ? 'newsletter-toast-error' :
                     'newsletter-toast-success');
                 toast.textContent = message;
                 wrap.appendChild(toast);
                 window.setTimeout(function() {
                     toast.remove();
                     if (!wrap.childElementCount) wrap.remove();
                 }, 3500);
             }

             const form = document.querySelector('[data-newsletter-form]');
             if (form) {
                 form.addEventListener('submit', function() {
                     const btn = form.querySelector('[data-newsletter-submit]');
                     const txt = form.querySelector('[data-newsletter-btn-text]');
                     const loader = form.querySelector('[data-newsletter-btn-loader]');
                     if (btn) btn.disabled = true;
                     if (txt) txt.classList.add('hidden');
                     if (loader) loader.classList.remove('hidden');
                 });
             }

             @if (session('newsletter_success'))
                 showNewsletterToast(@json(session('newsletter_success')), 'success');
             @endif
             @if ($errors->newsletter->has('email'))
                 showNewsletterToast(@json($errors->newsletter->first('email')), 'error');
             @endif
         });
     </script>
 @endsection
