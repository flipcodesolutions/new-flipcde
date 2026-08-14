document.addEventListener("DOMContentLoaded", function () {
    const page = document.getElementById("bd-page");
    if (!page) return;

    // Scroll-reveal uses IntersectionObserver ratio; tall blocks never hit the threshold.
    page.querySelectorAll(".bl-reveal").forEach(function (el) {
        if (el.getBoundingClientRect().height > window.innerHeight * 0.75) {
            el.classList.add("is-visible");
        }
    });

    document.querySelectorAll("[data-share-copy]").forEach(function (btn) {
        btn.addEventListener("click", async function () {
            const url = btn.dataset.url;
            if (!url || !navigator.clipboard) return;
            await navigator.clipboard.writeText(url);
            btn.classList.add("is-copied");
            window.setTimeout(function () {
                btn.classList.remove("is-copied");
            }, 1500);
        });
    });

    const tocLinks = document.querySelectorAll("[data-toc-link]");
    if (tocLinks.length && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const headings = Array.from(tocLinks)
            .map(function (link) {
                const id = link.getAttribute("href")?.slice(1);
                return id ? document.getElementById(id) : null;
            })
            .filter(Boolean);

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    tocLinks.forEach(function (link) {
                        link.classList.toggle("is-active", link.getAttribute("href") === "#" + entry.target.id);
                    });
                });
            },
            { rootMargin: "-20% 0px -70% 0px", threshold: 0 }
        );

        headings.forEach(function (heading) {
            observer.observe(heading);
        });
    }

    const commentForm = document.getElementById("bd-comment-form");
    const commentNote = document.getElementById("bd-comment-note");
    if (commentForm) {
        commentForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const name = commentForm.querySelector("#comment-name")?.value.trim();
            const email = commentForm.querySelector("#comment-email")?.value.trim();
            const message = commentForm.querySelector("#comment-message")?.value.trim();

            if (!name || !email || !message) {
                if (commentNote) {
                    commentNote.textContent = "Please fill in all fields before submitting.";
                    commentNote.className = "bd-comment-form__note is-error";
                }
                return;
            }

            if (commentNote) {
                commentNote.textContent = "Thank you! Your comment has been received and will appear after moderation.";
                commentNote.className = "bd-comment-form__note is-success";
            }
            commentForm.reset();
        });
    }
});
