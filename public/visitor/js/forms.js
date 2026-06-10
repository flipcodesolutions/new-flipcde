document.addEventListener("DOMContentLoaded", function () {
    function showNewsletterToast(message, type) {
        if (!message) return;
        let wrap = document.querySelector(".newsletter-toast-wrap");
        if (!wrap) {
            wrap = document.createElement("div");
            wrap.className = "newsletter-toast-wrap";
            document.body.appendChild(wrap);
        }
        const toast = document.createElement("div");
        toast.className = "newsletter-toast " + (type === "error" ? "newsletter-toast-error" : "newsletter-toast-success");
        toast.textContent = message;
        wrap.appendChild(toast);
        window.setTimeout(function () {
            toast.remove();
            if (!wrap.childElementCount) wrap.remove();
        }, 3500);
    }

    const form = document.querySelector("[data-newsletter-form]");
    if (form) {
        form.addEventListener("submit", function () {
            const btn = form.querySelector("[data-newsletter-submit]");
            const txt = form.querySelector("[data-newsletter-btn-text]");
            const loader = form.querySelector("[data-newsletter-btn-loader]");
            if (btn) btn.disabled = true;
            if (txt) txt.classList.add("hidden");
            if (loader) loader.classList.remove("hidden");
        });
    }

    const contactForm = document.querySelector("[data-contact-form]");
    if (contactForm) {
        contactForm.addEventListener("submit", function () {
            const btn = contactForm.querySelector("[data-contact-submit]");
            const txt = contactForm.querySelector("[data-contact-btn-text]");
            const loader = contactForm.querySelector("[data-contact-btn-loader]");
            if (btn) btn.disabled = true;
            if (txt) txt.classList.add("hidden");
            if (loader) loader.classList.remove("hidden");
        });

        const recaptchaKey = document.body.dataset.recaptchaKey;
        if (recaptchaKey && !document.querySelector('script[src*="recaptcha/api.js"]')) {
            const loadRecaptcha = () => {
                if (document.querySelector('script[src*="recaptcha/api.js"]')) return;
                const s = document.createElement("script");
                s.src = "https://www.google.com/recaptcha/api.js";
                s.async = true;
                s.defer = true;
                document.body.appendChild(s);
            };
            contactForm.addEventListener("focusin", loadRecaptcha, { once: true });
            contactForm.querySelector(".g-recaptcha")?.addEventListener("mouseenter", loadRecaptcha, { once: true });
        }
    }

    const mapFacade = document.querySelector("[data-map-facade]");
    if (mapFacade) {
        mapFacade.addEventListener("click", function () {
            const src = mapFacade.dataset.mapSrc;
            if (!src) return;
            const iframe = document.createElement("iframe");
            iframe.src = src;
            iframe.width = "100%";
            iframe.height = "450";
            iframe.style.border = "0";
            iframe.loading = "lazy";
            iframe.referrerPolicy = "no-referrer-when-downgrade";
            iframe.allowFullscreen = true;
            iframe.title = "FlipCode Solutions location";
            mapFacade.replaceWith(iframe);
        }, { once: true });
    }

    const flash = document.getElementById("flash-messages");
    if (flash) {
        const success = flash.dataset.success;
        const error = flash.dataset.error;
        const newsletterSuccess = flash.dataset.newsletterSuccess;
        const newsletterError = flash.dataset.newsletterError;
        if (success) showNewsletterToast(success, "success");
        if (error) showNewsletterToast(error, "error");
        if (newsletterSuccess) showNewsletterToast(newsletterSuccess, "success");
        if (newsletterError) showNewsletterToast(newsletterError, "error");
    }
});
