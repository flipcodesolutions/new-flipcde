 @extends('Visitor.layouts.app')
 @section('title', 'Contact FlipCode Solutions Surendranagar | IT Company Gujarat')
 @section('meta_description',
     'Contact FlipCode Solutions, IT company in Surendranagar, Gujarat. Web development, mobile apps & custom software. Call +91 9979 404044 or visit Dalmill Road office.')
 @section('meta_keywords',
     'contact FlipCode Solutions, mobile application development company, web application company
     India, CRM portal development, custom software development, ecommerce website development')
 @section('og_title', 'Contact FlipCode Solutions - Web & Mobile App Development Experts')
 @section('og_description',
     'Get in touch with FlipCode Solutions Pvt. Ltd. for web and mobile app development services.')
 @section('og_image', asset('images/contact-banner.jpg'))
 @section('twitter_title', 'Contact FlipCode Solutions - Get in Touch')
 @section('twitter_description',
     'Reach out to FlipCode Solutions Pvt. Ltd. for expert software, web, and mobile app development services.')
 @section('twitter_image', asset('images/contact-banner.jpg'))

 @section('structured_data')
     @include('Visitor.partials.seo-schemas', ['schemas' => [
         \App\Helpers\SeoPresenter::webPageSchema(
             'Contact FlipCode Solutions',
             'Contact FlipCode Solutions in Surendranagar, Gujarat for web development, mobile apps, and custom software.',
             route('visitor.contact'),
             'ContactPage'
         ),
         \App\Helpers\SeoPresenter::breadcrumbSchema([['label' => 'Contact']]),
     ]])
 @endsection

 @section('content')
     <div id="flash-messages" class="hidden"
         @if(session('success')) data-success="{{ session('success') }}" @endif
         @if($errors->any()) data-error="{{ $errors->first() }}" @endif
     ></div>

     <main class="cp-page">
         {{-- 1. Hero --}}
         <section class="cp-hero" aria-labelledby="cp-hero-title">
             <div class="cp-hero__bg" aria-hidden="true">
                 <span class="cp-hero__orb cp-hero__orb--1"></span>
                 <span class="cp-hero__orb cp-hero__orb--2"></span>
                 <span class="cp-hero__grid"></span>
             </div>

             <div class="container cp-hero__inner">
                 <nav class="cp-hero__crumb" aria-label="Breadcrumb">
                     <a href="{{ route('visitor.home') }}">Home</a>
                     <span aria-hidden="true">›</span>
                     <span aria-current="page">Contact</span>
                 </nav>

                 <div class="cp-hero__content">
                     <p class="cp-hero__eyebrow">Contact FlipCode Solutions</p>
                     <h1 id="cp-hero-title" class="cp-hero__title">Let's Build Something Amazing Together</h1>
                     <p class="cp-hero__lead">
                         Share your vision with our team. We design and deliver web, mobile, and custom software that helps businesses grow with confidence.
                     </p>
                     <a href="#cp-contact-form" class="cp-hero__cta">Get In Touch</a>
                 </div>

                 <div class="cp-hero__floats" aria-hidden="true">
                     <div class="cp-float cp-float--1">
                         <i class="fas fa-bolt"></i>
                         <span>24h response</span>
                     </div>
                     <div class="cp-float cp-float--2">
                         <i class="fas fa-headset"></i>
                         <span>Expert support</span>
                     </div>
                     <div class="cp-float cp-float--3">
                         <i class="fas fa-globe"></i>
                         <span>Global clients</span>
                     </div>
                 </div>
             </div>
         </section>

         {{-- 2. Contact information --}}
         <section class="cp-info section" aria-label="Contact information">
             <div class="container">
                 <header class="cp-section-head">
                     <p class="cp-kicker">Reach us</p>
                     <h2 class="cp-heading">We're here to help</h2>
                 </header>

                 <div class="cp-info__grid">
                     <article class="cp-info-card">
                         <div class="cp-info-card__icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                         <h3>Office address</h3>
                         <p>
                             FlipCode Solutions Private Limited<br>
                             Nr. Panama Sales, Dalmill Road<br>
                             Surendranagar, Gujarat 363001
                         </p>
                     </article>

                     <article class="cp-info-card">
                         <div class="cp-info-card__icon"><i class="fas fa-phone-alt" aria-hidden="true"></i></div>
                         <h3>Phone number</h3>
                         <p><a href="tel:+919979404044">+91 9979 404044</a></p>
                     </article>

                     <article class="cp-info-card">
                         <div class="cp-info-card__icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                         <h3>Email address</h3>
                         <p>
                             <a href="mailto:contact@flipcodesolutions.com">contact@flipcodesolutions.com</a><br>
                             <a href="mailto:hr@flipcodesolutions.com">hr@flipcodesolutions.com</a>
                         </p>
                     </article>

                     <article class="cp-info-card">
                         <div class="cp-info-card__icon"><i class="fas fa-clock" aria-hidden="true"></i></div>
                         <h3>Business hours</h3>
                         <p>Mon–Fri: 10:30 AM – 7:30 PM<br>Saturday &amp; Sunday: Closed</p>
                     </article>

                     <article class="cp-info-card cp-info-card--social">
                         <div class="cp-info-card__icon"><i class="fas fa-share-alt" aria-hidden="true"></i></div>
                         <h3>Social media</h3>
                         <div class="cp-social" role="list" aria-label="Social media links">
                             <a href="https://www.facebook.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                             <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                             <a href="https://www.instagram.com/flipcodesolutions" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                         </div>
                     </article>
                 </div>
             </div>
         </section>

         {{-- 3. Contact form --}}
         <section class="cp-form-section section" id="cp-contact-form" aria-labelledby="cp-form-title">
             <div class="container">
                 <div class="cp-form-wrap">
                     <header class="cp-form-wrap__head">
                         <p class="cp-kicker">Start a conversation</p>
                         <h2 id="cp-form-title" class="cp-heading">Send us a message</h2>
                         <p class="cp-lead">Tell us about your project goals. We'll review your request and respond with clear next steps.</p>
                     </header>

                     <div id="cp-form-alert" class="cp-alert hidden" role="alert" aria-live="polite"></div>

                     <form id="contactForm" class="cp-form" action="{{ route('visitor.contactStore') }}" method="POST"
                         data-contact-form novalidate>
                         @csrf

                         <div class="cp-form__grid">
                             <div class="cp-float-field">
                                 <input type="text" id="firstName" name="firstName" autocomplete="given-name" placeholder=" "
                                     value="{{ old('firstName') }}"
                                     class="cp-float-input @error('firstName') is-invalid @enderror"
                                     data-validate="name" required minlength="2" maxlength="100"
                                     aria-describedby="firstName-error">
                                 <label for="firstName">First name *</label>
                                 <span id="firstName-error" class="cp-field-error">@error('firstName'){{ $message }}@enderror</span>
                             </div>

                             <div class="cp-float-field">
                                 <input type="text" id="lastName" name="lastName" autocomplete="family-name" placeholder=" "
                                     value="{{ old('lastName') }}"
                                     class="cp-float-input @error('lastName') is-invalid @enderror"
                                     data-validate="name" required minlength="2" maxlength="100"
                                     aria-describedby="lastName-error">
                                 <label for="lastName">Last name *</label>
                                 <span id="lastName-error" class="cp-field-error">@error('lastName'){{ $message }}@enderror</span>
                             </div>

                             <div class="cp-float-field">
                                 <input type="email" id="email" name="email" autocomplete="email" placeholder=" "
                                     value="{{ old('email') }}"
                                     class="cp-float-input @error('email') is-invalid @enderror"
                                     data-validate="email" required maxlength="150" aria-describedby="email-error">
                                 <label for="email">Email address *</label>
                                 <span id="email-error" class="cp-field-error">@error('email'){{ $message }}@enderror</span>
                             </div>

                             <div class="cp-float-field">
                                 <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder=" "
                                     value="{{ old('phone') }}"
                                     class="cp-float-input @error('phone') is-invalid @enderror"
                                     data-validate="phone" required inputmode="numeric" aria-describedby="phone-error">
                                 <label for="phone">Phone number *</label>
                                 <span id="phone-error" class="cp-field-error">@error('phone'){{ $message }}@enderror</span>
                             </div>

                             <div class="cp-float-field cp-float-field--full">
                                 <input type="text" id="subject" name="subject" placeholder=" "
                                     value="{{ old('subject') }}"
                                     class="cp-float-input @error('subject') is-invalid @enderror"
                                     data-validate="required" required minlength="3" maxlength="150"
                                     aria-describedby="subject-error">
                                 <label for="subject">Subject *</label>
                                 <span id="subject-error" class="cp-field-error">@error('subject'){{ $message }}@enderror</span>
                             </div>

                             <div class="cp-float-field cp-float-field--full">
                                 <textarea id="message" name="message" rows="5" placeholder=" "
                                     class="cp-float-input cp-float-input--area @error('message') is-invalid @enderror"
                                     data-validate="message" required minlength="10" maxlength="2000"
                                     aria-describedby="message-error">{{ old('message') }}</textarea>
                                 <label for="message">Message *</label>
                                 <span id="message-error" class="cp-field-error">@error('message'){{ $message }}@enderror</span>
                             </div>
                         </div>

                         @if (config('services.recaptcha.site_key'))
                             <div class="cp-recaptcha">
                                 <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                 <span class="cp-field-error">@error('g-recaptcha-response'){{ $message }}@enderror</span>
                             </div>
                         @endif

                         <button type="submit" class="cp-submit" data-contact-submit>
                             <span class="cp-submit__text" data-contact-btn-text>Send Message</span>
                             <span class="cp-submit__loader hidden" data-contact-btn-loader aria-hidden="true">
                                 <i class="fas fa-circle-notch fa-spin"></i> Sending...
                             </span>
                         </button>
                     </form>
                 </div>
             </div>
         </section>

         {{-- 4. Google Map --}}
         <section class="cp-map-section" aria-label="Office location map">
             <div class="container">
                 <div class="cp-map">
                     <iframe
                         title="FlipCode Solutions office location on Google Maps"
                         src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3679.9417299174!2d71.6270152!3d22.730407099999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959418fd76eccc1%3A0xd48553a8e44d7d92!2sflipcode%20solutions!5e0!3m2!1sen!2sin!4v1757178669662!5m2!1sen!2sin"
                         loading="lazy"
                         referrerpolicy="no-referrer-when-downgrade"
                         allowfullscreen></iframe>
                 </div>
             </div>
         </section>

         {{-- 5. FAQ accordion --}}
         <section class="cp-faq section" aria-labelledby="cp-faq-title">
             <div class="container">
                 <header class="cp-section-head">
                     <p class="cp-kicker">FAQ</p>
                     <h2 id="cp-faq-title" class="cp-heading">Questions before you reach out?</h2>
                 </header>

                 <div class="cp-accordion">
                     <details class="cp-accordion__item" open>
                         <summary>How quickly will you respond to my inquiry?</summary>
                         <p>We respond to all business inquiries within 24 hours on working days. Urgent requests can reach us directly by phone.</p>
                     </details>
                     <details class="cp-accordion__item">
                         <summary>What does your project process look like?</summary>
                         <p>We start with discovery and consultation, then move through planning, design, development, testing, and launch — with clear milestones at every stage.</p>
                     </details>
                     <details class="cp-accordion__item">
                         <summary>Do you provide support after project delivery?</summary>
                         <p>Yes. We offer maintenance and support packages to keep your product secure, updated, and running smoothly after launch.</p>
                     </details>
                     <details class="cp-accordion__item">
                         <summary>Can I get a pricing estimate for my project?</summary>
                         <p>Absolutely. Share your requirements through the form above and we'll provide a tailored quote based on scope, timeline, and technology stack.</p>
                     </details>
                 </div>
             </div>
         </section>

         {{-- 6. CTA --}}
         <section class="cp-cta" aria-labelledby="cp-cta-title">
             <div class="container cp-cta__inner">
                 <div class="cp-cta__copy">
                     <h2 id="cp-cta-title">Ready to Start Your Project?</h2>
                     <p>Book a free consultation with our team and turn your idea into a scalable digital product.</p>
                 </div>
                 <a href="#cp-contact-form" class="cp-cta__btn">Schedule a Free Consultation</a>
             </div>
         </section>
     </main>
 @endsection

 @push('scripts')
     @if (config('services.recaptcha.site_key'))
         <script src="https://www.google.com/recaptcha/api.js" async defer></script>
     @endif
     <script src="{{ asset('visitor/js/forms.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/forms.js') }}" defer></script>
 @endpush
