
const buttons = document.querySelectorAll(".select_button"); 
const galleryList = document.querySelectorAll(".slider_div"); 

if (galleryList.length > 0) {
    galleryList[0].classList.add("active"); 
}

if (buttons.length > 0 && galleryList.length > 0) {
    buttons.forEach((button, index) => {
        button.addEventListener("click", () => toggleGallery(index));
    });
}

function toggleGallery(index) {
    for (let i = 0; i < galleryList.length; i++) {
        if (i === index) {
            galleryList[i].classList.add("active"); 
        } else {
            galleryList[i].classList.remove("active"); 
        }
    }
}

const circles = document.querySelectorAll(".title_bg, .bg_color");
const circleTitles = document.querySelectorAll(".circle_title_after");

function applyClasses() {
  if (circles.length >= 3) {
    circles[0].classList.add("title_bg", "bg_color_1"); 
    circles[1].classList.add("title_bg", "bg_color_2"); 
    circles[2].classList.add("title_bg", "bg_color_3"); 
  }

  if (circleTitles.length >= 3) {
    circleTitles[0].classList.add("circle_title_after", "bg_color_1"); 
    circleTitles[1].classList.add("circle_title_after", "bg_color_2"); 
    circleTitles[2].classList.add("circle_title_after", "bg_color_3"); 
  }
}

function textAppear() {
    const text = document.querySelector(".top_text");
    if (text) {
        text.classList.remove("top_text_before");
        text.classList.add("top_text_after");
    }
}

document.addEventListener("DOMContentLoaded", function(){
    textAppear(); 
    applyClasses();
} );

function explainAppear() {
    const contentTexts = document.querySelectorAll(".content_text,.content_text1");
    contentTexts.forEach(contentText => {
        const rect = contentText.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        if (rect.top > 0 && rect.top < windowHeight) {
            contentText.classList.add("content_text_after");
        }
    });
}

document.addEventListener("DOMContentLoaded",function () {
    explainAppear();
 })

window.addEventListener("scroll",explainAppear);


const elements = document.querySelectorAll(".title_bg");

for (let i = 0; i < elements.length; i++) {
    elements[i].classList.add("test");
}

    const texts = document.querySelectorAll(".content_text");

    function fadeInOnScroll() {
        texts.forEach(text => {
            const rect = text.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            if (rect.top < windowHeight - 50) { 
                text.classList.add("visible"); 
            }
        });
    }

 
document.addEventListener("DOMContentLoaded",function () {
    fadeInOnScroll();
 })

window.addEventListener("scroll",fadeInOnScroll);


document.addEventListener("DOMContentLoaded", function () {
    const navInput = document.getElementById("nav-input");
    const navLinks = document.querySelectorAll("#nav-content .grobal_anchor");
  
    navLinks.forEach(link => {
      link.addEventListener("click", () => {
    
        navInput.checked = false;
      });
    });
});  