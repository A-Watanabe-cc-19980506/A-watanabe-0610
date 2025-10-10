// トップ画像 テキストのフェードイン
window.addEventListener('load', () => {
    textAppear();
});

function textAppear() {
    const topText = document.querySelector('.main_headline_text');
    if (topText) {
        topText.classList.replace('main_headline_hidden', 'main_headline_hidden_visible');
    }
}

//円のアニメーション
document.querySelectorAll('.circle').forEach(circle => {
    circle.classList.add('circle_after');
});

document.querySelectorAll('.photo_in_name').forEach(photo => {
    photo.classList.add('photo_in_name_after');
});

//文字のアニメーション
window.addEventListener('scroll', () => {
    explainAppear();
});

function explainAppear() {
    const mainTop = document.getElementById('main').getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    const contentTexts = document.querySelectorAll('.contents');

    if (mainTop < windowHeight) {
        contentTexts.forEach(text => {
            text.classList.add('show');
        });
    }
}

//果物紹介ボタンクリック時の処理
const buttons = document.querySelectorAll('.slide_button');
const slides = document.querySelectorAll('.fruit_slide');

buttons.forEach((btn, index) => {
    btn.addEventListener('click', () => showSlide(index));
});

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('fruit_slide_hidden', i !== index);
    });
}

//ハンバーガーメニュー
document.addEventListener('DOMContentLoaded', () => {
    const drawerLinks = document.querySelectorAll('.nav_link');
    const hamInput = document.getElementById('nav-input');

    drawerLinks.forEach(link =>
        link.addEventListener('click', () => hamInput.checked = false)
    );
});
