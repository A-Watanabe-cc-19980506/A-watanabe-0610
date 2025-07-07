window.addEventListener('load', () => {
    textAppear();
    circleAppear();
});

window.addEventListener('scroll', () => {
    explainAppear();
});

// トップ画像内のテキストを表示
function textAppear() {
    const topText = document.querySelector('.main_headline_text');
    if (topText) {
        topText.classList.replace('main_headline_hidden', 'main_headline_hidden_visible');
    }
}

// 円の背景色とテキストのフェードイン
function circleAppear() {
    const bgCircles = document.querySelectorAll('.feature_title_bg');
    const titles = document.querySelectorAll('.feature_title');
    if (bgCircles.length >= 3 && titles.length >= 3) {
        ['bg_color_1', 'bg_color_2', 'bg_color_3'].forEach((cls, i) => {
            bgCircles[i].classList.add(cls);
        });

        ['feature_title_health', 'feature_title_beauty', 'feature_title_gift'].forEach((cls, i) => {
            titles[i].classList.add(cls);
        });
    }
}

// 説明文をスクロールに応じてフェードイン
function explainAppear() {
    const mainTop = document.getElementById('main').getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    const contentTexts = document.querySelectorAll('.feature_text');

    if (mainTop < windowHeight) {
        contentTexts.forEach(text => {
            text.classList.add('feature_text_visible');
        });
    }
}

//果物紹介　ボタンクリック時の処理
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

// ハンバーガーメニュー　リンクをクリックしたらハンバーガーメニューを閉じる
document.addEventListener('DOMContentLoaded', function () {
    const drawerLinks = document.querySelectorAll('.nav_link');
    const hamInput = document.getElementById('nav-input');

    drawerLinks.forEach(link => {
        link.addEventListener('click', function () {
            hamInput.checked = false;
        });
    });
});
