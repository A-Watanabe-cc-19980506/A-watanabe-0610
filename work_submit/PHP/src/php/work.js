const buttons = document.querySelectorAll(".select_button");
const galleryList = document.querySelectorAll(".slider_div");
function textAppear() {
  const topText = document.querySelector(".top_text");
  topText.classList.add("top_text_after");
}
//ボタンに対する要素のみ表示
buttons.forEach((button, index) => {
  button.addEventListener("click", () => {
    galleryList.forEach((div) => div.classList.add("slider_div_hide"));
    galleryList[index].classList.remove("slider_div_hide");
  });
});
//時間差アニメーション
function circleAppear() {
  const title_bg = document.querySelectorAll(".title_bg");
  const circle_title = document.querySelectorAll(".circle_title");

  title_bg.forEach((el, i) => {
    el.classList.add("bg_color_" + (i + 1));
    circle_title[i].classList.add("circle_title_after" + (i + 1));
  });
}
//スクロールイベント
function explainAppear(entries) {
  entries.forEach((entry) => {
    if (entry.intersectionRatio >= 0.5) {
      entry.target.classList.add("content_text_after");
    }
  });
}
const options = {
  threshold: 0.5,
};
const observer = new IntersectionObserver(explainAppear, options);
const after = document.querySelectorAll(".explain_area");
after.forEach((el) => {
  observer.observe(el);
});
//ブラウザ開いたらブラウザ全体のイベント発火
window.addEventListener("load", () => {
  circleAppear();
  textAppear();
});
window.addEventListener('load', function() {
  const error = document.querySelector('.error');
  if (error) {
    error.scrollIntoView({
      behavior: 'smooth',
      block: 'center'
    });
  }
});
