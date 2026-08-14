document.addEventListener("DOMContentLoaded", function () {
    const siteLoader = document.getElementById("site-loader");
    let loaderHidden = false;

    function hideSiteLoader() {
        if (!siteLoader || loaderHidden) return;
        loaderHidden = true;
        siteLoader.classList.add("is-hidden");
        siteLoader.setAttribute("aria-hidden", "true");
        document.body.classList.remove("is-loading");
    }

    function showSiteLoader() {
        if (!siteLoader || loaderHidden) return;
        siteLoader.classList.remove("is-hidden");
        siteLoader.setAttribute("aria-hidden", "false");
        document.body.classList.add("is-loading");
    }

    if (document.readyState === "complete") {
        hideSiteLoader();
    } else {
        window.addEventListener("load", hideSiteLoader, { once: true });
        window.setTimeout(hideSiteLoader, 6000);
    }

    window.addEventListener("pageshow", function (event) {
        if (event.persisted) hideSiteLoader();
    });

    document.addEventListener("click", function (event) {
        const link = event.target instanceof Element ? event.target.closest("a[href]") : null;
        if (!link || link.target === "_blank" || link.hasAttribute("download") || event.metaKey || event.ctrlKey || event.shiftKey) {
            return;
        }

        const href = link.getAttribute("href");
        if (!href || href.startsWith("#") || href.startsWith("mailto:") || href.startsWith("tel:") || href.startsWith("javascript:")) {
            return;
        }

        try {
            const url = new URL(href, window.location.href);
            if (url.origin === window.location.origin && url.pathname !== window.location.pathname) {
                showSiteLoader();
            }
        } catch {
            /* ignore invalid URLs */
        }
    });

    const menuToggle = document.getElementById("menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");
    const servicesToggle = document.getElementById("services-toggle");
    const servicesSubmenu = document.getElementById("services-submenu");
    const servicesArrow = document.getElementById("services-arrow");
    let isMenuOpen = false;
    let isServicesOpen = false;

    const hamburgerIcon = `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>`;
    const closeIcon = `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>`;

    function toggleServices() {
        if (!servicesSubmenu || !servicesArrow || !servicesToggle) return;
        isServicesOpen = !isServicesOpen;
        servicesSubmenu.classList.toggle("hidden", !isServicesOpen);
        servicesArrow.style.transform = isServicesOpen ? "rotate(180deg)" : "rotate(0deg)";
        servicesToggle.setAttribute("aria-expanded", String(isServicesOpen));
    }

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            isMenuOpen = !isMenuOpen;

            if (isMenuOpen) {
                mobileMenu.classList.remove("hidden");
                mobileMenu.offsetHeight;
                mobileMenu.classList.add("animate-slide-down");
                menuToggle.setAttribute("aria-expanded", "true");
                menuToggle.innerHTML = closeIcon;
            } else {
                mobileMenu.classList.remove("animate-slide-down");
                menuToggle.setAttribute("aria-expanded", "false");
                if (isServicesOpen) toggleServices();
                setTimeout(() => mobileMenu.classList.add("hidden"), 300);
                menuToggle.innerHTML = hamburgerIcon;
            }
        });

        if (servicesToggle) {
            servicesToggle.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();
                toggleServices();
            });
        }

        document.addEventListener("click", function (e) {
            if (isMenuOpen && !mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                menuToggle.click();
            }
        });

        mobileMenu.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", function () {
                if (isMenuOpen) menuToggle.click();
            });
        });
    }

    const header = document.querySelector(".header");
    if (header) {
        const syncHeaderScroll = () => {
            header.classList.toggle("scrolled", window.scrollY > 50);
        };
        syncHeaderScroll();
        window.addEventListener("scroll", syncHeaderScroll, { passive: true });
    }

    const heroRotate = document.querySelector(".hero-showcase__rotate");
    if (heroRotate && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const words = heroRotate.querySelectorAll(".hero-showcase__rotate-word");
        let index = 0;
        setInterval(() => {
            words[index].classList.remove("is-active");
            index = (index + 1) % words.length;
            words[index].classList.add("is-active");
        }, 2800);
    }

    const statNumbers = document.querySelectorAll(".stat-number");
    if (statNumbers.length > 0) {
        const animateCounter = (element, start, end, duration) => {
            const suffix = element.getAttribute("data-suffix") || "+";
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.textContent = Math.floor(progress * (end - start) + start) + suffix;
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        };

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        animateCounter(target, 0, parseInt(target.getAttribute("data-count"), 10), 2000);
                        obs.unobserve(target);
                    }
                });
            },
            { threshold: 0.1 }
        );

        statNumbers.forEach((stat) => observer.observe(stat));
    }

    const revealElements = document.querySelectorAll(".ab-reveal, .bl-reveal, .sv-reveal, .cd-reveal, .pd-reveal, .ls-reveal");
    if (revealElements.length > 0 && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
        );
        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add("is-visible"));
    }

    const testimonialWrap = document.querySelector(".ab-testimonials__wrap");
    if (testimonialWrap) {
        const track = testimonialWrap.querySelector(".ab-testimonials__track");
        const prevBtn = testimonialWrap.querySelector(".ab-testimonials__nav--prev");
        const nextBtn = testimonialWrap.querySelector(".ab-testimonials__nav--next");

        const scrollTrack = (direction) => {
            if (!track) return;
            const card = track.querySelector(".ab-testimonial");
            const gap = parseFloat(getComputedStyle(track).gap) || 20;
            const amount = card ? card.offsetWidth + gap : track.clientWidth * 0.85;
            track.scrollBy({ left: direction * amount, behavior: "smooth" });
        };

        if (prevBtn) prevBtn.addEventListener("click", () => scrollTrack(-1));
        if (nextBtn) nextBtn.addEventListener("click", () => scrollTrack(1));
    }

    const homeTestimonialsTrack = document.querySelector(".home-testimonials .testimonials-track");
    if (homeTestimonialsTrack && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const cards = homeTestimonialsTrack.querySelectorAll(".testimonial-card");
        if (cards.length > 1) {
            let index = 0;
            let paused = false;
            let inView = true;

            const scrollToCard = (i, smooth) => {
                const card = cards[i];
                if (!card) return;
                homeTestimonialsTrack.scrollTo({
                    left: card.offsetLeft,
                    behavior: smooth ? "smooth" : "auto",
                });
            };

            homeTestimonialsTrack.addEventListener("mouseenter", () => {
                paused = true;
            });
            homeTestimonialsTrack.addEventListener("mouseleave", () => {
                paused = false;
            });
            homeTestimonialsTrack.addEventListener("focusin", () => {
                paused = true;
            });
            homeTestimonialsTrack.addEventListener("focusout", () => {
                paused = false;
            });

            const viewObserver = new IntersectionObserver(
                (entries) => {
                    inView = entries[0].isIntersecting;
                },
                { threshold: 0.25 }
            );
            viewObserver.observe(homeTestimonialsTrack);

            window.setInterval(() => {
                if (paused || !inView) return;
                index += 1;
                if (index >= cards.length) {
                    index = 0;
                    scrollToCard(index, false);
                } else {
                    scrollToCard(index, true);
                }
            }, 4500);
        }
    }
});
