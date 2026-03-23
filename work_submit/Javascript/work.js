const buttons = document.querySelectorAll('.select_button');
const sections = document.querySelectorAll('.orange2, .grape, .strawberry');

// 各ボタンにクリックイベントを設定
buttons.forEach(btn => {
  btn.addEventListener('click', function(event) {
    event.preventDefault();

    // 空白を削除
    sections.forEach(sec => sec.classList.remove('is-active'));

    // クリックされたボタンの属性を取得
    const targetId = this.getAttribute('href'); 
    
    // 要素にis-activeをつけて表示
    const targetSection = document.querySelector(targetId);
    if (targetSection) {
      targetSection.classList.add('is-active');
    }
  });
});

const hamburger = document.getElementById('js-hamburger');
const nav = document.getElementById('js-nav');
const mask = document.getElementById('js-mask');

// クリックでメニューを開閉
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('is-active');
  nav.classList.toggle('is-active');
  mask.classList.toggle('is-active');
});

// マスクをクリックで閉じる
mask.addEventListener('click', () => {
  hamburger.classList.remove('is-active');
  nav.classList.remove('is-active');
  mask.classList.remove('is-active');
});

// リンクをクリックで閉じる
nav.addEventListener('click', () => {
  hamburger.classList.remove('is-active');
  nav.classList.remove('is-active');
  mask.classList.remove('is-active');
});