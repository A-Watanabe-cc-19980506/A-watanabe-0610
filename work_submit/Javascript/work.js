const target = ["orange", "strawberry", "grape"];

// 紹介文表示動画
const observerOptions = {
    threshold: 0.5,
}
const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
        }
    });
}, observerOptions);

document.addEventListener("DOMContentLoaded", () => {
    const targets = document.querySelectorAll(".fruit-life__body");
    targets.forEach(el => observer.observe(el));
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