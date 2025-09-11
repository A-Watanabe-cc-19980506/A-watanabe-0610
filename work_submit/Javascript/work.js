// work.js

// ハンバーガーメニュー 
const hamburger = document.querySelector(".hamburger");
const navLinks = document.querySelector(".nav-links");

hamburger.addEventListener("click", () => {
  navLinks.classList.toggle("active");
});

//  スクロールフェードイン 
const fadeTargets = document.querySelectorAll(".feature-card, .carousel-slide");

const fadeInOnScroll = () => {
  const triggerBottom = window.innerHeight * 0.85;
  fadeTargets.forEach(el => {
    const boxTop = el.getBoundingClientRect().top;
    if (boxTop < triggerBottom) {
      el.style.opacity = "1";
      el.style.transform = "translateY(0)";
      el.style.transition = "all 0.6s ease-out";
    }
  });
};

window.addEventListener("scroll", fadeInOnScroll);
window.addEventListener("load", fadeInOnScroll);


// ハンバーガーメニュー マスク処理

const navInput = document.getElementById("nav-input");
const navClose = document.getElementById("nav-close");

if (navInput && navClose) {
  // メニューを開いたらマスク表示
  navInput.addEventListener("change", () => {
    if (navInput.checked) {
      navClose.style.display = "block";
      setTimeout(() => {
        navClose.style.opacity = "0.5";
      }, 10);
    } else {
      navClose.style.opacity = "0";
      setTimeout(() => {
        navClose.style.display = "none";
      }, 300); 
    }
  });

  // マスククリックでメニュー閉じる
  navClose.addEventListener("click", () => {
    navInput.checked = false;
    navClose.style.opacity = "0";
    setTimeout(() => {
      navClose.style.display = "none";
    }, 300);
  });
}

//クリックイベント

document.addEventListener("DOMContentLoaded", () => {
  // スライド
  const slide1 = document.getElementById("slide1");
  const slide2 = document.getElementById("slide2");
  const slide3 = document.getElementById("slide3");

  // ドットボタン
  const dotOrange = document.getElementById("btn-orange");
  const dotGrape = document.getElementById("btn-grape");
  const dotStrawberry = document.getElementById("btn-strawberry");

  // スライド
  dotOrange.addEventListener('click',function(){
    slide1.classList.add('active');
    slide2.classList.remove('active');
    slide3.classList.remove('active');
  });

  dotGrape.addEventListener('click',function(){
    slide2.classList.add('active');
    slide1.classList.remove('active');
    slide3.classList.remove('active');
  });
    

  dotStrawberry.addEventListener('click',function(){
    slide3.classList.add('active');
    slide1.classList.remove('active');
    slide2.classList.remove('active');
  });

  showSlide(slide3);

});

 