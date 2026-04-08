//単元2//
window.addEventListener("load", () => {
  textAppear();
  circleAppear();

});

const top_text = document.getElementsByClassName("top_text");

function textAppear() {
  top_text[0].classList.add("top_text_after");
}

const circleAppear1 = document.querySelectorAll(".title_bg");
const titleAppear1 = document.querySelectorAll(".circle_title");

function circleAppear() {
  circleAppear1.forEach((element, key) => {
    element.classList.add("bg_color_" + (key + 1))
  });
  titleAppear1.forEach((element, key) => {
    element.classList.add("circle_title_after" + (key + 1))
  });
}

window.addEventListener("scroll", () => {
  explainAppear();
});

const explainAppear1 = document.querySelectorAll(".content_text");

function explainAppear() {
  explainAppear1.forEach(el => {
    el.classList.add("content_text_after");
  });
}

//単元5//
//クリックするとスライドの非表示を切り替える1をクリックすると1を表示、2,3を非表示////select1を宣言右

document.getElementsByClassName("select_1");
document.getElementsByClassName("select_2");
document.getElementsByClassName("select_3");

const buttons = document.querySelectorAll(".select_button");
const sliders = document.querySelectorAll(".slider_div");

buttons.forEach((btn, index) => {
  btn.addEventListener("click", () => {
    sliders.forEach((slider, i) => {
      slider.classList.toggle("slider_div_hide", i !== index);
    });
  });
});

//ハンバーガー　1 2 3のいずれかをクリックしたらマスクを消す挙動を作成//
//クリックした際にチェックボックスのチェックがfalseになるように挙動を操作する
document.querySelectorAll(".grobal_link").forEach(link => {
  link.addEventListener("click", () => {
    document.getElementById("nav-input").checked = false;
  });
});