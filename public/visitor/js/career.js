document.addEventListener("DOMContentLoaded", function () {
    const detailOffcanvas = document.getElementById("careerDetailOffcanvas");
    const detailBody = document.getElementById("careerDetailBody");
    const applyOffcanvas = document.getElementById("careerApplyOffcanvas");
    const positionInput = document.getElementById("career_position");
    const positionLockedInput = document.getElementById("position_locked_input");

    if (!detailOffcanvas || !detailBody || !applyOffcanvas || !positionInput || !positionLockedInput) {
        return;
    }

    function lockBodyScroll() {
        document.body.classList.add("overflow-hidden");
    }

    function unlockBodyScroll() {
        const anyOpen = detailOffcanvas.classList.contains("is-open") || applyOffcanvas.classList.contains("is-open");
        if (!anyOpen) {
            document.body.classList.remove("overflow-hidden");
        }
    }

    function openOffcanvas(el) {
        el.classList.add("is-open");
        el.setAttribute("aria-hidden", "false");
        lockBodyScroll();
    }

    function closeOffcanvas(el) {
        el.classList.remove("is-open");
        el.setAttribute("aria-hidden", "true");
        unlockBodyScroll();
    }

    function setPositionLock(locked) {
        const on = locked === true || locked === "1" || locked === 1;
        positionInput.readOnly = on;
        positionLockedInput.value = on ? "1" : "0";
        positionInput.classList.toggle("is-readonly", on);
    }

    function openCareerDetail(careerId) {
        const template = document.getElementById("career-detail-" + careerId);
        if (!template) return;
        detailBody.innerHTML = "";
        detailBody.appendChild(template.content.cloneNode(true));
        openOffcanvas(detailOffcanvas);
        detailBody.scrollTop = 0;
        detailBody.querySelectorAll(".cd-reveal, .pd-reveal").forEach(function (el) {
            el.classList.add("is-visible");
        });
    }

    function closeCareerDetail() {
        closeOffcanvas(detailOffcanvas);
        detailBody.innerHTML = "";
    }

    function openCareerApply(position, lockPosition) {
        positionInput.value = position || "";
        setPositionLock(!!lockPosition && !!position);
        openOffcanvas(applyOffcanvas);
        setTimeout(function () {
            document.getElementById("career_fullname")?.focus();
        }, 50);
    }

    function closeCareerApply() {
        closeOffcanvas(applyOffcanvas);
    }

    document.addEventListener("click", function (ev) {
        const t = ev.target;
        if (!(t instanceof Element)) return;

        const detailTrigger = t.closest("[data-career-detail]");
        if (detailTrigger) {
            openCareerDetail(detailTrigger.getAttribute("data-career-id"));
            return;
        }

        const applyTrigger = t.closest("[data-career-apply]");
        if (applyTrigger) {
            openCareerApply(applyTrigger.getAttribute("data-position") || "", applyTrigger.getAttribute("data-lock-position") === "1");
            return;
        }

        if (t.classList.contains("career-offcanvas-close") || t.closest(".career-offcanvas-close")) {
            if (detailOffcanvas.contains(t)) closeCareerDetail();
            return;
        }

        if (t.classList.contains("career-apply-close") || t.closest(".career-apply-close")) {
            if (applyOffcanvas.contains(t)) closeCareerApply();
            return;
        }

        if (t.closest("[data-offcanvas-close]")) {
            if (detailOffcanvas.contains(t)) closeCareerDetail();
            if (applyOffcanvas.contains(t)) closeCareerApply();
        }
    });

    document.addEventListener("keydown", function (ev) {
        if (ev.key !== "Escape") return;
        if (applyOffcanvas.classList.contains("is-open")) closeCareerApply();
        else if (detailOffcanvas.classList.contains("is-open")) closeCareerDetail();
    });

    const pageData = document.getElementById("career-page-data");
    if (pageData?.dataset.reopenApply === "1") {
        openOffcanvas(applyOffcanvas);
        setPositionLock(pageData.dataset.positionLocked === "1");
    }
});
