window.addEventListener('load', () => {
  textAnim();
  circleAnim();
}
);

window.addEventListener('scroll', () => {
  explainAnim();
}
);

const button_1 = document.getElementsByClassName('select_button')[0];
const button_2 = document.getElementsByClassName('select_button')[1];
const button_3 = document.getElementsByClassName('select_button')[2];
const gallery_list = document.getElementsByClassName('slider_div');

// --- ギャラリー切り替えボタンの動作 ---
button_1.addEventListener('click', () => {
  if (gallery_list[0].classList.contains('slider_div_hide')) {
    gallery_list[0].classList.toggle('slider_div_hide');
    gallery_list[1].classList.add('slider_div_hide');
    gallery_list[2].classList.add('slider_div_hide');
  }
}
);

button_2.addEventListener('click', () => {
  if (gallery_list[1].classList.contains('slider_div_hide')) {
    gallery_list[1].classList.toggle('slider_div_hide');
    gallery_list[0].classList.add('slider_div_hide');
    gallery_list[2].classList.add('slider_div_hide');
  }
}
);

button_3.addEventListener('click', () => {
  if (gallery_list[2].classList.contains('slider_div_hide')) {
    gallery_list[2].classList.toggle('slider_div_hide');
    gallery_list[0].classList.add('slider_div_hide');
    gallery_list[1].classList.add('slider_div_hide');
  }
}
);

// --- ページ読み込み時のテキストアニメーション ---
function textAnim() {
  const topText = document.getElementsByClassName('top_text');
  topText[0].classList.remove('top_text_before');
  topText[0].classList.add('top_text_after');
}

// --- サークルタイトルと背景色の出現アニメーション ---
function circleAnim() {
  const titles = document.getElementsByClassName('title_bg');
  const circles = document.getElementsByClassName('circle_title');

  titles[0].classList.add('bg_color_1');
  titles[1].classList.add('bg_color_2');
  titles[2].classList.add('bg_color_3');

  circles[0].classList.add('circle_title_after1');
  circles[1].classList.add('circle_title_after2');
  circles[2].classList.add('circle_title_after3');
}

// --- スクロール時のテキストアニメーション ---
function explainAnim() {
  const rectTop = document.querySelector('.content_text').getBoundingClientRect().top;
  const clientHeight = document.body.clientHeight;
  const elements = document.querySelectorAll('.content_text');

  if (rectTop > 0 && rectTop < clientHeight) {
    Array.from(elements).forEach(el => {
      el.classList.add('content_text_after');
    });
  }
}

// --- メニュークリックでチェックボックス解除 ---
const menuAnchor = document.getElementsByClassName('grobal_link');
const menuAnc = document.getElementsByClassName('grobal_anchor');

menuAnchor[3].addEventListener('click', () => {
  document.getElementById('input_nav').checked = false;
}
);
menuAnchor[4].addEventListener('click', () => {
  document.getElementById('input_nav').checked = false;
}
);
menuAnchor[5].addEventListener('click', () => {
  document.getElementById('input_nav').checked = false;
}
);