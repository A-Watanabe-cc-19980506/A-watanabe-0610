/*----------
実装③
------------*/

// 健康
const container = document.querySelector('.content_text_health');

window.addEventListener('scroll', () => {
    // 現在のスクロール量
    const scrollY = window.scrollY;
    // 1回のスクロールで表示できる画面の高さ
    const windowH = window.innerHeight;
    // 指定したHTML要素(健康のテキスト）の高さ
    const containerH = container.scrollHeight;
    // スクロールしきれていない残りの量
    const scrollable = containerH - windowH;
    // スクロールの残量に現在のスクロール量が達した時
    if (Math.ceil(scrollY) >= Math.ceil(scrollable)) {
        container.classList.add('content_text_health_after');
    }
});

// 美容
const secondContainer = document.querySelector('.content_text_beauty');

window.addEventListener('scroll', () => {
    // 現在のスクロール量
    const scrollY = window.scrollY;
    // 1回のスクロールで表示できる画面の高さ
    const windowH = window.innerHeight;
    // 指定したHTML要素（美容のテキスト）の高さ
    const containerH = secondContainer.scrollHeight;
    // スクロールしきれていない残りの量
    const scrollable = containerH - windowH;
    // スクロールの残量に現在のスクロール量が達した時
    if (Math.ceil(scrollY) >= Math.ceil(scrollable)) {
        secondContainer.classList.add('content_text_beauty_after');
    }
});

// 贈品
const thirdContainer = document.querySelector('.content_text_gift');

window.addEventListener('scroll', () => {
    // 現在のスクロール量
    const scrollY = window.scrollY;
    // 1回のスクロールで表示できる画面の高さ
    const windowH = window.innerHeight;
    // 指定したHTML要素（美容のテキスト）の高さ
    const containerH = thirdContainer.scrollHeight;
    // スクロールしきれていない残りの量
    const scrollable = containerH - windowH;
    // スクロールの残量に現在のスクロール量が達した時
    if (Math.ceil(scrollY) >= Math.ceil(scrollable)) {
        thirdContainer.classList.add('content_text_gift_after');
    }
});

/*----------
実装⑤
------------*/

const allBtn = document.getElementsByClassName('select_button')
const btn1 = allBtn[0];
const btn2 = allBtn[1];
const btn3 = allBtn[2];
const galleryList = document.querySelectorAll('.slider_div');

btn1.addEventListener('click', () => {
    galleryList[0].classList.add('slider_div_hide');
    galleryList[0].classList.toggle('slider_div_hide');
    galleryList[1].classList.add('slider_div_hide');
    galleryList[2].classList.add('slider_div_hide');
});

btn2.addEventListener('click', () => {
    galleryList[1].classList.add('slider_div_hide');
    galleryList[1].classList.toggle('slider_div_hide');
    galleryList[0].classList.add('slider_div_hide');
    galleryList[2].classList.add('slider_div_hide');
});

btn3.addEventListener('click', () => {
    galleryList[2].classList.add('slider_div_hide');
    galleryList[2].classList.toggle('slider_div_hide');
    galleryList[0].classList.add('slider_div_hide');
    galleryList[1].classList.add('slider_div_hide');
});

/*----------
実装⑧
------------*/

const humBtn = document.getElementById('hum');
const menu = document.getElementById('menu')
const msk = document.getElementById('mask');
const collection = document.getElementsByClassName('global_anchor');

humBtn.addEventListener('click', () => {
    menu.classList.toggle('active');
});
msk.addEventListener('click', () => {
    menu.classList.toggle('active');
})

collection[3].addEventListener('click', () => {
    menu.classList.toggle('active');
})

collection[4].addEventListener('click', () => {
    menu.classList.toggle('active');
})

collection[5].addEventListener('click', () => {
    menu.classList.toggle('active');
})








