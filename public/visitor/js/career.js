document.addEventListener("DOMContentLoaded", function () {
    const detailModal = document.getElementById("careerDetailModal");
    const detailBody = document.getElementById("careerDetailBody");
    const applyModal = document.getElementById("careerApplyModal");
    const positionInput = document.getElementById("career_position");
    const positionLockedInput = document.getElementById("position_locked_input");

    if (!detailModal || !detailBody || !applyModal || !positionInput || !positionLockedInput) {
        return;
    }

    function setPositionLock(locked) {
        const on = locked === true || locked === "1" || locked === 1;
        positionInput.readOnly = on;
        positionLockedInput.value = on ? "1" : "0";
        positionInput.classList.toggle("bg-gray-100", on);
    }

    function openCareerDetail(careerId) {
        const template = document.getElementById("career-detail-" + careerId);
        if (!template) return;
        detailBody.innerHTML = "";
        detailBody.appendChild(template.content.cloneNode(true));
        detailModal.hidden = false;
        detailModal.classList.add("detail-modal-open");
        document.body.classList.add("overflow-hidden");
        detailModal.scrollTop = 0;
        detailBody.querySelectorAll(".cd-reveal, .pd-reveal").forEach(function (el) {
            el.classList.add("is-visible");
        });
    }

    function closeCareerDetail() {
        detailModal.hidden = true;
        detailModal.classList.remove("detail-modal-open");
        detailBody.innerHTML = "";
        document.body.classList.remove("overflow-hidden");
    }

    function openCareerModal(position, lockPosition) {
        positionInput.value = position || "";
        setPositionLock(!!lockPosition && !!position);
        applyModal.classList.add("career-modal-open");
        document.body.classList.add("overflow-hidden");
        setTimeout(function () {
            document.getElementById("career_fullname")?.focus();
        }, 50);
    }

    function closeCareerModal() {
        applyModal.classList.remove("career-modal-open");
        if (!detailModal.classList.contains("detail-modal-open")) {
            document.body.classList.remove("overflow-hidden");
        }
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
            openCareerModal(applyTrigger.getAttribute("data-position") || "", applyTrigger.getAttribute("data-lock-position") === "1");
            return;
        }

        if (t.classList.contains("career-detail-close") || t.closest(".career-detail-close")) {
            if (detailModal.contains(t)) closeCareerDetail();
            return;
        }

        if (t.classList.contains("career-modal-close") || t.closest(".career-modal-close")) {
            if (applyModal.contains(t)) closeCareerModal();
            return;
        }

        if (t === detailModal) closeCareerDetail();
        if (t === applyModal) closeCareerModal();
    });

    document.querySelectorAll(".cd-reveal").forEach(function (el) {
        el.classList.add("is-visible");
    });

    const pageData = document.getElementById("career-page-data");
    if (pageData?.dataset.reopenApply === "1") {
        applyModal.classList.add("career-modal-open");
        document.body.classList.add("overflow-hidden");
        setPositionLock(pageData.dataset.positionLocked === "1");
    }
});
