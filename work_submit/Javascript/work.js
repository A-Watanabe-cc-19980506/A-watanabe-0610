window.addEventListener('load', function () {

    // 健康・美容・贈品circleの時差表示
    const circle = document.querySelectorAll('.circle');

    circle.forEach((item, i) => {
        setTimeout(() => {
            item.classList.add('show');
        }, i * 200);
    });


    // 健康・美容・贈品テキストのスクロール表示
    const text = document.querySelectorAll('.content_text');

    const onScroll = () => {
        text.forEach(item => {
            const rect = item.getBoundingClientRect();
            if (rect.top < window.innerHeight) {
                item.classList.add('show');
            }
        });
    };

    window.addEventListener('scroll', onScroll);
    onScroll();
});

// 果物紹介ギャラリーのセクション
const button = document.querySelectorAll('.button');
const slide = document.querySelectorAll('.slide');

button.forEach((button, buttonIndex) => {
    button.addEventListener('click', () => {
        slide.forEach((slide, slideIndex) => {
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
const blackBg = document.getElementById('black_bg');
const links = document.querySelectorAll('.nav_link');

hamburger.addEventListener('click', function () {
    nav.classList.add('active');
    blackBg.classList.add('active');
});

blackBg.addEventListener('click', function () {
    nav.classList.remove('active');
    blackBg.classList.remove('active');
});

links.forEach(link => {
    link.addEventListener('click', () => {
        nav.classList.remove('active');
        blackBg.classList.remove('active');
    });
});
