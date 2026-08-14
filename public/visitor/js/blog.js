document.addEventListener("DOMContentLoaded", function () {
    const page = document.getElementById("bl-page");
    if (!page) return;

    const skeleton = document.getElementById("bl-skeleton");
    const loadMoreBtn = document.getElementById("bl-load-more");
    const cardsGrid = document.getElementById("bl-cards-grid");

    function showContent() {
        if (skeleton) skeleton.classList.add("is-hidden");
    }

    window.setTimeout(showContent, 320);

    function initShareButtons(root) {
        (root || document).querySelectorAll("[data-share-blog]").forEach(function (btn) {
            if (btn.dataset.shareBound) return;
            btn.dataset.shareBound = "1";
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
    }

    initShareButtons();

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
            initShareButtons(cardsGrid);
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
