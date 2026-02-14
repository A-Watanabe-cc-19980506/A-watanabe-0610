const target = ["orange", "strawberry", "grape"];

// Body Header 表示動画

// Circle 表示動画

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

const observerAfterLoad = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
        }
    });
}, observerOptions);

window.addEventListener("scroll", () => {
    isScrolled = true;
    const targets = document.querySelectorAll(".fruit-life__body");
    targets.forEach(el => observerAfterScroll.observe(el));
}, scrollOptions);

document.addEventListener("DOMContentLoaded", () => {
    const targets = document.querySelectorAll(".circle, .main-header__text");
    targets.forEach(el => observerAfterLoad.observe(el));
});


// Button Event
document.getElementById("strawberry-btn").addEventListener("click", function () {
    showDisplay("strawberry")
})
document.getElementById("orange-btn").addEventListener("click", function () {
    showDisplay("orange")
})
document.getElementById("grape-btn").addEventListener("click", function () {
    showDisplay("grape")
})

function showDisplay(pTargetDisplay) {
    resetVisible();
    setVisible(pTargetDisplay, true);
}
function resetVisible() {
    target.forEach(element => {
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