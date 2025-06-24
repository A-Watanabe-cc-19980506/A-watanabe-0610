window.addEventListener('DOMContentLoaded', () => {
  fadeInText();
  fadeInCircleTitle();
  fadeInCircle();
  fadeInCardText();
  fruitImageSwitcher();
  closeHamburgerMenu();
}, false);

// トップ画像 テキストのフェードイン
function fadeInText() {
  const text = document.querySelector('.fadein_text_before');
  if (text) {
    text.classList.replace('fadein_text_before', 'fadein_text_after');
  }
}

// 健康・美容・贈品セクション 円のテキストのフェードイン
function fadeInCircleTitle() {
  const titles = document.querySelectorAll('.benefit_card_circle_title');
  titles.forEach((element, index) => {
    element.classList.add(`benefit_card_circle_title_after${index + 1}`);
  });
}

// 健康・美容・贈品セクション 円の背景色設定
function fadeInCircle() {
  const items = [
    { selector: '.category_health', color: '#ff7f50' },
    { selector: '.category_beauty', color: '#e0c0c0' },
    { selector: '.category_gift', color: '#D5EAD8' }
  ];

  items.forEach(({ selector, color }) => {
    const element = document.querySelector(selector);
    element.style.backgroundColor = color;
  });
}

// 健康・美容・贈品セクション 紹介テキストのフェードイン
function fadeInCardText() {
  const cardtext = document.querySelectorAll('.benefit_card_text');
  cardtext.forEach((benefit_card_text) => {
    benefit_card_text.classList.add('benefit_card_text_after');
  });
}

// 果物紹介セクション 表示処理と切り替えボタンのイベント設定
function fruitImageSwitcher() {
  const buttons = document.querySelectorAll('.fruit_intro_select_button');
  const contents = document.querySelectorAll('.fruit_intro_content');
  function showFruit(index) {
    contents.forEach((content, i) => {
      if (i === index) {
        content.classList.remove('fruit_intro_content_hide');
      } else {
        content.classList.add('fruit_intro_content_hide');
      }
    });
  }

  // オレンジを初期表示
  showFruit(0);

  // イベントリスナーの設定
  buttons.forEach((button, index) => {
    button.addEventListener('click', () => { showFruit(index); });
  });
}

//ページ内リンクをクリックした際にハンバーガーメニューを閉じる
function closeHamburgerMenu() {
  const menuLinks = document.querySelectorAll('#nav_hamburger_contents a[href^="#"]');
  const menuToggle = document.getElementById('nav_hamburger_input');
  menuLinks.forEach((link) => {
    link.addEventListener('click', () => {
      menuToggle.checked = false;
    });
  });
}