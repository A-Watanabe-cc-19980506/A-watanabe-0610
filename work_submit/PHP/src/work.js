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

const circles = document.querySelectorAll(".circle_title, .title_bg, .bg_color");
const circleTitles = document.querySelectorAll(".circle_title_after");


function textAppear() {
    const text = document.querySelector(".top_text");
     console.log(text);
    
    if (text) {
        text.classList.remove("top_text_before");
        text.classList.add("top_text_after");
    }
}

function explainAppear() {
    textAppear();
    const contentTexts = document.querySelectorAll(".content_text");
    contentTexts.forEach(contentText => {
        const rect = contentText.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        if (rect.top > 0 && rect.top < windowHeight) {
            contentText.classList.add("content_text_after");
        }
    });
    const circleTitles = document.querySelectorAll(".title_bg");
    circleTitles.forEach(circleTitle => {
        const rect = circleTitle.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        if (rect.top > 0 && rect.top < windowHeight) {
            circleTitle.classList.add("title_bg_after");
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

  document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('myForm');
  const nameInput = document.getElementById('name');
  const nameError = document.getElementById('nameError');

  const ageSelect = form.querySelector('select[name="age"]');
  const genderRadios = form.querySelectorAll('input[name="gender"]');
  const contentTextarea = form.querySelector('textarea[name="content"]');

  form.addEventListener('submit', function (e) {
    let isValid = true;

    // 名前のバリデーション
    if (nameInput.value.trim() === '') {
      nameError.style.display = 'inline';
      isValid = false;
    } else {
      nameError.style.display = 'none';
    }

    if (!isValid) {
      e.preventDefault(); // フォーム送信を止める

      // 入力値をすべてリセット
      nameInput.value = '';
      ageSelect.selectedIndex = -1; // 年齢選択を未選択に戻す
      genderRadios.forEach(radio => radio.checked = false); // 性別ラジオボタンをすべてオフに
      contentTextarea.value = ''; // テキストエリアを空にする
    }
  });
});





    