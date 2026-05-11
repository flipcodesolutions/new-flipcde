<!DOCTYPE html>
<html lang="en">

<head>

    <title>@yield('title', 'FlipCode Solutions | Mobile App, Web App, CRM & Custom Software')</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="format-detection" content="telephone=no">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="FlipCode Solutions">
    <meta name="application-name" content="FlipCode Solutions">
    <meta name="msapplication-TileColor" content="#ff6600">
    <meta name="msapplication-config" content="browserconfig.xml">
    <meta name="theme-color" content="#ff6600">
    <meta name="description"
        content="{{ \Illuminate\Support\Str::limit(strip_tags(trim($__env->yieldContent('meta_description', 'FlipCode Solutions delivers web and mobile app development, CRM, and custom software services for businesses in India and global markets.'))), 155, '') }}">
    <meta name="keywords"
        content="@yield('meta_keywords', 'FlipCode Solutions, mobile application development, web application development, CRM portal development, custom software development, ecommerce website development, Gujarat, India, Nigeria, Australia, USA, UK')">
    <meta name="author" content="FlipCode Solutions Private Limited">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="language" content="English">
    <meta name="content-language" content="en">
    <meta name="revisit-after" content="7 days">
    <meta name="geo.region" content="IN-GJ">
    <meta name="geo.placename" content="Gujarat, India">
    <meta name="distribution" content="global">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'FlipCode Solutions | Web, Mobile & IT Services')))">
    <meta property="og:description" content="@yield('og_description', $__env->yieldContent('meta_description', 'Leading IT solutions provider offering web, mobile, cloud, AI/ML, and cybersecurity services.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.webp'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'FlipCode Solutions - web and mobile app development services')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="FlipCode Solutions">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', trim($__env->yieldContent('title', 'FlipCode Solutions | Web, Mobile & IT Services')))">
    <meta name="twitter:description" content="@yield('twitter_description', $__env->yieldContent('meta_description', 'Leading IT solutions provider offering web development, mobile app development, cloud services, AI/ML, cybersecurity, and IT consulting.'))">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/logo.webp'))">
    <meta name="twitter:image:alt" content="@yield('twitter_image_alt', 'FlipCode Solutions - web and mobile app development services')">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical_url', request()->url())">
    <link rel="alternate" hreflang="x-default" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-IN" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-US" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-GB" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-AU" href="{{ request()->url() }}">
    <link rel="alternate" hreflang="en-NG" href="{{ request()->url() }}">

    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "Organization",
                "name": "FlipCode Solutions Private Limited",
                "url": "https://flipcodesolutions.com",
                "logo": "https://flipcodesolutions.com/images/logo.webp",
                "contactPoint": [{
                    "@type": "ContactPoint",
                    "telephone": "+91-9979404044",
                    "contactType": "customer service",
                    "areaServed": ["IN", "NG", "AU", "US", "GB"],
                    "availableLanguage": ["en"]
                }],
                "areaServed": [
                    {
                        "@type": "AdministrativeArea",
                        "name": "Gujarat"
                    },
                    {
                        "@type": "Country",
                        "name": "India"
                    },
                    {
                        "@type": "Country",
                        "name": "Nigeria"
                    },
                    {
                        "@type": "Country",
                        "name": "Australia"
                    },
                    {
                        "@type": "Country",
                        "name": "United States"
                    },
                    {
                        "@type": "Country",
                        "name": "United Kingdom"
                    }
                ],
                "sameAs": [
                    "https://www.facebook.com/flipcodesolutions",
                    "https://www.linkedin.com/company/flipcode-solutions-private-limited/",
                    "https://www.instagram.com/flipcodesolutions"
                ]
            }
        </script>
    @endverbatim
    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "WebSite",
                "name": "FlipCode Solutions",
                "url": "https://flipcodesolutions.com",
                "inLanguage": "en",
                "publisher": {
                    "@type": "Organization",
                    "name": "FlipCode Solutions Private Limited"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://flipcodesolutions.com/blogs?search={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            }
        </script>
    @endverbatim
    @yield('structured_data')

    <!-- Favicon -->
    <!-- Favicon for all browsers -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">

    <!-- PNG favicons for different sizes -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">

    <!-- Apple Touch Icon for iOS -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Preload critical resources -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    </noscript>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Custom CSS -->
    {{-- <link rel="stylesheet" href="css/style.css"> --}}
    <link rel="preload" href="{{ asset('visitor/css/style.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('visitor/css/style.css') }}">
    </noscript>

    <style>
        .visitor-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }

        .visitor-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .visitor-loader__spinner {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: conic-gradient(#ff6600 0deg 180deg, #4c4c4c 180deg 360deg);
            position: relative;
            animation: visitorSpin 1s linear infinite;
        }

        .visitor-loader__spinner::after {
            content: "";
            position: absolute;
            inset: 10px;
            border-radius: 50%;
            background: #ffffff;
        }

        @keyframes visitorSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-down {
            animation: slideDown 0.3s ease-out forwards;
        }
    </style>
</head>

<body>
    <div id="visitor-loader" class="visitor-loader" aria-hidden="true">
        <div class="visitor-loader__spinner"></div>
    </div>

    <!-- Header with Tailwind CSS -->
    @include('Visitor.menu.menu')
    <!-- Main Content -->
    @yield('content')
    <!-- Footer -->
    <footer role="contentinfo" class="bg-secondary text-white py-12">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <!-- Company Info -->
                <section class="lg:col-span-2">
                    <h4 class="text-xl font-bold mb-4 text-primary">FlipCode Solutions Private Limited</h4>
                    <p class="mb-4 text-gray-300">Flipcode Solutions
                        is a premier IT solutions provider specializing in web development, mobile applications, cloud
                        services, and more. We deliver innovative technology solutions that help businesses grow, scale,
                        and succeed in the digital world.</p>
                    <div class="mb-4">
                        <p class="text-gray-300 mb-2"><i class="fas fa-map-marker-alt mr-2 text-primary"
                                aria-hidden="true"></i> Nr. Panama Sales, Dalmill Road</p>
                        <p class="text-gray-300 ml-6">Surendranagar, Gujarat 363001 India</p>
                    </div>
                    <div class="social-icons flex space-x-4" role="list" aria-label="Social media links">
                        <a href="https://www.facebook.com/flipcodesolutions" aria-label="Follow us on Facebook"
                            target="_blank" role="listitem"
                            class="text-primary hover:text-white transition-colors duration-300">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        {{-- <a href="#" aria-label="Follow us on Twitter" role="listitem"
                            class="text-primary hover:text-white transition-colors duration-300">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a> --}}
                        <a href="https://www.linkedin.com/company/flipcode-solutions-private-limited/"
                            aria-label="Connect with us on LinkedIn" role="listitem" target="_blank"
                            class="text-primary hover:text-white transition-colors duration-300">
                            <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.instagram.com/flipcodesolutions" aria-label="Follow us on Instagram"
                            role="listitem" target="_blank"
                            class="text-primary hover:text-white transition-colors duration-300">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                    </div>

                </section>

                <!-- Quick Links -->
                <nav aria-label="Quick navigation">
                    <h4 class="text-lg font-semibold mb-4 text-primary">Quick Links</h4>
                    <ul role="list" class="space-y-2">
                        <li><a href="{{ route('visitor.home') }}"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">Home</a></li>
                        <li><a href="{{ route('visitor.about') }}"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">About</a></li>

                        <li><a href="{{ route('visitor.project') }}"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">Projects</a>
                        </li>
                        <li><a href="{{ route('visitor.blog') }}"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">Blog</a></li>
                        <li><a href="{{ route('visitor.contact') }}"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">Contact</a>
                        </li>
                    </ul>
                </nav>

                <!-- Contact Details -->
                <address>
                    <h4 class="text-lg font-semibold mb-4 text-primary">Contact Details</h4>
                    <ul role="list" class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-envelope mr-3 text-primary mt-1" aria-hidden="true"></i>
                            <div>
                                <a href="mailto:contact@flipcode.com"
                                    class="text-gray-300 hover:text-primary transition-colors duration-300 block">contact@flipcode.com</a>
                                <a href="mailto:hr@flipcodesolutions.com"
                                    class="text-gray-300 hover:text-primary transition-colors duration-300 block">hr@flipcodesolutions.com</a>
                                <a href="mailto:careers@flipcodesolutions.com"
                                    class="text-gray-300 hover:text-primary transition-colors duration-300 block">careers@flipcodesolutions.com</a>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-primary" aria-hidden="true"></i>
                            <a href="tel:+919979404044"
                                class="text-gray-300 hover:text-primary transition-colors duration-300">+91 9979
                                404044</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3 text-primary" aria-hidden="true"></i>
                            <span class="text-gray-300">Mon-Fri: 10:30 AM - 7:30 PM</span>
                        </li>
                    </ul>
                </address>
            </div>

            <!-- Footer Bottom -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">&copy; <?php echo date('Y'); ?> FlipCode Solutions Private
                        Limited. All
                        Rights Reserved.</p>
                    <div class="flex space-x-6 text-sm">
                        <a href="{{ url('/sitemap.xml') }}"
                            class="text-gray-400 hover:text-primary transition-colors duration-300">Sitemap</a>
                        {{-- Broken placeholder link kept commented until real pages are available:
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors duration-300">Privacy Policy</a>
                        --}}
                        {{-- Broken placeholder link kept commented until real pages are available:
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors duration-300">Terms of Service</a>
                        --}}
                        {{-- Broken placeholder link kept commented until real pages are available:
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors duration-300">Cookie Policy</a>
                        --}}
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('visitor/js/main.js') }}"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('visitor-loader');
            if (!loader) return;

            loader.classList.add('is-hidden');
            setTimeout(() => {
                loader.remove();
            }, 400);
        });
    </script>

    <!-- Testimonial Swiper JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Swiper
            const testimonialSwiper = new Swiper('.testimonial-swiper', {
                // Responsive breakpoints
                breakpoints: {
                    // Mobile: 1 slide per view
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 20,
                    },
                    // Tablet: 2 slides per view
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 30,
                    },
                    // Desktop: 3 slides per view
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 40,
                    }
                },

                // Autoplay configuration
                autoplay: {
                    delay: 5000, // 5 seconds
                    disableOnInteraction: false, // Continue autoplay after user interaction
                    pauseOnMouseEnter: true, // Pause on hover
                },

                // Navigation arrows
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },

                // Pagination dots
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },

                // Loop through slides
                loop: true,

                // Smooth transitions
                speed: 800,
                effect: 'slide',

                // Accessibility
                a11y: {
                    enabled: true,
                    prevSlideMessage: 'Previous testimonial',
                    nextSlideMessage: 'Next testimonial',
                    firstSlideMessage: 'This is the first testimonial',
                    lastSlideMessage: 'This is the last testimonial',
                },

                // Keyboard control
                keyboard: {
                    enabled: true,
                    onlyInViewport: true,
                },

                // Mouse wheel control
                mousewheel: {
                    invert: false,
                },

                // Touch/swipe settings
                touchRatio: 1,
                touchAngle: 45,
                grabCursor: true,

                // Center slides
                centeredSlides: false,

                // Free mode for smooth scrolling
                freeMode: false,

                // Watch for changes
                watchSlidesProgress: true,
                watchSlidesVisibility: true,
            });

            // Pause autoplay when user interacts with navigation
            const nextBtn = document.querySelector('.swiper-button-next');
            const prevBtn = document.querySelector('.swiper-button-prev');
            const pagination = document.querySelector('.swiper-pagination');

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    testimonialSwiper.autoplay.stop();
                    setTimeout(() => {
                        testimonialSwiper.autoplay.start();
                    }, 10000); // Resume after 10 seconds
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    testimonialSwiper.autoplay.stop();
                    setTimeout(() => {
                        testimonialSwiper.autoplay.start();
                    }, 10000); // Resume after 10 seconds
                });
            }

            if (pagination) {
                pagination.addEventListener('click', () => {
                    testimonialSwiper.autoplay.stop();
                    setTimeout(() => {
                        testimonialSwiper.autoplay.start();
                    }, 10000); // Resume after 10 seconds
                });
            }
        });
    </script>


    <!-- Tailwind Navbar JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const servicesToggle = document.getElementById('services-toggle');
            const servicesSubmenu = document.getElementById('services-submenu');
            const servicesArrow = document.getElementById('services-arrow');
            let isMenuOpen = false;
            let isServicesOpen = false;

            // Mobile menu toggle
            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    isMenuOpen = !isMenuOpen;

                    if (isMenuOpen) {
                        mobileMenu.classList.remove('hidden');
                        mobileMenu.classList.add('animate-slide-down');
                        menuToggle.setAttribute('aria-expanded', 'true');

                        // Change hamburger to X
                        menuToggle.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        `;
                    } else {
                        mobileMenu.classList.remove('animate-slide-down');
                        menuToggle.setAttribute('aria-expanded', 'false');

                        // Close services submenu when closing main menu
                        if (isServicesOpen) {
                            toggleServices();
                        }

                        setTimeout(() => {
                            mobileMenu.classList.add('hidden');
                        }, 300);

                        // Change X back to hamburger
                        menuToggle.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        `;
                    }
                });

                // Services dropdown toggle
                if (servicesToggle && servicesSubmenu && servicesArrow) {
                    servicesToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        toggleServices();
                    });
                }

                function toggleServices() {
                    isServicesOpen = !isServicesOpen;

                    if (isServicesOpen) {
                        servicesSubmenu.classList.remove('hidden');
                        servicesArrow.style.transform = 'rotate(180deg)';
                        servicesToggle.setAttribute('aria-expanded', 'true');
                    } else {
                        servicesSubmenu.classList.add('hidden');
                        servicesArrow.style.transform = 'rotate(0deg)';
                        servicesToggle.setAttribute('aria-expanded', 'false');
                    }
                }

                // Close mobile menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (isMenuOpen && !mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                        menuToggle.click();
                    }
                });

                // Close mobile menu when clicking on menu items
                const mobileMenuLinks = mobileMenu.querySelectorAll('a');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (isMenuOpen) {
                            menuToggle.click();
                        }
                    });
                });
            }
        });
    </script>
</body>

</html>
