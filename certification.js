// certification.js - no auto-play, no fallbacks

document.addEventListener("DOMContentLoaded", () => {
    const carousel = document.getElementById("certifications-carousel");
    const arrowBtns = document.querySelectorAll(".certifications-wrapper i");
    const wrapper = document.querySelector(".certifications-wrapper");
    const modal = document.getElementById("cert-modal");
    const closeBtn = document.getElementById("cert-close");
    const modalImg = document.getElementById("cert-modal-img");
    const modalTitle = document.getElementById("cert-modal-title");
    const modalDesc = document.getElementById("cert-modal-desc");
    const modalYear = document.getElementById("cert-modal-year");

    let isDragging = false;
    let startX = 0;
    let startScrollLeft = 0;

    // Load certifications from JSON (no fallbacks)
    async function loadCertifications() {
        if (!carousel) return;

        try {
            const res = await fetch("data/certifications.json?nocache=" + Date.now());
            const data = await res.json();

            if (!Array.isArray(data) || data.length === 0) {
                console.warn("certifications.json is empty or not an array");
                // show nothing if empty
                carousel.innerHTML = "";
                return;
            }

            displayCertifications(data);
            setupCarousel();
        } catch (err) {
            console.error("Failed to load certifications.json:", err);
            // show nothing on error
            carousel.innerHTML = "";
        }
    }

    function displayCertifications(certs) {
        carousel.innerHTML = "";

        const groupSize = 6;
        for (let i = 0; i < certs.length; i += groupSize) {
            const group = certs.slice(i, i + groupSize);
            createGroup(group);
        }
    }

    function createGroup(certGroup) {
        const li = document.createElement("li");
        li.className = "cert-group";

        certGroup.forEach(cert => {
            const card = document.createElement("div");
            card.className = "certification-card";
            card.innerHTML = `
                <div class="certification-img-container">
                    <img src="${cert.img}" alt="${cert.name}" loading="lazy">
                </div>
                <div class="certification-card-content">
                    <h3>${cert.name}</h3>
                    <p class="cert-year">${cert.year}</p>
                </div>
            `;
            card.addEventListener("click", () => openModal(cert));
            li.appendChild(card);
        });

        // Fill remaining slots so grid is always 6 (2 rows × 3)
        while (li.children.length < 6) {
            const empty = document.createElement("div");
            empty.className = "certification-card";
            empty.style.visibility = "hidden";
            li.appendChild(empty);
        }

        carousel.appendChild(li);
    }

    // -------- MODAL --------
    function openModal(cert) {
        modalImg.innerHTML = `<img src="${cert.img}" alt="${cert.title}">`;
        modalTitle.textContent = cert.title;
        modalDesc.textContent = cert.description;
        modalYear.textContent = `Year: ${cert.year}`;

        modal.style.display = "flex";
        document.body.style.overflow = "hidden";
    }

    function closeModal() {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", closeModal);
    }

    if (modal) {
        modal.addEventListener("click", (e) => {
            if (e.target === modal) closeModal();
        });
    }

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.style.display === "flex") {
            closeModal();
        }
    });

    // -------- CAROUSEL (drag + arrows, NO AUTOPLAY) --------
    function setupCarousel() {
        const firstGroup = carousel.querySelector(".cert-group");
        if (!firstGroup) return;

        const groupWidth = firstGroup.offsetWidth + 20;

        const dragStart = (e) => {
            isDragging = true;
            carousel.classList.add("dragging");
            startX = e.pageX || (e.touches && e.touches[0].pageX);
            startScrollLeft = carousel.scrollLeft;
        };

        const dragging = (e) => {
            if (!isDragging) return;
            const x = e.pageX || (e.touches && e.touches[0].pageX);
            const walk = x - startX;
            carousel.scrollLeft = startScrollLeft - walk;
        };

        const dragStop = () => {
            isDragging = false;
            carousel.classList.remove("dragging");
        };

        // Mouse
        carousel.addEventListener("mousedown", dragStart);
        carousel.addEventListener("mousemove", dragging);
        document.addEventListener("mouseup", dragStop);

        // Touch
        carousel.addEventListener("touchstart", dragStart, { passive: true });
        carousel.addEventListener("touchmove", (e) => {
            if (!isDragging) return;
            e.preventDefault();
            dragging(e);
        }, { passive: false });
        carousel.addEventListener("touchend", dragStop);

        // Arrow buttons (manual only)
        arrowBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                carousel.scrollLeft += (btn.id === "cert-left" ? -groupWidth : groupWidth);
            });
        });
    }

    // Start
    loadCertifications();
});
