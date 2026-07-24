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

    function splitFullName(fullName) {
        const parts = fullName.trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return { firstName: "", lastName: "" };
        if (parts.length === 1) return { firstName: parts[0], lastName: parts[0] };
        return { firstName: parts[0], lastName: parts.slice(1).join(" ") };
    }

    function validateField(input) {
        const type = input.dataset.validate;
        const value = input.value.trim();
        let valid = true;
        let message = "";

        if (type === "required" && !value) {
            valid = false;
            message = "This field is required.";
        }

        if (type === "email" && value) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value)) {
                valid = false;
                message = "Please enter a valid email address.";
            }
        }

        if (type === "phone" && value) {
            const digits = value.replace(/\D/g, "");
            if (digits.length < 10 || digits.length > 15) {
                valid = false;
                message = "Enter a valid phone number (10–15 digits).";
            }
        }

        input.classList.toggle("is-invalid", !valid && value !== "");
        input.classList.toggle("is-valid", valid && value !== "");

        const errorEl = input.parentElement?.querySelector(".cp-field-error");
        if (errorEl && !errorEl.textContent.trim()) {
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

            const fullNameInput = contactForm.querySelector("#fullName");
            const firstNameInput = contactForm.querySelector("#firstName");
            const lastNameInput = contactForm.querySelector("#lastName");
            if (fullNameInput && firstNameInput && lastNameInput) {
                const names = splitFullName(fullNameInput.value);
                if (!names.firstName) {
                    isValid = false;
                    fullNameInput.classList.add("is-invalid");
                    const errorEl = fullNameInput.parentElement?.querySelector(".cp-field-error");
                    if (errorEl) errorEl.textContent = "Please enter your full name.";
                } else {
                    firstNameInput.value = names.firstName;
                    lastNameInput.value = names.lastName;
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

            const companyInput = contactForm.querySelector("#company");
            const messageInput = contactForm.querySelector("#message");
            if (companyInput && messageInput && companyInput.value.trim() && !messageInput.value.trim().startsWith("Company:")) {
                messageInput.value = "Company: " + companyInput.value.trim() + "\n\n" + messageInput.value.trim();
            }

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
