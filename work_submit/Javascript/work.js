document.addEventListener('DOMContentLoaded', () => {
  const hamburger = document.querySelector('#nav-open');
  const drawer = document.querySelector('.nav-drawer');
  const links = document.querySelectorAll('.global_link');
  
  // 開閉切り替え
  hamburger.addEventListener("click", () => {
    hamburger.classList.toggle("active");
    drawer.classList.toggle("active");
  });
  
  // リンククリックで閉じる
  links.forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('active');
      drawer.classList.remove('active');
    });
  });
});

// フェード
const fade = document.querySelector('.text_box');

const fadeKeyframes = {
  opacity: [0, 1],
}

const fadeOptions = {
  duration: 3000,
  easing: 'ease',
  fill: 'forwards',
}

fade.animate(fadeKeyframes, fadeOptions);

// 文字のみフェード
const fadeTexts = document.querySelectorAll('.explain_area');

window.addEventListener('scroll', () => {
  fadeTexts.forEach(text => {
    const rect = text.getBoundingClientRect();
    if (rect.top < window.innerHeight - 100) {
      text.classList.add('show');
    }
  });
});

// 橙ボタン
const buttonA = document.getElementsByClassName('select_1')[0];

// 紫ボタン
const buttonB = document.getElementsByClassName('select_2')[0];

// 赤ボタン
const buttonC = document.getElementsByClassName('select_3')[0];

const items = document.getElementsByClassName('slider_div');

buttonA.addEventListener('click',function(){   // Aボタンをクリックした時
    items[0].classList.add('active');        // 'buttonA' から 'active' が追加される
    items[1].classList.remove('active');        // 'buttonB' から 'active' が外される
    items[2].classList.remove('active');        // 'buttonC' から 'active' が外される
});

buttonB.addEventListener('click',function(){   // Bボタンをクリックした時
    items[0].classList.remove('active');        // 'buttonA' から 'active' が外される
    items[1].classList.add('active');        // 'buttonB' から 'active' が追加される
    items[2].classList.remove('active');        // 'buttonC' から 'active' が外される
});

buttonC.addEventListener('click',function(){   // Cボタンをクリックした時
    items[0].classList.remove('active');        // 'buttonA' から 'active' が外される
    items[1].classList.remove('active');        // 'buttonB' から 'active' が外される
    items[2].classList.add('active');        // 'buttonC' から 'active' が追加される
});




