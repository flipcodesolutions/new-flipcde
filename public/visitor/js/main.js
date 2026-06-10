document.addEventListener("DOMContentLoaded", function () {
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
        window.addEventListener("scroll", function () {
            header.classList.toggle("scrolled", window.scrollY > 50);
        });
    }

    const statNumbers = document.querySelectorAll(".stat-number");
    if (statNumbers.length > 0) {
        const animateCounter = (element, start, end, duration) => {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.textContent = Math.floor(progress * (end - start) + start) + "+";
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
});
