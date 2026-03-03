const targetFruits = ["orange", "strawberry", "grape"];

// 紹介文表示動画
let isScrolled = false;
const observerOptions = { threshold: 0.5, };
const scrollOptions = { once: true };

const observerAfterScroll = new IntersectionObserver((entries, observer) => {
    if (isScrolled) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-visible");
            }
        });
    }
}, observerOptions);

window.addEventListener("scroll", () => {
    isScrolled = true;
    const targets = document.querySelectorAll(".fruit-life__body");
    targets.forEach(el => observerAfterScroll.observe(el));
}, scrollOptions);

// Main Header ,Circle 表示動画
document.addEventListener("DOMContentLoaded", () => {
    const targets = document.querySelectorAll(".circle, .main-header__text");
    targets.forEach(el => el.classList.remove("is-visible"));
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            targets.forEach(el => el.classList.add("is-visible"));
        });
    });
});


// Button Event
// document.getElementById("strawberry-btn").addEventListener("click", function () {
//     showDisplay("strawberry")
// });
// document.getElementById("orange-btn").addEventListener("click", function () {
//     showDisplay("orange")
// });
// document.getElementById("grape-btn").addEventListener("click", function () {
//     showDisplay("grape")
// });
targetFruits.forEach(fruit => {
    const btn = document.getElementById(`${fruit}-btn`);
    if (btn) {
        btn.addEventListener("click", () => showDisplay(fruit));
    }
})

function showDisplay(pTargetDisplay) {
    resetVisible();
    setVisible(pTargetDisplay, true);
}
function resetVisible() {
    targetFruits.forEach(element => {
        setVisible(element, false)
    });
}
function setVisible(pTarget, pVisible) {
    const targetImg = "img-" + pTarget;
    const targetContainer = pTarget + "-container";
    let visibility = pVisible ? "visible" : "hidden";
    let target = document.getElementById(targetImg);
    target.style.visibility = visibility;
    target = document.getElementById(targetContainer);
    target.style.visibility = visibility;
}


// Mobile Menu
const mobileMenuBtn = document.getElementById("mobile-menu-btn");
const mobileOverlay = document.getElementById("mobile-overlay");
const mobileMenu = document.getElementById("mobile-menu");

mobileMenuBtn.addEventListener("click", function () {
    mobileMenu.classList.add("is-active");
    mobileOverlay.classList.add("is-active");
    mobileMenuBtn.classList.add("is-active");
});

mobileOverlay.addEventListener("click", function () {
    mobileMenu.classList.remove("is-active");
    mobileOverlay.classList.remove("is-active");
    mobileMenuBtn.classList.remove("is-active");
});

const mobileLinks = mobileMenu.querySelectorAll("a");
mobileLinks.forEach(element => {
    element.addEventListener("click", function () {
        mobileMenu.classList.remove("is-active");
        mobileOverlay.classList.remove("is-active");
        mobileMenuBtn.classList.remove("is-active");
    });
});
