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

// フェードイン(スクロール時)
document.addEventListener("DOMContentLoaded", () => {
  const fadeTargets = document.querySelectorAll(
    ".top_text_after, .content_text_after, .circle_title_after1, .circle_title_after2, .circle_title_after"
  );

  // クラス追加
  fadeTargets.forEach(el => el.classList.add("fade-target"));

  // IntersectionObserverで監視
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // 表示されたらフェードイン
        entry.target.classList.add("fade-in");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  fadeTargets.forEach(target => observer.observe(target));
});

//フェードイン(画面読み込み時)
document.addEventListener("DOMContentLoaded", () => {
  const bgColors = [
    document.querySelector(".bg_color_1"),
    document.querySelector(".bg_color_2"),
    document.querySelector(".bg_color_3")
  ];

  bgColors.forEach((el, i) => {
    el.style.opacity = "0";
    el.style.transition = "opacity 2s ease";
    setTimeout(() => {
      el.style.opacity = "1";
    }, i * 200); // 0.2秒ずつ遅らせる
  });
});


// ハンバーガーメニュー
document.addEventListener("DOMContentLoaded", () => {
  const navInput = document.getElementById("nav-input");
  const navLinks = document.querySelectorAll("#nav-content a");

  // クラス追加
  navLinks.forEach(el => el.classList.add("nav-link"));

  // 切り替え
  navInput.addEventListener("change", () => {
    if (navInput.checked) {
      navLinks.forEach(el => el.classList.add("opened"));
    } else {
      navLinks.forEach(el => el.classList.remove("opened"));
    }
  });

  // 自動で閉じる   
  navLinks.forEach(link => {
    link.addEventListener("click", () => {
      navInput.checked = false;
    });
  });
});

//ヘッダー表示or非表示
document.addEventListener("DOMContentLoaded", () => {
  const header = document.getElementById("nav_nav");

  // 状態を切り替える関数
  const updateHeaderDisplay = () => {
    if (window.innerWidth <= 400) {
      header.style.display = "none";   // スマホ → 非表示
    } else {
      header.style.display = "flex";   // PC・タブレット → 表示
    }
  };

  // ページ読み込み時に対応
  updateHeaderDisplay();

  // 画面幅変化時にも対応
  window.addEventListener("resize", updateHeaderDisplay);
});

