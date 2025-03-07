const result = document.getElementsByClassName("top_text_before")[0];
result.classList.replace("top_text_before", "top_text_after");

const test = document.getElementsByClassName("circle_title")[0];
test.classList.replace("circle_title", "circle_title_after1");
const test_1 = document.getElementsByClassName("title_bg")[0];
test_1.classList.add("bg_color_1");

const test2 = document.getElementsByClassName("circle_title")[0];
test2.classList.replace("circle_title", "circle_title_after2");
const test_2 = document.getElementsByClassName("title_bg")[1];
test_2.classList.add("bg_color_2");

const test3 = document.getElementsByClassName("circle_title")[0];
test3.classList.replace("circle_title", "circle_title_after3");
const test_3 = document.getElementsByClassName("title_bg")[2];
test_3.classList.add("bg_color_3");

window.addEventListener("scroll", function () {
  // スクロール量を取得
  const scroll = window.scrollY;
  // 画面の高さを取得
  const windowHeight = window.innerHeight;
  // すべての.content_textを取得
  const boxes = document.querySelectorAll(".content_text");
  boxes.forEach(function (content_text) {
    // content_textまでの高さを取得
    const distanceToBox = boxes[0].offsetTop;
    // 下記条件が成り立つときだけcontent_textにcontent_text_afterクラスを付与する
    if (scroll + windowHeight > distanceToBox) {
      content_text.classList.add("content_text_after");
    }
  });
});
const o_slider = document.getElementsByClassName("slider_div")[0];
const g_slider = document.getElementsByClassName("slider_div")[1];
const s_slider = document.getElementsByClassName("slider_div")[2];

// 各ボタンの要素を取得
const btn1 = document.getElementsByClassName("select_button select_1 btn");
const btn2 = document.getElementsByClassName("select_button select_2 btn");
const btn3 = document.getElementsByClassName("select_button select_3 btn");

// // ボタンがクリックされたときの処理を設定;
btn1[0].addEventListener("click", function () {
  g_slider.classList.add("slider_div_hide");
  s_slider.classList.add("slider_div_hide");
  o_slider.classList.remove("slider_div_hide");
});

btn2[0].addEventListener("click", function () {
  s_slider.classList.add("slider_div_hide");
  o_slider.classList.add("slider_div_hide");
  g_slider.classList.remove("slider_div_hide");
});

btn3[0].addEventListener("click", function () {
  g_slider.classList.add("slider_div_hide");
  o_slider.classList.add("slider_div_hide");
  s_slider.classList.remove("slider_div_hide");
});

const transform_test = document.getElementsByClassName("grobal_anchor");

transform_test[3].addEventListener("click", function () {
  document.getElementById("nav-input").checked = false;
});
transform_test[4].addEventListener("click", function () {
  document.getElementById("nav-input").checked = false;
});
transform_test[5].addEventListener("click", function () {
  document.getElementById("nav-input").checked = false;
});
