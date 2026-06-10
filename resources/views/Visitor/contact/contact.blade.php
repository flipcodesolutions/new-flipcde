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
     <div id="flash-messages" class="hidden"
         @if(session('success')) data-success="{{ session('success') }}" @endif
         @if($errors->any()) data-error="{{ $errors->first() }}" @endif
         @if(session('newsletter_success')) data-newsletter-success="{{ session('newsletter_success') }}" @endif
         @if(isset($errors) && $errors->hasBag('newsletter') && $errors->newsletter->has('email')) data-newsletter-error="{{ $errors->newsletter->first('email') }}" @endif
     ></div>
     <main>




         <!-- Page Banner -->
         <section class="page-banner page-banner--contact section">
             <div class="container text-center">
                 <h1>Contact FlipCode Solutions</h1>
                 <p>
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
                             <p>contact@flipcodesolutions.com<br>hr@flipcodesolutions.com<br>careers@flipcodesolutions.com</p>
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

                            <button type="submit" class="btn btn-primary" data-contact-submit>
                                <span data-contact-btn-text>Send Message</span>
                                <span data-contact-btn-loader class="hidden">
                                    <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Sending...
                                </span>
                            </button>
                         </form>



                     </div>

                     <div>
                         <button type="button" class="map-facade" data-map-facade
                             data-map-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3679.9417299174!2d71.6270152!3d22.730407099999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959418fd76eccc1%3A0xd48553a8e44d7d92!2sflipcode%20solutions!5e0!3m2!1sen!2sin!4v1757178669662!5m2!1sen!2sin"
                             aria-label="Load Google Maps showing FlipCode Solutions location">
                             <span><i class="fas fa-map-marker-alt text-primary fa-3x mb-2"></i><br>Click to load map</span>
                         </button>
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
 @endsection

 @push('scripts')
     <script src="{{ asset('visitor/js/forms.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/forms.js') }}" defer></script>
 @endpush
