const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        }
    });
}, { threshold: 0.1 }); // 10%見えたら実行

document.querySelectorAll('.fruits_life, [class*="circle_title_"], [class*="content_text_"]').forEach(el => {
    observer.observe(el);
});

const buttons = document.querySelectorAll('.select_button');
const slides = document.querySelectorAll('.slider_div');

buttons.forEach((btn, index) => {
    btn.addEventListener('click', () => {
        // 1. 全てのカードから「is-active」クラスを削除
        slides.forEach(slide => slide.classList.remove('is-active'));
        
        // 2. クリックされたボタンのインデックスと同じカードに付与
        slides[index].classList.add('is-active');

        // (オプション) ボタン自体の見た目も変えたい場合はここに追加
        buttons.forEach(b => b.classList.remove('is-selected'));
        btn.classList.add('is-selected');
    });
});

// 初期状態として1枚目のスライドと1枚目のボタンをアクティブにする
slides[0].classList.add('is-active');
buttons[0].classList.add('is-selected');

//レスポンシブ対応
const hamburger = document.getElementById('hamburger');
const hamburgerNav = document.getElementById('hamburger_nav');
const mask = document.getElementById('mask');

function openMenu() {
    hamburgerNav.classList.add('is-open');
    mask.classList.add('is-open');
    hamburger.style.display = 'none';
}

function closeMenu() {
    hamburgerNav.classList.remove('is-open');
    mask.classList.remove('is-open');
    hamburger.style.display = 'flex';
}

hamburger.addEventListener('click', openMenu);
mask.addEventListener('click', closeMenu);
hamburgerNav.addEventListener('click', closeMenu);