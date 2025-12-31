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
const circles = document.querySelectorAll('.title_bg');
const titles = document.querySelectorAll('.circle_title');
circles.forEach((circle, index) => {
    circle.classList.add('bg_color_' + (index + 1));
});
titles.forEach((title, index) => {
    title.classList.add('circle_title_after' + (index + 1));
});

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

// ギャラリーボタン
const buttons = document.getElementsByClassName('select_button');
const galleryList = document.getElementsByClassName('slider_div');

const button1 = buttons[0];
const button2 = buttons[1];
const button3 = buttons[2];

button1.addEventListener('click', () => {
    if (galleryList[0].classList.contains('slider_div_hide')) {
        galleryList[0].classList.toggle('slider_div_hide');
        galleryList[1].classList.add('slider_div_hide');
        galleryList[2].classList.add('slider_div_hide');
    }
});

button2.addEventListener('click', () => {
    if (galleryList[1].classList.contains('slider_div_hide')) {
        galleryList[1].classList.toggle('slider_div_hide');
        galleryList[0].classList.add('slider_div_hide');
        galleryList[2].classList.add('slider_div_hide');
    }
});

button3.addEventListener('click', () => {
    if (galleryList[2].classList.contains('slider_div_hide')) {
        galleryList[2].classList.toggle('slider_div_hide');
        galleryList[0].classList.add('slider_div_hide');
        galleryList[1].classList.add('slider_div_hide');
    }
});
