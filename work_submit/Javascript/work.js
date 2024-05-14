//ページスクロール時表示
document.addEventListener('DOMContentLoaded', () => {
    const targets = document.querySelectorAll('.scrollIn1, .scrollIn2, .scrollIn3');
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
const hamburgerButton = document.getElementById('hamburgerButton');
const hamburgerMenu = document.getElementById('hamburgerMenu');
hamburgerButton.addEventListener('click', (event) => {
    event.stopPropagation();
    hamburgerMenu.style.left = "0%";
    overlay.style.display = "block"; 
}, false);
const hamburgerMenuButton = document.getElementById('hamburgerMenuButton');
hamburgerMenuButton.addEventListener('click', () => {
    hamburgerMenu.style.left = "-100%";
    overlay.style.display = "none";
},false);
document.addEventListener('click', (event) => {
    if (!hamburgerMenu.contains(event.target) && event.target !== hamburgerButton) {
        hamburgerMenu.style.left = "-100%";
        overlay.style.display = "none";
    }
},false);
// リンクをクリックしたら左にスライド
const menuLink = document.querySelectorAll('#hamburgerMenu ul li a');
menuLink.forEach(link => {
    link.addEventListener('click', () => {
        hamburgerMenu.style.left = "-100%";
        overlay.style.display = "none";
    });
});
//表示切替ボタン
const orangeButton = document.getElementById('orangeButton');
orangeButton.addEventListener('click',() => {
    const orangeImg = document.getElementById('orangeImg').style.zIndex="1";
    const orangeText = document.getElementById('orangeText').style.zIndex="1";
    const grapeImg = document.getElementById('grapeImg').style.zIndex="0";
    const grapeText = document.getElementById('grapeText').style.zIndex="0";
    const strawberryImg =document.getElementById('strawberrImg').style.zIndex="0";
    const strawberryText =document.getElementById('strawberryText').style.zIndex="0";
},false);
const grapeButton = document.getElementById('grapeButton');
grapeButton.addEventListener('click',() => {
    const orangeImg = document.getElementById('orangeImg').style.zIndex="0";
    const orangeText = document.getElementById('orangeText').style.zIndex="0";
    const rapeImg = document.getElementById('grapeImg').style.zIndex="1";
    const grapeText = document.getElementById('grapeText').style.zIndex="1";
    const strawberryImg =document.getElementById('strawberrImg').style.zIndex="0";
    const strawberryText =document.getElementById('strawberryText').style.zIndex="0";
},false);
const strawberryButton = document.getElementById('strawberryButton');
strawberryButton.addEventListener('click',() => {  
    const orangeImg = document.getElementById('orangeImg').style.zIndex="0";
    const orangeText = document.getElementById('orangeText').style.zIndex="0";
    const grapeImg = document.getElementById('grapeImg').style.zIndex="0";
    const grapeText = document.getElementById('grapeText').style.zIndex="0";
    const strawberryImg =document.getElementById('strawberrImg').style.zIndex="1";
    const strawberryText =document.getElementById('strawberryText').style.zIndex="1";
},false);