/*hamburger menu*/

const menuBtn = document.querySelector("#menu-btn");
const navLinks = document.querySelector(".nav-links");
menuBtn.addEventListener("click", () => {
    navLinks.classList.toggle("active");
    const isOpen = navLinks.classList.contains("active");
    menuBtn.innerHTML = isOpen ? "&times;" : "&#9776;";
    menuBtn.setAttribute("aria-expanded", isOpen);
});

/* closing menu*/

const navItems = document.querySelectorAll(".nav-links a");
navItems.forEach(link => {
    link.addEventListener("click", () => {
        navLinks.classList.remove("active");
        menuBtn.innerHTML = "&#9776;";
        menuBtn.setAttribute("aria-expanded", "false");

    });

});

/* ACTIVE NAVIGATION LINK*/

const sections = document.querySelectorAll("section");
window.addEventListener("scroll", () => {

    let currentSection = "";
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (window.scrollY >= sectionTop - 200) {
            currentSection = section.getAttribute("id");

        }

    });

    navItems.forEach(link => {
        link.classList.remove("active-link");
        if (link.getAttribute("href") === "#" + currentSection) {
            link.classList.add("active-link");

        }

    });

});
/*  contact form*/

const contactForm = document.querySelector("#contact-form");
const formButton = contactForm.querySelector('button[type="submit"]');
const formMessage = document.createElement("p");

formMessage.classList.add("form-message");
contactForm.appendChild(formMessage);
contactForm.addEventListener("submit", event => {

    event.preventDefault();
    const name = contactForm.querySelector('input[type="text"]').value.trim();
    const email = contactForm.querySelector('input[type="email"]').value.trim();
    const message = contactForm.querySelector("textarea").value.trim();

    if (!name || !email || !message) {
        formMessage.textContent = "Please fill in all fields.";
        formMessage.style.color = "red";
        return;

    }

formMessage.textContent = `Thank you, ${name}! Your message is ready, `;
 formMessage.style.color = "var(--primary)";

    contactForm.reset();

});
/* LIGHT / DARK MODE */

const themeBtn = document.querySelector("#theme-btn");

// Load saved theme or use dark mode
let currentTheme = localStorage.getItem("theme") || "dark";

// Apply theme
function applyTheme(theme) {

document.body.setAttribute("data-theme", theme);
themeBtn.textContent = theme === "dark" ? "☀️" : "🌙";

    themeBtn.setAttribute(
        "aria-label",
        theme === "dark"
            ? "Switch to light mode"
            : "Switch to dark mode"
    );

}

// Apply theme when website loads
applyTheme(currentTheme);
// Toggle theme on click
themeBtn.addEventListener("click", () => {

currentTheme = currentTheme === "dark" ? "light" : "dark";
applyTheme(currentTheme);
localStorage.setItem("theme", currentTheme);

});