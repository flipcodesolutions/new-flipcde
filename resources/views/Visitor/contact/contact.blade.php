 @extends('Visitor.layouts.app')
 @section('title', 'Contact FlipCode Solutions - Get in Touch | Web & App Development Company India')
 @section('meta_description',
     'Contact FlipCode Solutions for mobile application development, web application
     development, CRM portal systems, custom software development, and ecommerce website services.')
 @section('meta_keywords',
     'contact FlipCode Solutions, mobile application development company, web application company
     India, CRM portal development, custom software development, ecommerce website development')
 @section('og_title', 'Contact FlipCode Solutions - Web & Mobile App Development Experts')
 @section('og_description',
     'Get in touch with FlipCode Solutions Pvt. Ltd. for web and mobile app development
     services.')
 @section('og_image', asset('images/contact-banner.jpg'))
 @section('twitter_title', 'Contact FlipCode Solutions - Get in Touch')
 @section('twitter_description',
     'Reach out to FlipCode Solutions Pvt. Ltd. for expert software, web, and mobile app
     development services.')
 @section('twitter_image', asset('images/contact-banner.jpg'))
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
         <section class="page-banner section"
             style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/contact-banner.jpg') center/cover no-repeat; padding: 100px 0;">
             <div class="container text-center">
                 <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Contact FlipCode Solutions</h1>
                 <p style="color: white; max-width: 600px; margin: 0 auto;">
                     Let's connect — our team is ready to support your IT needs.
                 </p>
             </div>
         </section>

         <!-- Contact Information -->
         <section class="section">
             <div class="container">
                 <div class="grid md:grid-cols-3 gap-8">
                     <!-- Contact Card 1 -->
                     <div class="card">
                         <div class="card-body text-center">
                             <div class="mb-4">
                                 <i class="fas fa-map-marker-alt fa-3x" class="text-primary"></i>
                             </div>
                             <h3 class="text-xl font-bold mb-2">Our Location</h3>
                             <p>Flipcode Solutions Private Limited<br />
                                 Nr. Panama Sales, Dalmill Road<br />
                                 Surendranagar,<br />
                                 Gujarat 363001 India</p>
                         </div>
                     </div>

                     <!-- Contact Card 2 -->
                     <div class="card">
                         <div class="card-body text-center">
                             <div class="mb-4">
                                 <i class="fas fa-envelope fa-3x" class="text-primary"></i>
                             </div>
                             <h3 class="text-xl font-bold mb-2">Email Us</h3>
                             <p>contact@flipcode.com<br>hr@flipcodesolutions.com<br>careers@flipcodesolutions.com</p>
                         </div>
                     </div>

                     <!-- Contact Card 3 -->
                     <div class="card">
                         <div class="card-body text-center">
                             <div class="mb-4">
                                 <i class="fas fa-phone-alt fa-3x" class="text-primary"></i>
                             </div>
                             <h3 class="text-xl font-bold mb-2">Call Us</h3>
                             <p>+91 9979 404044<br><br>Mon-Fri: 10:30 AM - 7:30 PM</p>
                         </div>
                     </div>
                 </div>
             </div>
         </section>

         <!-- Contact Form -->
         <section class="section" style="background-color: #f9f9f9;">
             <div class="container">
                 <div class="grid md:grid-cols-2 gap-8 items-center">
                     <div>
                         <h3 class="section-subtitle">Get In Touch</h3>
                         <h2 class="section-title">Send Us A Message</h2>
                         <p class="mb-8">Fill out the form below, and one of our representatives will get back to you as
                             soon as possible.</p>

                        <form id="contactForm" action="{{ route('visitor.contactStore') }}" method="POST"
                            class="space-y-4" data-contact-form>
                             @csrf

                             <div class="grid sm:grid-cols-2 gap-4 mb-4">
                                 <div>
                                     <label for="firstName" class="block mb-2">First Name*</label>
                                     <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}"
                                         class="w-full px-4 py-2 border rounded-md @error('firstName') border-red-500 @enderror"
                                         style="border-color: #ddd;">
                                     @error('firstName')
                                         <span class="text-red-500 text-sm">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div>
                                     <label for="lastName" class="block mb-2">Last Name*</label>
                                     <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}"
                                         class="w-full px-4 py-2 border rounded-md @error('lastName') border-red-500 @enderror"
                                         style="border-color: #ddd;">
                                     @error('lastName')
                                         <span class="text-red-500 text-sm">{{ $message }}</span>
                                     @enderror
                                 </div>
                             </div>

                             <div class="mb-4">
                                 <label for="email" class="block mb-2">Email Address*</label>
                                 <input type="email" id="email" name="email" value="{{ old('email') }}"
                                     class="w-full px-4 py-2 border rounded-md @error('email') border-red-500 @enderror"
                                     style="border-color: #ddd;">
                                 @error('email')
                                     <span class="text-red-500 text-sm">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="mb-4">
                                 <label for="phone" class="block mb-2">Phone Number</label>
                                 <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                     class="w-full px-4 py-2 border rounded-md @error('phone') border-red-500 @enderror"
                                     style="border-color: #ddd;">
                                 @error('phone')
                                     <span class="text-red-500 text-sm">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="mb-4">
                                 <label for="subject" class="block mb-2">Subject*</label>
                                 <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                     class="w-full px-4 py-2 border rounded-md @error('subject') border-red-500 @enderror"
                                     style="border-color: #ddd;">
                                 @error('subject')
                                     <span class="text-red-500 text-sm">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="mb-4">
                                 <label for="message" class="block mb-2">Message*</label>
                                 <textarea id="message" name="message" rows="5"
                                     class="w-full px-4 py-2 border rounded-md @error('message') border-red-500 @enderror" style="border-color: #ddd;">{{ old('message') }}</textarea>
                                 @error('message')
                                     <span class="text-red-500 text-sm">{{ $message }}</span>
                                 @enderror
                             </div>

                             @if (config('services.recaptcha.site_key'))
                                 <div class="mb-4">
                                     <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}">
                                     </div>
                                     @error('g-recaptcha-response')
                                         <span class="text-red-500 text-sm">{{ $message }}</span>
                                     @enderror
                                 </div>
                             @endif

                             @if (request()->query('recaptcha_debug') === '1')
                                 @php
                                     $renderedSiteKey = (string) config('services.recaptcha.site_key', '');
                                     $maskedSiteKey = strlen($renderedSiteKey) > 10
                                         ? substr($renderedSiteKey, 0, 6) . str_repeat('*', max(strlen($renderedSiteKey) - 10, 0)) . substr($renderedSiteKey, -4)
                                         : $renderedSiteKey;
                                 @endphp
                                 <div class="mb-4 p-3 rounded border text-sm" style="border-color:#f59e0b;background:#fffbeb;color:#92400e;">
                                     <strong>reCAPTCHA debug:</strong>
                                     rendered site key = <code>{{ $maskedSiteKey }}</code>,
                                     key length = <code>{{ strlen($renderedSiteKey) }}</code>,
                                     request IP = <code>{{ request()->ip() }}</code>
                                 </div>
                             @endif

                            <button type="submit" class="btn btn-primary" data-contact-submit>
                                <span data-contact-btn-text>Send Message</span>
                                <span data-contact-btn-loader class="hidden">
                                    <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Sending...
                                </span>
                            </button>
                         </form>



                     </div>

                     <div>
                         <div style="width: 100%; height: 450px; background-color: #eee;">
                             <!-- Placeholder for map -->
                             <div
                                 style="display: flex; align-items: center; justify-content: center; height: 100%; background-color: #e5e5e5;">
                                 <div style="text-align: center;">
                                     <iframe
                                         src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3679.9417299174!2d71.6270152!3d22.730407099999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959418fd76eccc1%3A0xd48553a8e44d7d92!2sflipcode%20solutions!5e0!3m2!1sen!2sin!4v1757178669662!5m2!1sen!2sin"
                                         width="600" height="450" style="border:0;" allowfullscreen=""
                                         loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section>

         <!-- FAQ Section -->
         <section class="section">
             <div class="container">
                 <div class="text-center mb-8">
                     <h3 class="section-subtitle">FAQ</h3>
                     <h2 class="section-title">Frequently Asked Questions</h2>
                 </div>

                 <div class="grid md:grid-cols-2 gap-8">
                     <!-- FAQ Item 1 -->
                     <div class="card">
                         <div class="card-body">
                             <h4 class="text-xl font-bold mb-2">How quickly can you respond to inquiries?</h4>
                             <p>We aim to respond to all inquiries within 24 hours during business days. For urgent
                                 matters, we recommend calling our support line.</p>
                         </div>
                     </div>

                     <!-- FAQ Item 2 -->
                     <div class="card">
                         <div class="card-body">
                             <h4 class="text-xl font-bold mb-2">Do you offer consultations before starting a project?
                             </h4>
                             <p>Yes, we provide free initial consultations to understand your requirements and provide
                                 appropriate recommendations.</p>
                         </div>
                     </div>

                     <!-- FAQ Item 3 -->
                     <div class="card">
                         <div class="card-body">
                             <h4 class="text-xl font-bold mb-2">Can I request a quote for my project?</h4>
                             <p>Absolutely! Fill out our contact form with details about your project, and we'll provide
                                 a custom quote tailored to your needs.</p>
                         </div>
                     </div>

                     <!-- FAQ Item 4 -->
                     <div class="card">
                         <div class="card-body">
                             <h4 class="text-xl font-bold mb-2">Do you work with clients internationally?</h4>
                             <p>Yes, we work with clients globally. We have experience collaborating with businesses
                                 across different time zones and countries.</p>
                         </div>
                     </div>
                 </div>
             </div>
         </section>

         <!-- Newsletter -->
         <section class="section" style="background-color: #f9f9f9;">
             <div class="container">
                 <div class="text-center mb-8">
                     <h3 class="section-subtitle">Stay Updated</h3>
                     <h2 class="section-title">Subscribe to Our Newsletter</h2>
                     <p class="mb-8 max-w-2xl mx-auto">Get the latest updates, news, and insights from FlipCode delivered
                         directly to your inbox.</p>
                 </div>

                 <form id="newsletterForm" action="{{ route('visitor.newsletterSubscribe') }}" method="POST"
                     class="max-w-md mx-auto" data-newsletter-form>
                     @csrf
                     <div class="flex gap-4">
                         <input type="email" name="email" value="{{ old('email') }}"
                             placeholder="Your Email Address" required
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
     @if (config('services.recaptcha.site_key'))
         <script src="https://www.google.com/recaptcha/api.js" async defer></script>
     @endif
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

            const contactForm = document.querySelector('[data-contact-form]');
            if (contactForm) {
                contactForm.addEventListener('submit', function() {
                    const btn = contactForm.querySelector('[data-contact-submit]');
                    const txt = contactForm.querySelector('[data-contact-btn-text]');
                    const loader = contactForm.querySelector('[data-contact-btn-loader]');
                    if (btn) btn.disabled = true;
                    if (txt) txt.classList.add('hidden');
                    if (loader) loader.classList.remove('hidden');
                });
            }

            @if (session('success'))
                showNewsletterToast(@json(session('success')), 'success');
            @endif
            @if ($errors->any())
                showNewsletterToast(@json($errors->first()), 'error');
            @endif
             @if (session('newsletter_success'))
                 showNewsletterToast(@json(session('newsletter_success')), 'success');
             @endif
             @if ($errors->newsletter->has('email'))
                 showNewsletterToast(@json($errors->newsletter->first('email')), 'error');
             @endif
         });
     </script>
 @endsection
