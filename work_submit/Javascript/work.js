// =====================================
// ページ読み込み時
// =====================================
window.addEventListener("DOMContentLoaded", () => {
    showCircleAndTitleSequentially();
    showHeroText();

    slides.forEach(slide => slide.style.display = "none");
    switchSlide(0);
});

// 左から順に円と文字を表示
function showCircleAndTitleSequentially() {
    const circleAreas = document.querySelectorAll(".card-header");
    const circleTitles = document.querySelectorAll(".card-title");

    circleAreas.forEach((circle, i) => {
        setTimeout(() => {
            circle.style.opacity = "1";
            if (circleTitles[i]) circleTitles[i].style.opacity = "1";
        }, i * 300); 
    });
}

// =====================================
// スライダー制御
// =====================================
const indicatorDots = document.querySelectorAll(".slider-control span");
const slides = document.querySelectorAll(".slide-item");

indicatorDots.forEach((dot, idx) => {
    dot.addEventListener("click", () => switchSlide(idx));
});

function switchSlide(activeIndex) {
    slides.forEach(slide => {
        slide.style.display = "none";
    });
    slides[activeIndex].style.display = "flex";
}

// =====================================
// トップテキスト表示
// =====================================
function showHeroText() {
    const heroText = document.querySelector(".top-text");
    if (heroText) {
        heroText.style.opacity = "1";
    }
}

// =====================================
// ハンバーガーメニュークリック時に閉じる
// =====================================
const navLinks = document.querySelectorAll(".menu-panel a");
const toggleInput = document.getElementById("menuToggle");

navLinks.forEach(anchor => {
    anchor.addEventListener("click", () => {
        toggleInput.checked = false;
    });
});

// =====================================
// スクロール時にテキストを出す
// =====================================
window.addEventListener("scroll", handleScrollFade);

function handleScrollFade() {
    const cardSection = document.querySelector(".card-container");
    if (!cardSection) return;

    const sectionPosition = cardSection.getBoundingClientRect().top;
    const viewportHeight = window.innerHeight;

    if (sectionPosition < viewportHeight) {
        const paragraphs = document.querySelectorAll(".fade-in-text");
        paragraphs.forEach(p => p.classList.add("show"));
    }
}