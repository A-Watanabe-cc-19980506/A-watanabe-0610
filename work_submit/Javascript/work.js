//ページスクロール時の表示
document.addEventListener('DOMContentLoaded', () => {
    const targets = document.querySelectorAll('.scrollInHealth, .scrollInBeauty, .scrollInGift');
    const showOffsetPercentage = 90;
    const pageScroll = (target, opacity) => {
        target.style.transition = "opacity 3s ease"; 
        target.style.opacity = opacity;
    };
    window.addEventListener('scroll', () => {
        const windowHeight = window.innerHeight;
        const offset = windowHeight * (showOffsetPercentage / 100);
        targets.forEach(target => {
            const rect = target.getBoundingClientRect();
            if (rect.top <= offset) {
                pageScroll(target, 1);
            }
        });
    });
});

// ハンバーガーメニュー
const hamburgerButton = document.querySelector('.hamburgerButton');
const hamburgerMenu = document.querySelector('.hamburgerMenu');
const overlay = document.querySelector('.overlay');

// ハンバーガーボタンをクリックしたらメニューが表示され、メニュー以外はマスクされる。
hamburgerButton.addEventListener('click', (event) => {
    event.stopPropagation();
    hamburgerMenu.style.left = "0%";
    overlay.style.display = "block";
}, false);

// メニューバーのリンク以外をクリックしたら左にスライドし、マスクは解除される。
const hamburgerMenuButton = document.querySelector('.hamburgerMenuButton');
hamburgerMenuButton.addEventListener('click', () => {
    hamburgerMenu.style.left = "-100%";
    overlay.style.display = "none";
}, false);

// メニューバー以外をクリックしたら左にスライドし、マスクは解除される。
document.addEventListener('click', (event) => {
    if (!hamburgerMenu.contains(event.target) && event.target !== hamburgerButton) {
        hamburgerMenu.style.left = "-100%";
        overlay.style.display = "none";
    }
}, false);

// // リンクをクリックしたら左にスライドし、マスクは解除される。
const menuLinks = document.querySelector('.hamburgerMenu ul li a');
menuLinks.addEventListener('click', () => {
    hamburgerMenu.style.left = "-100%";
    overlay.style.display = "none";
});

//果物紹介表示切替ボタン
const orangeButton =document.querySelector('.orangeButton');
orangeButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "1";
    document.querySelector('.profileGrape').style.zIndex = "0";
    document.querySelector('.profileStrawberry').style.zIndex = "0";
}, false);
const grapeButton = document.querySelector('.grapeButton');
grapeButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "0";
    document.querySelector('.profileGrape').style.zIndex = "1";
    document.querySelector('.profileStrawberry').style.zIndex = "0";
}, false);
const strawberryButton = document.querySelector('.strawberryButton');
strawberryButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "0";
    document.querySelector('.profileGrape').style.zIndex = "0";
    document.querySelector('.profileStrawberry').style.zIndex = "1";
}, false);