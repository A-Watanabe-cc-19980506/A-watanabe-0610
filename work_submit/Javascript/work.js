//ページスクロール時表示
const pageScroll = (target, opacity) => {
    target.style.transition = "opacity 3s ease"; 
    target.style.opacity = opacity;
};
const targetElement1 = document.getElementById('scrollIn1');
const targetElement2 = document.getElementById('scrollIn2');
const targetElement3 = document.getElementById('scrollIn3');
window.addEventListener('scroll', () => {
    const scrollPosition = window.scrollY || window.pageYOffset;
    const showOffsetPercentage1 = 90;
    const showOffsetPercentage2 = 90;
    const showOffsetPercentage3 = 90; 
    const windowHeight = window.innerHeight;
    const elementOffset1 = targetElement1.getBoundingClientRect().top + scrollPosition;
    const elementOffset2 = targetElement2.getBoundingClientRect().top + scrollPosition;
    const elementOffset3 = targetElement3.getBoundingClientRect().top + scrollPosition;
    if (scrollPosition >= elementOffset1 - (windowHeight * showOffsetPercentage1 / 100)) {
        pageScroll(targetElement1, 1);
    }

    if (scrollPosition >= elementOffset2 - (windowHeight * showOffsetPercentage2 / 100)) {
        pageScroll(targetElement2, 1);
    }
    if (scrollPosition >= elementOffset3 - (windowHeight * showOffsetPercentage3 / 100)) {
        pageScroll(targetElement3, 1);
    }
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