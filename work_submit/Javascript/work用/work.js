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

const All_btn = document.getElementsByClassName('select_button')
const btn_1 = All_btn[0];
const btn_2 = All_btn[1];
const btn_3 = All_btn[2];
const gallery_list = document.querySelectorAll('.slider_div');

btn_1.addEventListener('click', () => {
    gallery_list[0].classList.add('slider_div_hide');
    gallery_list[0].classList.toggle('slider_div_hide');
    gallery_list[1].classList.add('slider_div_hide');
    gallery_list[2].classList.add('slider_div_hide');
});

btn_2.addEventListener('click', () => {
    gallery_list[1].classList.add('slider_div_hide');
    gallery_list[1].classList.toggle('slider_div_hide');
    gallery_list[0].classList.add('slider_div_hide');
    gallery_list[2].classList.add('slider_div_hide');
});

btn_3.addEventListener('click', () => {
    gallery_list[2].classList.add('slider_div_hide');
    gallery_list[2].classList.toggle('slider_div_hide');
    gallery_list[0].classList.add('slider_div_hide');
    gallery_list[1].classList.add('slider_div_hide');
});

/*----------
実装⑧
------------*/

const humBtn = document.getElementById('hum');
const Menu = document.getElementById('menu')
const Msk = document.getElementById('mask');
const Collection = document.getElementsByClassName('global_anchor');
console.log(Collection);

humBtn.addEventListener('click', () => {
    Menu.classList.toggle('active');
});

Msk.addEventListener('click', () => {
    Menu.classList.toggle('active');
})

Collection[3].addEventListener('click', () => {
    Menu.classList.toggle('active');
})

Collection[4].addEventListener('click', () => {
    Menu.classList.toggle('active');
})

Collection[5].addEventListener('click', () => {
    Menu.classList.toggle('active');
})







