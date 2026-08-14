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

    function showFormAlert(message, type) {
        const alert = document.getElementById("cp-form-alert");
        if (!alert || !message) return;
        alert.textContent = message;
        alert.classList.remove("hidden", "cp-alert--success", "cp-alert--error");
        alert.classList.add(type === "error" ? "cp-alert--error" : "cp-alert--success");
    }

    function validateField(input) {
        const type = input.dataset.validate;
        const value = input.value.trim();
        let valid = true;
        let message = "";

        if (!value) {
            valid = false;
            message = "This field is required.";
        } else if (type === "name") {
            if (value.length < 2) {
                valid = false;
                message = "Must be at least 2 characters.";
            } else if (!/^[\p{L}\p{M}'’.\-\s]+$/u.test(value)) {
                valid = false;
                message = "Use letters, spaces, hyphens, or apostrophes only.";
            }
        } else if (type === "email") {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value)) {
                valid = false;
                message = "Please enter a valid email address.";
            }
        } else if (type === "phone") {
            const digits = value.replace(/\D/g, "");
            if (digits.length < 10 || digits.length > 15) {
                valid = false;
                message = "Enter a valid phone number (10–15 digits).";
            }
        } else if (type === "message") {
            if (value.length < 10) {
                valid = false;
                message = "Message must be at least 10 characters.";
            }
        } else if (type === "required" && value.length < 3 && input.id === "subject") {
            valid = false;
            message = "Subject must be at least 3 characters.";
        }

        input.classList.toggle("is-invalid", !valid);
        input.classList.toggle("is-valid", valid && value !== "");

        const errorEl = input.parentElement?.querySelector(".cp-field-error");
        if (errorEl) {
            errorEl.textContent = valid ? "" : message;
        }

        return valid;
    }

    const newsletterForm = document.querySelector("[data-newsletter-form]");
    if (newsletterForm) {
        newsletterForm.addEventListener("submit", function () {
            const btn = newsletterForm.querySelector("[data-newsletter-submit]");
            const txt = newsletterForm.querySelector("[data-newsletter-btn-text]");
            const loader = newsletterForm.querySelector("[data-newsletter-btn-loader]");
            if (btn) btn.disabled = true;
            if (txt) txt.classList.add("hidden");
            if (loader) loader.classList.remove("hidden");
        });
    }

    const contactForm = document.querySelector("[data-contact-form]");
    if (contactForm) {
        contactForm.querySelectorAll("[data-validate]").forEach(function (input) {
            input.addEventListener("blur", function () {
                validateField(input);
            });
            input.addEventListener("input", function () {
                if (input.classList.contains("is-invalid")) {
                    validateField(input);
                }
            });
        });

        contactForm.addEventListener("submit", function (e) {
            let isValid = true;
            contactForm.querySelectorAll("[data-validate]").forEach(function (input) {
                if (!validateField(input)) isValid = false;
            });

            const recaptchaWidget = contactForm.querySelector(".g-recaptcha");
            if (recaptchaWidget) {
                const response = (typeof grecaptcha !== "undefined" && grecaptcha.getResponse)
                    ? grecaptcha.getResponse()
                    : "";
                const recaptchaError = recaptchaWidget.parentElement?.querySelector(".cp-field-error");
                if (!response) {
                    isValid = false;
                    if (recaptchaError) {
                        recaptchaError.textContent = "Please verify that you are not a robot.";
                    }
                } else if (recaptchaError) {
                    recaptchaError.textContent = "";
                }
            }

            if (!isValid) {
                e.preventDefault();
                showFormAlert("Please fix the highlighted fields before submitting.", "error");
                return;
            }

            const phoneInput = contactForm.querySelector("#phone");
            if (phoneInput) {
                phoneInput.value = phoneInput.value.replace(/\D/g, "");
            }

            const btn = contactForm.querySelector("[data-contact-submit]");
            const txt = contactForm.querySelector("[data-contact-btn-text]");
            const loader = contactForm.querySelector("[data-contact-btn-loader]");
            if (btn) btn.disabled = true;
            if (txt) txt.classList.add("hidden");
            if (loader) loader.classList.remove("hidden");
        });

        // Fallback loader if the contact page did not include the API script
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
        if (success) {
            showFormAlert(success, "success");
            showNewsletterToast(success, "success");
        }
        if (error) {
            showFormAlert(error, "error");
            showNewsletterToast(error, "error");
        }
        if (newsletterSuccess) showNewsletterToast(newsletterSuccess, "success");
        if (newsletterError) showNewsletterToast(newsletterError, "error");
    }
});
