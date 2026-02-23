const buttons = document.querySelectorAll(".select_button");
const galleryList = document.querySelectorAll(".slider_div");
function textAppear() {
  const topText = document.querySelector(".top_text");
  topText.classList.add("top_text_after");
}
buttons.forEach((button, index) => {
  button.addEventListener("click", () => {
    // すべて非表示にする
    galleryList.forEach((div) => div.classList.add("slider_div_hide"));
    // クリックされたボタンに対応する画像だけ表示する
    galleryList[index].classList.remove("slider_div_hide");
  });
});
function circleAppear() {
  const title_bg = document.querySelectorAll(".title_bg");
  const circle_title = document.querySelectorAll(".circle_title");

  title_bg.forEach((el, i) => {
    el.classList.add("bg_color_" + (i + 1));
    circle_title[i].classList.add("circle_title_after" + (i + 1));
  });
}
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
window.addEventListener("load", () => {
  circleAppear();
  textAppear();
});
