document.addEventListener("DOMContentLoaded", function () {
    const page = document.getElementById("bl-page");
    if (!page) return;

    const skeleton = document.getElementById("bl-skeleton");
    const loadMoreBtn = document.getElementById("bl-load-more");
    const cardsGrid = document.getElementById("bl-cards-grid");

    const STORAGE_LIKES = "flipcode-blog-likes";
    const STORAGE_BOOKMARKS = "flipcode-blog-bookmarks";

    function showContent() {
        if (skeleton) skeleton.classList.add("is-hidden");
    }

    window.setTimeout(showContent, 320);

    function getStoredJson(key) {
        try {
            return JSON.parse(localStorage.getItem(key) || "{}");
        } catch {
            return {};
        }
    }

    function setStoredJson(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    }

    function initEngagement() {
        const likes = getStoredJson(STORAGE_LIKES);
        const bookmarks = getStoredJson(STORAGE_BOOKMARKS);

        document.querySelectorAll("[data-like-count]").forEach(function (el) {
            const card = el.closest("[data-blog-id]");
            const id = card?.dataset.blogId;
            if (id && likes[id]) el.textContent = String(likes[id]);
        });

        document.querySelectorAll("[data-bookmark-blog]").forEach(function (btn) {
            const id = btn.dataset.id;
            if (id && bookmarks[id]) {
                btn.classList.add("is-active");
                btn.querySelector("i")?.classList.replace("far", "fas");
            }
        });
    }

    document.querySelectorAll("[data-bookmark-blog]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const id = btn.dataset.id;
            if (!id) return;
            const bookmarks = getStoredJson(STORAGE_BOOKMARKS);
            const active = !bookmarks[id];
            if (active) bookmarks[id] = true;
            else delete bookmarks[id];
            setStoredJson(STORAGE_BOOKMARKS, bookmarks);
            btn.classList.toggle("is-active", active);
            const icon = btn.querySelector("i");
            if (icon) icon.className = active ? "fas fa-bookmark" : "far fa-bookmark";
        });
    });

    document.querySelectorAll("[data-share-blog]").forEach(function (btn) {
        btn.addEventListener("click", async function () {
            const url = btn.dataset.url;
            const title = btn.dataset.title || document.title;
            if (navigator.share && url) {
                try {
                    await navigator.share({ title, url });
                    return;
                } catch {
                    /* fall through */
                }
            }
            if (url && navigator.clipboard) {
                await navigator.clipboard.writeText(url);
                btn.classList.add("is-copied");
                window.setTimeout(() => btn.classList.remove("is-copied"), 1500);
            }
        });
    });

    document.querySelectorAll(".bl-card").forEach(function (card) {
        const likeEl = card.querySelector("[data-like-count]");
        if (!likeEl) return;
        card.addEventListener("dblclick", function () {
            const id = card.dataset.blogId;
            if (!id) return;
            const likes = getStoredJson(STORAGE_LIKES);
            likes[id] = (likes[id] || 0) + 1;
            setStoredJson(STORAGE_LIKES, likes);
            likeEl.textContent = String(likes[id]);
            card.classList.add("is-liked");
            window.setTimeout(() => card.classList.remove("is-liked"), 400);
        });
    });

    initEngagement();

    if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const revealObserver = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -30px 0px" }
        );
        document.querySelectorAll(".bl-reveal").forEach(function (el) {
            revealObserver.observe(el);
        });
    } else {
        document.querySelectorAll(".bl-reveal").forEach(function (el) {
            el.classList.add("is-visible");
        });
    }

    document.querySelectorAll(".bl-btn").forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            const rect = btn.getBoundingClientRect();
            const ripple = document.createElement("span");
            ripple.className = "bl-ripple";
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + "px";
            ripple.style.left = e.clientX - rect.left - size / 2 + "px";
            ripple.style.top = e.clientY - rect.top - size / 2 + "px";
            btn.appendChild(ripple);
            window.setTimeout(() => ripple.remove(), 600);
        });
    });

    loadMoreBtn?.addEventListener("click", async function () {
        const nextUrl = loadMoreBtn.dataset.nextUrl;
        if (!nextUrl || !cardsGrid) return;
        loadMoreBtn.disabled = true;
        loadMoreBtn.textContent = "Loading…";
        try {
            const res = await fetch(nextUrl, { headers: { "X-Requested-With": "XMLHttpRequest" } });
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, "text/html");
            const newCards = doc.querySelectorAll("#bl-cards-grid .bl-card");
            newCards.forEach(function (card) {
                cardsGrid.appendChild(card);
            });
            initEngagement();
            const newLoadMore = doc.querySelector("#bl-load-more");
            if (newLoadMore?.dataset.nextUrl) {
                loadMoreBtn.dataset.nextUrl = newLoadMore.dataset.nextUrl;
                loadMoreBtn.disabled = false;
                loadMoreBtn.textContent = "Load more articles";
            } else {
                loadMoreBtn.closest(".bl-load-more")?.remove();
            }
        } catch {
            loadMoreBtn.disabled = false;
            loadMoreBtn.textContent = "Load more articles";
        }
    });
});
