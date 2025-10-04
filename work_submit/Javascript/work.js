// work.js

window.addEventListener('load', function () {
  let scroll_y = window.scrollY;
  console.log(scroll_y);
});

//スクロールするたびにスクロール量を出力
const circle_title = document.getElementsByClassName("circle_title");

window.addEventListener('scroll', (function () {
  if (110 <= this.window.scrollY && this.window.scrollY < 600) {
    Array.prototype.forEach.call(circle_title, function (circle_title) {
      circle_title.classList.add('active');
    });
  }
}));


//クリックイベント

document.addEventListener("DOMContentLoaded", () => {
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
})


