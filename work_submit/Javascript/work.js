
// ◆スクロールイベント

const TriDescDtl = document.querySelectorAll('.tri_desc_details');

window.addEventListener('scroll', () => {
    if (window.scrollY >= 100) {
        TriDescDtl.forEach(element => {
            element.classList.add("visible");
        });
    }
});


// ◆バナーの切替

// 変数の定義

const buttonOrange = document.getElementById('button_orange');
const buttonGrape = document.getElementById('button_grape');
const buttonStrawberry = document.getElementById('button_strawberry');

const bannerOrange = document.getElementById('banner_orange');
const bannerGrape = document.getElementById('banner_grape');
const bannerStrawberry = document.getElementById('banner_strawberry');

// 関数の定義

buttonOrange.addEventListener('click', function () {
    bannerOrange.style.display = 'block';
    bannerGrape.style.display = 'none';
    bannerStrawberry.style.display = 'none';
});

buttonGrape.addEventListener('click', function () {
    bannerOrange.style.display = 'none';
    bannerGrape.style.display = 'block';
    bannerStrawberry.style.display = 'none';
});

buttonStrawberry.addEventListener('click', function () {
    bannerOrange.style.display = 'none';
    bannerGrape.style.display = 'none';
    bannerStrawberry.style.display = 'block';
});


// ◆ハンバーガー

// 変数を定義

const hbgBtn = document.getElementById('hamburger');
const hbgTarget = document.getElementById('hbg_menu');
const hbgCover = document.getElementById('hbg_cover');
const hbgLink = document.getElementsByClassName('hbg_menu_item')

// 関数を定義 メニューを出す、暗転

hbgBtn.addEventListener('click', () => {
    hbgTarget.classList.toggle("hbg_open");
    hbgCover.style.display = 'block';
})

// 関数を定義 暗転をクリックでメニュー非表示、暗転解除

hbgCover.addEventListener('click', () => {
    hbgTarget.classList.toggle("hbg_open");
    hbgCover.style.display = 'none';
})

// 関数を定義　リンクをクリックでメニュー非表示、暗転解除

for (const hbgLinkValue of hbgLink) {
    hbgLinkValue.addEventListener('click', () => {
        hbgTarget.classList.toggle("hbg_open");
        hbgCover.style.display = 'none';
        console.log('動いてる')
    })
}