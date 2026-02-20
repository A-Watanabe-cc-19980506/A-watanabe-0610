window.addEventListener("load", () => {
  textAppear();
  circleAppear();
});
window.addEventListener("scroll", () => {
  explainAppear();
});
const button_1 = document.getElementsByClassName("select_button")[0];
const button_2 = document.getElementsByClassName("select_button")[1];
const button_3 = document.getElementsByClassName("select_button")[2];
const gallery_list = document.getElementsByClassName("slider_div");
button_1.addEventListener("click", () => {
  if (gallery_list[0].classList.contains("slider_div_hide")) {
    gallery_list[0].classList.toggle("slider_div_hide");
    gallery_list[1].classList.add("slider_div_hide");
    gallery_list[2].classList.add("slider_div_hide");
  }
});
button_2.addEventListener("click", () => {
  if (gallery_list[1].classList.contains("slider_div_hide")) {
    gallery_list[1].classList.toggle("slider_div_hide");
    gallery_list[0].classList.add("slider_div_hide");
    gallery_list[2].classList.add("slider_div_hide");
  }
});
button_3.addEventListener("click", () => {
  if (gallery_list[2].classList.contains("slider_div_hide")) {
    gallery_list[2].classList.toggle("slider_div_hide");
    gallery_list[0].classList.add("slider_div_hide");
    gallery_list[1].classList.add("slider_div_hide");
  }
});
function textAppear() {
  const _0x437afa = document.getElementsByClassName("top_text");
  _0x437afa[0].classList.remove("top_text_before");
  _0x437afa[0].classList.add("top_text_after");
}
function circleAppear() {
  const _0x529f7b = document.getElementsByClassName("title_bg");
  const _0x5b1743 = document.getElementsByClassName("circle_title");
  _0x529f7b[0].classList.add("bg_color_1");
  _0x529f7b[1].classList.add("bg_color_2");
  _0x529f7b[2].classList.add("bg_color_3");
  _0x5b1743[0].classList.add("circle_title_after1");
  _0x5b1743[1].classList.add("circle_title_after2");
  _0x5b1743[2].classList.add("circle_title_after3");
}
function explainAppear() {
  const _0x4af30b = document.querySelector(".content_text").getBoundingClientRect().top;
  const _0x3dd9a1 = document.body.clientHeight;
  const _0x461d20 = document.querySelectorAll(".content_text");
  if (_0x4af30b > 0 && _0x4af30b < _0x3dd9a1) {
    Array.from(_0x461d20).forEach(_0x492a46 => {
      _0x492a46.classList.add("content_text_after");
    });
  }
}
const menuAnchor = document.getElementsByClassName("grobal_link");
const menuAnc = document.getElementsByClassName("grobal_anchor");
menuAnchor[3].addEventListener("click", () => {
  const _0x3b6628 = document.getElementById("nav-input");
  _0x3b6628.checked = false;
});
menuAnchor[4].addEventListener("click", () => {
  const _0x53aa4e = document.getElementById("nav-input");
  _0x53aa4e.checked = false;
});
menuAnchor[5].addEventListener("click", () => {
  const _0x1dd97b = document.getElementById("nav-input");
  _0x1dd97b.checked = false;
});
