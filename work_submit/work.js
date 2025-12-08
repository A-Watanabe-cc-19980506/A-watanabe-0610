// work.js

const topDiv = document.getElementsByClassName("top_title_before")[0];
topDiv.classList.add("top_title_after");

const co = document.getElementsByClassName("bg_orange")[0];
co.classList.add("circle_title_after");
const cp = document.getElementsByClassName("bg_pink")[0];
cp.classList.add("circle_title_after");
const cg = document.getElementsByClassName("bg_green")[0];
cg.classList.add("circle_title_after");


//スクロールするたびにスクロール量を出力
window.addEventListener('scroll', (function () {
  const fx = document.getElementsByClassName('feature_text_before');
  if (100 <= this.window.scrollY && this.window.scrollY < 300) {
    Array.prototype.forEach.call(fx, function (fx) {
      fx.classList.add('feature_text_after');
    });
  }
}));

document.addEventListener('DOMContentLoaded', function () {
  const nav = document.getElementById('nav_drawer');
  const blackBg = document.getElementById('drawer_close');

  blackBg.addEventListener('click', function () {
    nav.classList.remove('open');
  });


  const drawerOpen = document.getElementById('drawer_open');
  const drawerClose = document.getElementById('drawer_close');
  //黒背景を出す
  drawerOpen.addEventListener('click', function () {
    drawerClose.classList.remove('drawer_hidden');
  });


  const drawerInput = document.getElementById('drawer_input');
  const blacklg = document.getElementById('drawer_close');
  //黒背景を消す
  blacklg.addEventListener('click', function () {
    blacklg.classList.add('drawer_hidden');
    drawerInput.checked = false;
  });

  const groval = document.getElementsByClassName('globar_anchor');
  const navcon = document.getElementById('nav_content');
  const blackg = document.getElementById('drawer_close');
  Array.from(groval).forEach((grovalanchor) => {
    grovalanchor.addEventListener('click', function () {
      blackg.classList.add('drawer_hidden');
      navcon.classList.add('nav_content_after');
      drawerInput.checked = false;
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  // スライド
  const slide1 = document.getElementById("slide1");
  const slide2 = document.getElementById("slide2");
  const slide3 = document.getElementById("slide3");

  // ドットボタン
  const dotOrange = document.getElementById("btn-orange");
  const dotGrape = document.getElementById("btn-grape");
  const dotStrawberry = document.getElementById("btn-strawberry");

  // スライド
  dotOrange.addEventListener('click', function () {
    slide1.classList.add('active');
    slide2.classList.remove('active');
    slide3.classList.remove('active');
  });

  dotGrape.addEventListener('click', function () {
    slide2.classList.add('active');
    slide1.classList.remove('active');
    slide3.classList.remove('active');
  });


  dotStrawberry.addEventListener('click', function () {
    slide3.classList.add('active');
    slide1.classList.remove('active');
    slide2.classList.remove('active');
  });

  slide1.classList.add('active');
});



