document.addEventListener("DOMContentLoaded", () => {
    const grid = document.getElementById("project-grid");
    const filterBtns = document.querySelectorAll(".pd-filter");
    const projects = document.querySelectorAll(".project-card");
    const detailModal = document.getElementById("projectDetailModal");
    const detailBody = document.getElementById("projectDetailBody");
    const detailUrl = grid?.dataset.projectDetailUrl || "";

    const projectOrder = Array.from(new Set(
        Array.from(document.querySelectorAll("[data-project-id]"))
            .map((el) => el.getAttribute("data-project-id"))
            .filter(Boolean)
    ));

    function applySegmentVisibility(filter) {
        if (grid) grid.dataset.activeFilter = filter;
        projects.forEach((project) => {
            const webSeg = project.querySelector(".project-segment-web");
            const mobSeg = project.querySelector(".project-segment-mobile");
            if (filter === "all") {
                const cat = project.dataset.category || "web";
                if (cat === "mobile") {
                    webSeg?.classList.add("hidden");
                    mobSeg?.classList.remove("hidden");
                } else {
                    webSeg?.classList.remove("hidden");
                    mobSeg?.classList.add("hidden");
                }
            } else if (filter === "web") {
                webSeg?.classList.remove("hidden");
                mobSeg?.classList.add("hidden");
            } else if (filter === "mobile") {
                webSeg?.classList.add("hidden");
                mobSeg?.classList.remove("hidden");
            }
        });
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const filter = btn.getAttribute("data-filter");
            filterBtns.forEach((b) => b.classList.toggle("is-active", b === btn));

            projects.forEach((project) => {
                const cat = project.dataset.category || "web";
                let show = filter === "all";
                if (!show && filter === "web") show = cat === "web" || cat === "both";
                else if (!show && filter === "mobile") show = cat === "mobile" || cat === "both";
                project.style.display = show ? "" : "none";
            });

            applySegmentVisibility(filter);
        });
    });

    function buildRelatedCards(currentId) {
        const relatedWrap = detailBody.querySelector("[data-project-related]");
        const relatedGrid = detailBody.querySelector("[data-project-related-grid]");
        if (!relatedWrap || !relatedGrid) return;

        const cards = Array.from(document.querySelectorAll(".project-card"))
            .filter((card) => card.dataset.projectId !== currentId)
            .slice(0, 3);

        relatedGrid.innerHTML = "";
        if (!cards.length) {
            relatedWrap.hidden = true;
            return;
        }

        cards.forEach((card) => {
            const clone = card.cloneNode(true);
            clone.classList.remove("hidden");
            clone.querySelectorAll(".project-segment").forEach((seg, i) => {
                seg.classList.toggle("hidden", i > 0);
            });
            relatedGrid.appendChild(clone);
        });
        relatedWrap.hidden = false;
    }

    function updateProjectNav(currentId) {
        const index = projectOrder.indexOf(String(currentId));
        const prevBtn = detailBody.querySelector("[data-project-prev]");
        const nextBtn = detailBody.querySelector("[data-project-next]");
        const prevTitle = detailBody.querySelector("[data-project-prev-title]");
        const nextTitle = detailBody.querySelector("[data-project-next-title]");
        if (index < 0) return;

        const prevId = index > 0 ? projectOrder[index - 1] : null;
        const nextId = index < projectOrder.length - 1 ? projectOrder[index + 1] : null;

        if (prevBtn) {
            prevBtn.hidden = !prevId;
            if (prevId) {
                prevBtn.dataset.projectId = prevId;
                const prevCard = document.querySelector(`.project-card[data-project-id="${prevId}"]`);
                if (prevTitle) prevTitle.textContent = prevCard?.dataset.projectTitle || "";
            }
        }

        if (nextBtn) {
            nextBtn.hidden = !nextId;
            if (nextId) {
                nextBtn.dataset.projectId = nextId;
                const nextCard = document.querySelector(`.project-card[data-project-id="${nextId}"]`);
                if (nextTitle) nextTitle.textContent = nextCard?.dataset.projectTitle || "";
            }
        }
    }

    async function openProjectModal(projectId) {
        if (!detailModal || !detailBody || !projectId) return;
        detailBody.innerHTML = '<div class="detail-modal__loading"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Loading project…</div>';
        detailModal.hidden = false;
        detailModal.classList.add("detail-modal-open");
        document.body.classList.add("overflow-hidden");
        detailModal.scrollTop = 0;

        try {
            const res = await fetch(detailUrl.replace("__ID__", projectId), {
                headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
            });
            if (!res.ok) throw new Error("Failed to load");
            const data = await res.json();
            detailBody.innerHTML = data.html || "<p>Content unavailable.</p>";
            detailBody.querySelectorAll(".cd-reveal, .pd-reveal").forEach((el) => el.classList.add("is-visible"));
            updateProjectNav(projectId);
            buildRelatedCards(String(projectId));
        } catch {
            detailBody.innerHTML = '<p class="detail-modal__error">Unable to load project details.</p>';
        }
    }

    function closeProjectModal() {
        if (!detailModal || !detailBody) return;
        detailModal.hidden = true;
        detailModal.classList.remove("detail-modal-open");
        detailBody.innerHTML = "";
        document.body.classList.remove("overflow-hidden");
    }

    document.addEventListener("click", (ev) => {
        const t = ev.target;
        if (!(t instanceof Element)) return;

        const trigger = t.closest("[data-project-detail]");
        if (trigger) {
            ev.preventDefault();
            openProjectModal(trigger.getAttribute("data-project-id"));
            return;
        }

        const prev = t.closest("[data-project-prev]");
        if (prev?.dataset.projectId) {
            openProjectModal(prev.dataset.projectId);
            return;
        }

        const next = t.closest("[data-project-next]");
        if (next?.dataset.projectId) {
            openProjectModal(next.dataset.projectId);
            return;
        }

        if (t.classList.contains("project-modal-close") || t.closest(".project-modal-close")) {
            if (detailModal?.contains(t)) closeProjectModal();
            return;
        }

        if (t === detailModal) closeProjectModal();
    });

    document.querySelectorAll(".pd-reveal, .cd-reveal").forEach((el) => el.classList.add("is-visible"));
    applySegmentVisibility("all");
});
