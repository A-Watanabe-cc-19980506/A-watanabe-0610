document.addEventListener('DOMContentLoaded', () => {
    showCircles();
    scrollRevealText();
});

// 健康・美容・贈品circleの時差
const showCircles = () => {
    const circles = document.querySelectorAll('.circle');
    circles.forEach((circle, index) => {
        setTimeout(() => {
            circle.classList.add('show');
        }, index * 200);
    });
};

// 健康・美容・贈品テキストのスクロール表示
const scrollRevealText = () => {
    const contentTexts = document.querySelectorAll('.content_text');

    const onScroll = () => {
        contentTexts.forEach(text => {
            const { top } = text.getBoundingClientRect();
            if (top < window.innerHeight) {
                text.classList.add('show');
            }
        });
    };

    window.addEventListener('scroll', onScroll);
};


// 果物紹介ギャラリーのセクション
const buttons = document.querySelectorAll('.button');
const slides = document.querySelectorAll('.slide');

buttons.forEach((button, buttonIndex) => {
    button.addEventListener('click', () => {
        slides.forEach((slide, slideIndex) => {
            if (buttonIndex === slideIndex) {
                slide.classList.remove('slide_hide');
            } else {
                slide.classList.add('slide_hide');
            }
        });
    });
});


// ハンバーガメニューの動作
const nav = document.getElementById('nav_content');
const hamburger = document.getElementById('hamburger');
const blackBackGround = document.getElementById('black_bg');
const navLinks = document.querySelectorAll('.nav_link');

hamburger.addEventListener('click', function () {
    nav.classList.add('active');
    blackBackGround.classList.add('active');
});

blackBackGround.addEventListener('click', function () {
    nav.classList.remove('active');
    blackBackGround.classList.remove('active');
});

navLinks.forEach(navLink => {
    navLink.addEventListener('click', () => {
        nav.classList.remove('active');
        blackBackGround.classList.remove('active');
    });
});

