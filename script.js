

const menuBtn = document.querySelector("#menubtn");
const navLinks = document.querySelector(".navlinks");
menuBtn.addEventListener("click", () => {
    navLinks.classList.toggle("active");
    const isOpen = navLinks.classList.contains("active");
    menuBtn.innerHTML = isOpen ? "&times;" : "&#9776;";
    menuBtn.setAttribute("aria-expanded", isOpen);
});



const navItems = document.querySelectorAll(".navlinks a");
navItems.forEach(link => {
    link.addEventListener("click", () => {
        navLinks.classList.remove("active");
        menuBtn.innerHTML = "&#9776;";
        menuBtn.setAttribute("aria-expanded", "false");

    });

});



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
        link.classList.remove("activelink");
        if (link.getAttribute("href") === "#" + currentSection) {
            link.classList.add("activelink");

        }

    });

});



const themeBtn = document.querySelector("#theme-btn");


let currentTheme = localStorage.getItem("theme") || "dark";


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


applyTheme(currentTheme);

themeBtn.addEventListener("click", () => {

currentTheme = currentTheme === "dark" ? "light" : "dark";
applyTheme(currentTheme);
localStorage.setItem("theme", currentTheme);

});