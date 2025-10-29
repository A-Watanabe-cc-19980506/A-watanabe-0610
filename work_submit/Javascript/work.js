//ボタン
(() => {
const slides = Array.from(document.querySelectorAll('.gallery .slider_div'))
const buttons = Array.from(document.querySelectorAll('.select_area .select_button'))

// 名前の設定
const labels =['オレンジ', 'ブドウ', 'イチゴ'];
buttons.forEach((btn, i) => {
   btn.setAttribute('role', 'button');
   btn.dataset.index = i;
});
let current = 0;
slides.forEach((slide, i) => {
    slide.classList.toggle('slider_div_hide', i !== 0);
});
const showSlide = (index) => {
    index = Number(index);
    if (index === current) return;
    slides[current].classList.add('slider_div_hide');
    slides[index].classList.remove('slider_div_hide');
    current = index;
}
buttons.forEach((btn) => {
    btn.addEventListener('click', (e) => {
       showSlide(e.currentTarget.dataset.index); 
    });
});
})();

// フェードイン
document.addEventListener("DOMContentLoaded", () => {
  // フェードインさせたい要素を選択
  const fadeTargets = document.querySelectorAll(
    ".top_text_after, .content_text_after, .circle_title_after1, .circle_title_after2, .circle_title_after3, .bg_color_1, .bg_color_2, .bg_color_3"
  );

  // 初期状態：透明に設定
  fadeTargets.forEach(el => {
    el.style.opacity = "0";
    el.style.transition = "opacity 2.5s ease"; // フェードイン時間を設定
  });

  // IntersectionObserverで監視
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // 表示されたらフェードイン
        requestAnimationFrame(() => {
          entry.target.style.opacity = "1";
        });
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  fadeTargets.forEach(target => observer.observe(target));
});

// ハンバーガーメニュー
document.addEventListener("DOMContentLoaded", () => {
  const navInput = document.getElementById("nav-input");
  const navLinks = document.querySelectorAll("#nav-content a");

  // チェック状態が変わったときに反応
  navInput.addEventListener("change", () => {
    if (navInput.checked) {
      // 開いたとき：文字を大きく
      navLinks.forEach(link => {
        link.style.transition = "font-size 0.3s ease";
        link.style.fontSize = "11.5px";
      });
    }
  });
});

// 拡大時項目非表示
window.addEventListener("resize", () => {
  const innerNav = document.querySelector(".inner_nav");
  if (window.innerWidth <= 400) {
    innerNav.style.display = "none";
  } else {
    innerNav.style.display = "block";
  }
});