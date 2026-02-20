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
  const top_text = document.getElementsByClassName("top_text");
  top_text[0].classList.remove("top_text_before");
  top_text[0].classList.add("top_text_after");
}
function circleAppear() {
  const title_bg = document.getElementsByClassName("title_bg");
  const circle_title = document.getElementsByClassName("circle_title");
  title_bg[0].classList.add("bg_color_1");
  title_bg[1].classList.add("bg_color_2");
  title_bg[2].classList.add("bg_color_3");
  circle_title[0].classList.add("circle_title_after1");
  circle_title[1].classList.add("circle_title_after2");
  circle_title[2].classList.add("circle_title_after3");
}
function explainAppear() {
  const content_text = document.querySelector(".content_text").getBoundingClientRect().top;
  const content = document.body.clientHeight;
  const after = document.querySelectorAll(".content_text");
  if (content_text > 0 && content_text < content) {
    Array.from(after).forEach(content_text_after => {
      content_text_after.classList.add("content_text_after");
    });
  }
}
const menuAnchor = document.getElementsByClassName("grobal_link");
const menuAnc = document.getElementsByClassName("grobal_anchor");
menuAnchor[3].addEventListener("click", () => {
  const navinput = document.getElementById("nav-input");
  navinput.checked = false;
});
menuAnchor[4].addEventListener("click", () => {
  const navinput = document.getElementById("nav-input");
  navinput.checked = false;
});
menuAnchor[5].addEventListener("click", () => {
  const navinput = document.getElementById("nav-input");
  navinput.checked = false;
});