// Mobile menu toggle
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");
    let isMenuOpen = false;

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener("click", function (e) {
            e.preventDefault();
            isMenuOpen = !isMenuOpen;

            // Toggle menu visibility with animation
            if (isMenuOpen) {
                mobileMenu.classList.remove("hidden");
                // Trigger reflow
                mobileMenu.offsetHeight;
                mobileMenu.classList.add("animate-slide-down");
            } else {
                mobileMenu.classList.remove("animate-slide-down");
                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 300);
            }

            // Update aria-expanded attribute for accessibility
            menuToggle.setAttribute("aria-expanded", isMenuOpen);
        });

        // Close mobile menu when clicking outside
        document.addEventListener("click", function (e) {
            if (
                isMenuOpen &&
                !mobileMenu.contains(e.target) &&
                !menuToggle.contains(e.target)
            ) {
                menuToggle.click();
            }
        });
    }

    // Header scroll effect
    const header = document.querySelector(".header");
    if (header) {
        window.addEventListener("scroll", function () {
            if (window.scrollY > 50) {
                header.classList.add("scrolled");
            } else {
                header.classList.remove("scrolled");
            }
        });
    }

    // Counter animation
    const statNumbers = document.querySelectorAll(".stat-number");

    const animateCounter = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min(
                (timestamp - startTimestamp) / duration,
                1
            );
            const currentCount = Math.floor(progress * (end - start) + start);
            element.textContent = currentCount + "+";

            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };

    const handleIntersect = (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const endValue = parseInt(target.getAttribute("data-count"));
                animateCounter(target, 0, endValue, 2000);
                observer.unobserve(target);
            }
        });
    };

    if (statNumbers.length > 0) {
        const observer = new IntersectionObserver(handleIntersect, {
            root: null,
            threshold: 0.1,
        });

        statNumbers.forEach((stat) => {
            observer.observe(stat);
        });
    }

    // Testimonial slider (if exists)
    const testimonialSlider = document.querySelector(".testimonial-slider");
    if (testimonialSlider) {
        let currentSlide = 0;
        const slides = testimonialSlider.querySelectorAll(".testimonial-item");
        const totalSlides = slides.length;
        const nextBtn = document.querySelector(".testimonial-next");
        const prevBtn = document.querySelector(".testimonial-prev");

        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.style.display = "block";
                } else {
                    slide.style.display = "none";
                }
            });
        }

        if (slides.length > 0) {
            showSlide(currentSlide);

            if (nextBtn) {
                nextBtn.addEventListener("click", function () {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    showSlide(currentSlide);
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener("click", function () {
                    currentSlide =
                        (currentSlide - 1 + totalSlides) % totalSlides;
                    showSlide(currentSlide);
                });
            }
        }
    }
});
