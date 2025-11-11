window.addEventListener('load', () => {
    textAppear();
    circleAppear();
});

window.addEventListener('scroll', () => {
    explainAppear();
});

// 画像内にテキストを表示
function textAppear() {
    const topText = document.querySelector('.title_text');
    if (topText) {
        topText.classList.replace('text_gradation_first', 'text_gradation_last');
    }
}

// 円の背景色とテキストの動作
function circleAppear() {
    const bgCircles = document.querySelectorAll('.subheading');
    const titles = document.querySelectorAll('.animation');
    if (bgCircles.length >= 3 && titles.length >= 3) {
        ['bg_color_1', 'bg_color_2', 'bg_color_3'].forEach((cls, i) => {
            bgCircles[i].classList.add(cls);
        });
        ['animation_health', 'animation_beauty', 'animation_gift'].forEach((cls, i) => {
            titles[i].classList.add(cls);
        });
    }
}

// スクロールイベントでテキストを表示
function explainAppear() {
    const mainTop = document.getElementById('main').getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    const contentTexts = document.querySelectorAll('.main_text');

    if (mainTop < windowHeight) {
        contentTexts.forEach(text => {
            text.classList.add('main_text_visible');
        });
    }
}

// クリックで果物紹介の切り替え
const [btn1, btn2, btn3] = document.getElementsByClassName('slide_button');
const slides = document.getElementsByClassName('fruit_slide');

btn1.addEventListener('click', () => showSlide(0));
btn2.addEventListener('click', () => showSlide(1));
btn3.addEventListener('click', () => showSlide(2));

function showSlide(index) {
    Array.from(slides).forEach((slide, i) => {
        slide.classList.toggle('fruit_slide_hidden', i !== index);
    });
}

// リンクをクリックしたらハンバーガーメニューを閉じる
document.addEventListener('DOMContentLoaded', function () {
    const drawerLinks = document.querySelectorAll('.select');
    const hamInput = document.getElementById('nav-input');

    drawerLinks.forEach(link => {
        link.addEventListener('click', function () {
            hamInput.checked = false;
        });
    });
});
