// Scroll Reveal Animation
const revealElements = document.querySelectorAll(".reveal");

const scrollReveal = function () {
    for (let i = 0; i < revealElements.length; i++) {
        const isElementOnScreen = revealElements[i].getBoundingClientRect().top < window.innerHeight - 50;

        if (isElementOnScreen) {
            revealElements[i].classList.add("active");
        }
    }
}

window.addEventListener("scroll", scrollReveal);
window.addEventListener("load", scrollReveal);

// Navbar Scroll Effect
const navbar = document.getElementById("navbar");
window.onscroll = function () {
    if (window.pageYOffset > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
};

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
