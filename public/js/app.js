// Scroll Reveal Animation - Robust Version
const revealElements = document.querySelectorAll(".reveal");

const scrollReveal = function () {
    for (let i = 0; i < revealElements.length; i++) {
        // Trigger if element is anywhere within the viewport + 100px buffer
        const rect = revealElements[i].getBoundingClientRect();
        const isElementVisible = (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) + 100 &&
            rect.bottom >= -100
        );

        if (isElementVisible) {
            revealElements[i].classList.add("active");
        }
    }
}

// Initial check on load and DOM ready
window.addEventListener("scroll", scrollReveal);
window.addEventListener("load", scrollReveal);
document.addEventListener("DOMContentLoaded", scrollReveal);

// Immediate check
scrollReveal();

// Navbar Scroll Effect
const navbar = document.getElementById("navbar");
const navScroll = function () {
    if (window.pageYOffset > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
};

window.addEventListener("scroll", navScroll);

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== "#") {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }
    });
});

// Mobile Menu Toggle
const mobileMenuToggle = document.getElementById("mobile-menu-toggle");
const mobileMenuClose = document.getElementById("mobile-menu-close");
const mobileMenu = document.getElementById("mobile-menu");

if (mobileMenuToggle && mobileMenu) {
    mobileMenuToggle.addEventListener("click", () => {
        mobileMenu.classList.add("active");
        document.body.style.overflow = "hidden"; // Prevent scroll
    });
}

if (mobileMenuClose && mobileMenu) {
    mobileMenuClose.addEventListener("click", () => {
        mobileMenu.classList.remove("active");
        document.body.style.overflow = ""; // Restore scroll
    });
}

// Close mobile menu on link click
document.querySelectorAll(".mobile-nav-links a").forEach(link => {
    link.addEventListener("click", () => {
        mobileMenu.classList.remove("active");
        document.body.style.overflow = "";
    });
});
