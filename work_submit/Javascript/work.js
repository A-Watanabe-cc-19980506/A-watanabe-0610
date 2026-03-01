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

// Javaの buttons.forEach((btn, index) -> { ... }) と同じ感覚です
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
buttons[0].classList.add('is-active');