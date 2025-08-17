/*スクロールで文字のフェイドイン表示*/
const fadeInElements = document.querySelectorAll('.content_text');

const observer = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
      observer.unobserve(entry.target); // 一度表示されたら監視を解除
    }
  });
}, {
  threshold: 0.1 // 10%表示されたら反応
});

fadeInElements.forEach(element => {
  observer.observe(element);
});

/*ボタンで画像が切り替わる*/
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.slide-button');
  const slides = document.querySelectorAll('.slide');

  buttons.forEach(button => {
    button.addEventListener('click', () => {
      const slideNumber = button.dataset.slide;

      slides.forEach(slide => {
        slide.style.display = 'none';
      });

      document.getElementById(`slide${slideNumber}`).style.display = 'flex';
    });
  });
});

/*ハンバーガー内項目を押した後動作*/
const menuBtn = document.getElementById('nav-input');

// メニュー内リンクをクリックしたらチェックを外す
document.querySelectorAll('.grobal_link a').forEach(link => {
  link.addEventListener('click', () => {
    menuBtn.checked = false;
  });
});