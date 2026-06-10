document.addEventListener("DOMContentLoaded", () => {
    const grid = document.getElementById("project-grid");
    const filterBtns = document.querySelectorAll(".filter-btn");
    const projects = document.querySelectorAll(".project-card");
    const detailModal = document.getElementById("projectDetailModal");
    const detailBody = document.getElementById("projectDetailBody");
    const detailUrl = grid?.dataset.projectDetailUrl || "";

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
            filterBtns.forEach((b) => {
                b.classList.remove("bg-primary", "text-white");
                b.classList.add("bg-gray-200", "text-gray-700");
            });
            btn.classList.remove("bg-gray-200", "text-gray-700");
            btn.classList.add("bg-primary", "text-white");

            projects.forEach((project) => {
                const cat = project.dataset.category || "web";
                let show = filter === "all";
                if (!show && filter === "web") show = cat === "web" || cat === "both";
                else if (!show && filter === "mobile") show = cat === "mobile" || cat === "both";
                else if (!show) show = cat === filter;
                project.style.display = show ? "" : "none";
            });

            applySegmentVisibility(filter);
        });
    });

    async function openProjectModal(projectId) {
        if (!detailModal || !detailBody || !projectId) return;
        detailBody.innerHTML = '<p class="text-gray-500 py-8 text-center">Loading...</p>';
        detailModal.classList.add("project-modal-open");
        document.body.classList.add("overflow-hidden");

        try {
            const res = await fetch(detailUrl.replace("__ID__", projectId), {
                headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
            });
            if (!res.ok) throw new Error("Failed to load");
            const data = await res.json();
            detailBody.innerHTML = data.html || "<p>Content unavailable.</p>";
        } catch {
            detailBody.innerHTML = "<p class=\"text-red-500 py-8 text-center\">Unable to load project details.</p>";
        }
    }

    function closeProjectModal() {
        if (!detailModal || !detailBody) return;
        detailModal.classList.remove("project-modal-open");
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

        if (t.classList.contains("project-modal-close") || t.closest(".project-modal-close")) {
            if (detailModal?.contains(t)) closeProjectModal();
            return;
        }

        if (t === detailModal) closeProjectModal();
    });

    applySegmentVisibility("all");
});
