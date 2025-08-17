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
const articleParagraphs = document.querySelectorAll('.contents');
const options = {
    root: null,
    rootMargin: '0px 0px -100px 0px',
    threshold: 0
};

const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            articleParagraphs.forEach(p => p.classList.add('show'));
            obs.disconnect();
        }
    });
}, options);
observer.observe(articleParagraphs[0]);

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