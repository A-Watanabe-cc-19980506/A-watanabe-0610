document.addEventListener("DOMContentLoaded", () => {
    textAppear();
    circleAppear();
});

window.addEventListener("scroll", explainAppear);

const buttons = document.getElementsByClassName("select_button");
const galleryList = document.getElementByid("slider_div");

buttons[0].addEventListener("click", () => toggleGallery(0));
buttons[1].addEventListener("click", () => toggleGallery(1));
buttons[2].addEventListener("click", () => toggleGallery(2));

function toggleGallery(index) {
    for (let i = 0; i < galleryList.length; i++) {
        if (i === index) {
            galleryList[i].classList.toggle("active");
        } else {
            galleryList[i].classList.add("active");
        }
    }
}

function textAppear() {
    const text = document.querySelector(".top_text");
    if (text) {
        text.classList.remove("top_text_before");
        text.classList.add("top_text_after");
    }
}

function circleAppear() {
    const circles = document.getElementsByClassName("circle_title");
    const circleTitles = document.getElementsByClassName("circle_title_after");

    if (circles.length >= 3) {
        circles[0].classList.add("bg_color_1");
        circles[1].classList.add("bg_color_2");
        circles[2].classList.add("bg_color_3");
    }

    if (circleTitles.length >= 3) {
        circleTitles[0].classList.add("circle_title_after1");
        circleTitles[1].classList.add("circle_title_after2");
        circleTitles[2].classList.add("circle_title_after3");
    }
}

function explainAppear() {
    const contentText = document.querySelector(".content_text");
    if (contentText) {
        const rect = contentText.getBoundingClientRect();
        const windowHeight = document.body.clientHeight;
        if (rect.top > 0 && rect.top < windowHeight) {
            contentText.classList.add("content_text_after");
        }
    }
}
