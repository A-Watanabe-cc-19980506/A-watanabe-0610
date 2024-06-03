// ページスクロール時の表示
document.addEventListener('DOMContentLoaded', () => {
    const targets = document.querySelectorAll('.scrollIn');
    const pageScroll = (target) => {
        target.style.transition = "opacity 3s ease"; 
        target.style.opacity = 1;
    };
    window.addEventListener('scroll', () => {
        const windowHeight = window.innerHeight;
        const offset = windowHeight * 0.9;
        targets.forEach(target => {
            const rect = target.getBoundingClientRect();
            if (rect.top <= offset) {
                pageScroll(target);
            }
        });
    });
});

const hamburgerButton = document.querySelector('.hamburgerButton');
const hamburgerMenu = document.querySelector('.hamburgerMenu');
const overlay = document.querySelector('.overlay');
const hamburgerMenuButton = document.querySelector('.hamburgerMenuButton');
const menuLinks = document.querySelectorAll('.hamburgerMenu a');

// メニューを開く処理
const openMenu = () => {
    hamburgerMenu.style.left = "0%";
    overlay.style.display = "block";
};

// メニューを閉じる処理
const closeMenu = () => {
    hamburgerMenu.style.left = "-100%";
    overlay.style.display = "none";
};

// ハンバーガーボタンをクリックした時メニューを開く
hamburgerButton.addEventListener('click', (event) => {
    event.stopPropagation();
    openMenu();
});

// メニューバーのリンク以外をクリックした時メニューを閉じる
hamburgerMenuButton.addEventListener('click', closeMenu, false);

// ドキュメント全体をクリックした時メニューを閉じる
document.addEventListener('click', (event) => {
    if (!hamburgerMenu.contains(event.target) && event.target !== hamburgerButton) {
        closeMenu();
    }
});

// メニューのリンクをクリックした時メニューを閉じる
menuLinks.forEach(link => {
    link.addEventListener('click', closeMenu, false);
});

// 果物紹介表示切替ボタン
const orangeButton =document.querySelector('.orangeButton');
orangeButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "1";
    document.querySelector('.profileGrape').style.zIndex = "0";
    document.querySelector('.profileStrawberry').style.zIndex = "0";
});
const grapeButton = document.querySelector('.grapeButton');
grapeButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "0";
    document.querySelector('.profileGrape').style.zIndex = "1";
    document.querySelector('.profileStrawberry').style.zIndex = "0";
});
const strawberryButton = document.querySelector('.strawberryButton');
strawberryButton.addEventListener('click', () => {
    document.querySelector('.profileOrange').style.zIndex = "0";
    document.querySelector('.profileGrape').style.zIndex = "0";
    document.querySelector('.profileStrawberry').style.zIndex = "1";
});