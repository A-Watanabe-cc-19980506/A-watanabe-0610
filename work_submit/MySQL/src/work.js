const fadeInElements = document.querySelectorAll(".content_text_after");
console.log(fadeInElements);

window.addEventListener("scroll", () => {
  fadeInElements.forEach(el => {
    const rect = el.getBoundingClientRect();

    if (rect.top < window.innerHeight & rect.bottom > 0) {
    el.classList.add("show");
    }
  });
});




const btn_1 = document.querySelector(".select_button.select_1");
console.log(btn_1)

const btn_2 = document.querySelector(".select_button.select_2");
console.log(btn_2)

const btn_3 = document.querySelector(".select_button.select_3");
console.log(btn_3)

const buttons = [btn_1, btn_2, btn_3];
const sliders = document.querySelectorAll(".slider_div");

buttons.forEach((btn, i) => {
  btn.addEventListener("click", () => {
    sliders.forEach((sli, j) => {
      if (i === j) {
        sli.classList.remove('slider_div_hide');
      } else {
        sli.classList.add('slider_div_hide');
      }
    });
  });
});


