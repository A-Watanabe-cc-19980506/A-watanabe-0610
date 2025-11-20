const btns = document.querySelectorAll(".select_button");
const galleries = document.querySelectorAll(".slider_div");

btns.forEach((btn, index) => {
  btn.addEventListener("click", () => {
    galleries.forEach((gallery) => {
      gallery.classList.add("slider_div_hide");
    });

    galleries[index].classList.remove("slider_div_hide");
  });
});

const text = document.querySelector(".top_text");

window.addEventListener("load", () => {
  text.classList.remove("top_text_before");
  text.classList.add("top_text_after");
});

const bgc = document.querySelectorAll(".bg_color_1, .bg_color_2, .bg_color_3");

window.addEventListener("load", () => {
  bgc.forEach((bg, index) => {
    bg.classList.add(`bg_color_after_${index + 1}`);
  });
});




const contentTexts = document.querySelectorAll(".content_text");

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("content_text_after");
      observer.unobserve(entry.target); // 一回だけでOK
    }
  });
});

contentTexts.forEach(el => observer.observe(el));





const navInput = document.getElementById("nav-input");
const navLinks = document.querySelectorAll("#nav-content .global_anchor");

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    navInput.checked = false; // チェック外す
  });
});
