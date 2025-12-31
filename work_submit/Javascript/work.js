// ロード時処理設定　//
window.addEventListener('load', () => {
    textAnime();
    circleAnime();
});

// 文字フェードイン
function textAnime() {
    const topText = document.getElementsByClassName('top_text')[0];
    topText.classList.remove('top_text_before');
    topText.classList.add('top_text_after');
}

// 円アニメーション
function circleAnime() {
    const circles = document.querySelectorAll('.title_bg');
    const titles = document.querySelectorAll('.circle_title');

    circles.forEach((circle, index) => {
        circle.classList.add('bg_color_' + (index + 1));
    });

    titles.forEach((title, index) => {
        title.classList.add('circle_title_after' + (index + 1));
    });
}

// スクロール時処理設定　//
window.addEventListener('scroll', () => {
    explainAnime();
});

// ギャラリー文　//
//　画面に映ったか判定
function explainAnime() {
    const elementTop = document
        .querySelector('.content_text')
        .getBoundingClientRect().top;

    const screenHeight = document.body.clientHeight;
    const contents = document.querySelectorAll('.content_text');

//画面に映ると表示
    if (elementTop > 0 && elementTop < screenHeight) {
        Array.from(contents).forEach(el => {
            el.classList.add('content_text_after');
        });
    }
}

// ハンバーガーメニュー
const navInput = document.getElementById('#nav-input');
const grovalLinks = document.querySelectorAll('#nav-content .grobal_link');

grovalLinks.forEach(link => {
    link.addEventListener('click', () => {
        navInput.checked = false;
    });
});

// ギャラリーボタン
window.addEventListener('DOMContentLoaded', () => {
    galleryButtons();
});

function galleryButtons() {
    const buttons = document.querySelectorAll('.select_button');
    const sliderDiv = document.querySelectorAll('.slider_div');

    buttons.forEach((button,index) => {
        button.addEventListener('click', () => {
            sliderDiv.forEach((slider, i) => {
                if (i === index) {
                    slider.classList.remove('slider_div_hide');
                } 
                else {
                    slider.classList.add('slider_div_hide');
                }
            });        
        });
    });
}