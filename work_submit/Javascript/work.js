//Work_02
//idを取得
const tgt_text = document.getElementById('img_text');
//イベントを定義
window.addEventListener('load',()=>{
    tgt_text.classList.add('show_text')
})

//Work_03
//円のアニメーション
const tgt_circle = document.getElementById('health_color');
window.addEventListener('load',()=>{
    tgt_circle.classList.add('show_health_circle')
})
const tgt_circle2 = document.getElementById('beauty_color');
window.addEventListener('load',()=>{
    tgt_circle2.classList.add('show_beauty_circle')
})
const tgt_circle3 = document.getElementById('gift_color');
window.addEventListener('load',()=>{
    tgt_circle3.classList.add('show_gift_circle')
})

//スクロールテキストのアニメーション
const scroll_texts = document.querySelectorAll('.scroll_text');
const scrollTexts = document.querySelectorAll('.scroll_text');

window.addEventListener('scroll', () => {
const triggerLine = window.scrollY + window.innerHeight - 100; // 画面下端より100px上のライン

    scrollTexts.forEach(el => {
        const elementTop = el.getBoundingClientRect().top + window.scrollY;
        if (triggerLine > elementTop) {
            el.classList.add('show_scroll_text');
        }
    });
});
//Work_05
// ====== 3つのスライドと、3つのボタンを紐づけて切り替える ======
const slides = document.querySelectorAll('.gallery_fruit');
const buttons = [
    { btnId: 'orange', slideId: 'gallery_orange' },
    { btnId: 'grape', slideId: 'gallery_grape' },
    { btnId: 'strawberry', slideId: 'gallery_strawberry' },
];
showSlide('gallery_orange');
setActiveButton('orange');

buttons.forEach(({ btnId, slideId }) => {
    const btn = document.getElementById(btnId);
    btn.addEventListener('click', () => {
        showSlide(slideId);
        setActiveButton(btnId);
    });
});

function showSlide(targetSlideId){
    slides.forEach(slide => {
        slide.classList.toggle('is-active', slide.id === targetSlideId);
    });
}

function setActiveButton(activeBtnId){
    buttons.forEach(({ btnId }) => {
        const btn = document.getElementById(btnId);
        btn.classList.toggle('is-active', btnId === activeBtnId);
    });
}
//Work_08(ハンバーガーメニュー)
const drawer = document.getElementById('nav_drawer');
const openBtn = document.getElementById('nav_open');
const closeArea = document.getElementById('nav_close');
const content = document.getElementById('nav_content');

//ハンバーガーメニューの開閉
const openMenu = () => drawer.classList.add('is-open');
const closeMenu = () => drawer.classList.remove('is-open');

openBtn.addEventListener('click', openMenu);
closeArea.addEventListener('click', closeMenu);
content.addEventListener('click', closeMenu);