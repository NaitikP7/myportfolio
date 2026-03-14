let skill1 = [];

fetch("data/skills.json")
    .then(response => response.json())
    .then(data => {
        skill1 = [...data];
        displayCards(data);
    })

function displayCards(skills){
    let container = document.getElementById("container");
    container.innerHTML = "";
    skills.forEach(skill => {
        const card = document.createElement("div");
        const card_img = document.createElement("div");
        const card_content = document.createElement("div"); 
        const icon = document.createElement("div");
        card.classList.add("card");
        card_img.classList.add("card-img");
        card_content.classList.add("card-content");
        icon.classList.add("icon");
        card_img.innerHTML = `
            <img src="${skill.image}">
        `;
        card_content.innerHTML = `
            <p>${skill.name}</p>
        `;

        let full = Math.floor(skill.dots);
        let hasHalf = skill.dots %1 !== 0;
        let empty = 5 - full - (hasHalf? 1 : 0);

        icon.innerHTML = `
            ${`<i class="fa-sharp fa-solid fa-circle"></i>`.repeat(full)}
            ${hasHalf? `<i class="fa-solid fa-circle-half-stroke fa-flip-vertical"></i>`: ""}
            ${`<i class="fa-regular fa-circle"></i>`.repeat(empty)}
        `;
        card_content.appendChild(icon);
        card.appendChild(card_img);
        card.appendChild(card_content);
        container.appendChild(card);
    })
}



fetch("data/qualifications.json")
    .then(response => response.json())
        .then(data => {
            display(data);
        })

function display(datas){
    let container = document.getElementById("q-desp");
    datas.forEach(data =>{
        container.innerHTML += `
            <h3><i class="fa-brands fa-slack"></i>\t${data.title}</h3>
            <p>${data.desc.replace(/\n/g, '<br>')}</p>
        `;
        container.classList.add("details");
    })
}

let notify = document.getElementById("notify");
let button = document.createElement("button");

button.classList.add("notify-btn");
button.innerText = "NOTIFY";

notify.appendChild(button);

button.addEventListener("click", () =>{
    window.location.href = "#contact";
})

// Hamburger menu toggle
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

