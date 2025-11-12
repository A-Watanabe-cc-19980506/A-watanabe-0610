const fadeInElements = document.querySelectorAll(".content_text_after");

window.addEventListener("scroll", () => {
  fadeInElements.forEach(el => {
    const rect = el.getBoundingClientRect();

    if (rect.top < window.innerHeight & rect.bottom > 0) {
      el.classList.add("show");
    }
  });
});



const buttons = document.querySelectorAll(".select_button");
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

const navInput = document.getElementById('nav-input');
const LinksColl = document.querySelectorAll('.link_collection a');

LinksColl.forEach(link => {
  link.addEventListener("click", () => {
    navInput.checked = false;
  });
});


