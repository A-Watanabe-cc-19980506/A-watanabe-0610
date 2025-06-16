// スライド

window.addEventListener('scroll', function () {
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const boxes = document.querySelectorAll('.content_text');
  boxes.forEach(function (box) {
    const distanceToBox = box.offsetTop;
    if (scroll + windowHeight > distanceToBox) {
      box.classList.add('content_text_after');
    }
  });
});

// ボタン

const toggleButton1 = document.getElementById('btn1');
const toggleButton2 = document.getElementById('btn2');
const toggleButton3 = document.getElementById('btn3');
const targetElement1 = document.getElementById('explanation_o');
const targetElement2 = document.getElementById('explanation_b');
const targetElement3 = document.getElementById('explanation_s');
const slider = document.getElementsByClassName('slider_div');

toggleButton1.addEventListener('click', () => {
  targetElement1.classList.remove('slider_div');
  targetElement2.classList.add('slider_div');
  targetElement3.classList.add('slider_div');
});

toggleButton2.addEventListener('click', () => {
  targetElement1.classList.add('slider_div');
  targetElement2.classList.remove('slider_div');
  targetElement3.classList.add('slider_div');
});

toggleButton3.addEventListener('click', () => {
  targetElement1.classList.add('slider_div');
  targetElement2.classList.add('slider_div');
  targetElement3.classList.remove('slider_div');
});


// ハンバーガーメニュー
const Button1 = document.getElementById('nav_open');
const nav_close = document.getElementsByClassName('nav_close');
const nav_content = document.getElementsByClassName('nav_content');
const nav_slide = document.getElementsByClassName('nav_slide');


Button1.addEventListener('click', () => {
  nav_close[0].classList.add('open');
   nav_slide[0].classList.add('open');
});


// メニュー外をクリックしたときにメニューを閉じる
document.addEventListener('click', (e) => {
  if (!nav_content[0].contains(e.target) && !Button1.contains(e.target)) {
    nav_close[0].classList.remove('open');
    nav_slide[0].classList.remove('open');
  }
});

// リンクを押すとメニューを閉じる
const navLinks = document.querySelectorAll('.nav_content a');

navLinks.forEach(link => {
  link.addEventListener('click', () => {
    nav_close[0].classList.remove('open');
    nav_slide[0].classList.remove('open');
  });
});
