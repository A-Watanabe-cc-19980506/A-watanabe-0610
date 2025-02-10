/*スライド画面切り替え*/
let btnO = document.getElementById('orange-btn');
let btnG = document.getElementById('grape-btn');
let btnS = document.getElementById('strawberry-btn');

let slideO = document.querySelector('#orange');
let slideG = document.querySelector('#grape');
let slideS = document.querySelector('#strawberry');

btnO.addEventListener('click',function(){
    btnO.classList.remove('active');
    btnG.classList.remove('active');
    btnS.classList.remove('active');
    slideO.classList.remove('active');
    slideG.classList.remove('active');
    slideS.classList.remove('active');
});
btnG.addEventListener('click',function(){
    btnO.classList.add('active');
    btnG.classList.add('active');
    btnS.classList.remove('active');
    slideO.classList.add('active');
    slideG.classList.add('active');
    slideS.classList.remove('active');
});
btnS.addEventListener('click',function(){
    btnO.classList.add('active');
    btnG.classList.remove('active');
    btnS.classList.add('active');
    slideO.classList.add('active');
    slideG.classList.remove('active');
    slideS.classList.add('active');
});


/*スクロールアニメーション*/   
document.addEventListener("DOMContentLoaded", function() {
    const sections = document.querySelectorAll(".fadein");
  
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('action');
        }
      });
    });
  
    sections.forEach(section => {
      observer.observe(section);
    });
  });

/*ハンバーガーメニュー*/ 
document.addEventListener('DOMContentLoaded', function () {
  const hamburger = document.getElementById('hamburger');
  const nav = document.getElementById('js-nav');
  const overlay = document.getElementById('js-overlay');
  const list = document.getElementById('life')

  hamburger.addEventListener('click', function () {
    nav.classList.add('active');
    overlay.classList.add('active');
    hamburger.classList.remove = ('active'); 
  });
  overlay.addEventListener('click', function () {
    nav.classList.remove('active');
    overlay.classList.remove('active');
    hamburger.classList.add= ('active');
  });
  nav.addEventListener('click', function(){
    nav.classList.remove('active');
    overlay.classList.remove('active');
    hamburger.classList.add('active');
  });
});
