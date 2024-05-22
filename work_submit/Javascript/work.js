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
const menuLinks = document.querySelectorAll('.hamburgerMenu ul li a');
menuLinks.forEach(link => {
    link.addEventListener('click', () => {
        hamburgerMenu.style.left = "-100%";
        overlay.style.display = "none";
    });
});
//果物紹介の表示切替ボタン
document.querySelectorAll('.orangeButton').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.profileOrange').forEach(el => el.style.zIndex = "1");
        document.querySelectorAll('.profileGrape').forEach(el => el.style.zIndex = "0");
        document.querySelectorAll('.profileStrawberry').forEach(el => el.style.zIndex = "0");
    }, false);
});
document.querySelectorAll('.grapeButton').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.profileOrange').forEach(el => el.style.zIndex = "0");
        document.querySelectorAll('.profileGrape').forEach(el => el.style.zIndex = "1");
        document.querySelectorAll('.profileStrawberry').forEach(el => el.style.zIndex = "0");
    }, false);
});
document.querySelectorAll('.strawberryButton').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.profileOrange').forEach(el => el.style.zIndex = "0");
        document.querySelectorAll('.profileGrape').forEach(el => el.style.zIndex = "0");
        document.querySelectorAll('.profileStrawberry').forEach(el => el.style.zIndex = "1");
    }, false);
});