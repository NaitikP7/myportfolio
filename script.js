// =============================================
// LOADER + NAME ANIMATION
// =============================================
window.addEventListener("load", () => {
    const loader = document.getElementById("loader");
    const firstName = document.querySelector(".first-name");
    const lastName = document.querySelector(".last-name");

    // Fade out loader after bar animation completes (~2s)
    setTimeout(() => {
        loader.classList.add("fade-out");

        // Trigger name slide-in after loader starts fading
        setTimeout(() => {
            if (firstName) firstName.classList.add("animate");
            if (lastName) lastName.classList.add("animate");
        }, 300);

        // Remove loader from DOM after transition
        setTimeout(() => {
            loader.style.display = "none";
        }, 800);
    }, 2000);
});

// =============================================
// SKILLS
// =============================================
let skill1 = [];

fetch("data/skills.json")
    .then(response => response.json())
    .then(data => {
        skill1 = [...data];
        displayCards(data);
    })
    .catch(error => console.error("Error loading skills:", error));

function displayCards(skills) {
    let container = document.getElementById("skills-container");
    container.classList.add("skills-grid");
    container.innerHTML = "";
    skills.forEach(skill => {
        const card = document.createElement("div");
        card.classList.add("skill-card");

        card.innerHTML = `
            <div class="skill-card-content">
                <div class="skill-icon">
                    <img src="${skill.image}" alt="${skill.name}" title="${skill.name}">
                </div>
                <div class="skill-name">${skill.name}</div>
            </div>
        `;

        container.appendChild(card);
    })
}

// =============================================
// QUALIFICATIONS
// =============================================
fetch("data/qualifications.json")
    .then(response => response.json())
    .then(data => {
        display(data);
    })
    .catch(error => console.error("Error loading qualifications:", error));

function display(datas) {
    let container = document.getElementById("q-desp");
    datas.forEach(data => {
        container.innerHTML += `
            <h3><i class="fa-brands fa-slack"></i>\t${data.title}</h3>
            <p>${data.desc.replace(/\n/g, '<br>')}</p>
        `;
        container.classList.add("details");
    })
}

// =============================================
// NOTIFY BUTTON
// =============================================
let notify = document.getElementById("notify");
let button = document.createElement("button");

button.classList.add("notify-btn");
button.innerText = "NOTIFY";

notify.appendChild(button);

button.addEventListener("click", () => {
    window.location.href = "#contact";
})

// =============================================
// HAMBURGER MENU
// =============================================
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");

if (hamburger && navLinks) {
    hamburger.addEventListener("click", () => {
        hamburger.classList.toggle("open");
        navLinks.classList.toggle("open");
    });

    // Close menu when a nav link is clicked
    navLinks.querySelectorAll(".nav-link").forEach(link => {
        link.addEventListener("click", () => {
            hamburger.classList.remove("open");
            navLinks.classList.remove("open");
        });
    });
}

// =============================================
// BACK TO TOP BUTTON
// =============================================
const backToTopBtn = document.getElementById("back-to-top");
const homeSection = document.getElementById("home");

if (backToTopBtn && homeSection) {
    // Use IntersectionObserver to detect when home section is out of view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                backToTopBtn.classList.remove("show");
            } else {
                backToTopBtn.classList.add("show");
            }
        });
    }, { threshold: 0.15 });

    observer.observe(homeSection);

    backToTopBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
}
