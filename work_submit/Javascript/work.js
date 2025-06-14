// スライド

window.addEventListener('scroll',function(){
   const scroll = window.scrollY;
   const windowHeight = window.innerHeight;
   const boxes = document.querySelectorAll('.content_text');
   boxes.forEach(function(box) { 
      const distanceToBox = box.offsetTop;
      if(scroll + windowHeight > distanceToBox) {
         box.classList.add('content_text_after');
      }
   });
});

console.log(btn1)
// ボタン

const toggleButton1 = document.getElementById('btn1');
const toggleButton2 = document.getElementById('btn2');
const toggleButton3 = document.getElementById('btn3');
const targetElement1 = document.getElementById('explanation_o');
const targetElement2 = document.getElementById('explanation_b');
const targetElement3 = document.getElementById('explanation_s');
const slider = document.getElementsByClassName('slider_div');

toggleButton1.addEventListener('click', () => {
 targetElement1.classList.remove('slider_div'); 
  targetElement2.classList.add('slider_div');
  targetElement3.classList.add('slider_div');
});

toggleButton2.addEventListener('click',() => {
  targetElement1.classList.add('slider_div'); 
  targetElement2.classList.remove('slider_div');
  targetElement3.classList.add('slider_div');
});

toggleButton3.addEventListener('click', () => {
 targetElement1.classList.add('slider_div'); 
  targetElement2.classList.add('slider_div');
  targetElement3.classList.remove('slider_div');
});


// ハンバーガーリンク
const Button1 = document.getElementById('nav_open');
const nav_content1 = document.getElementById('nav_content');
const nav_content_after1 = document.getElementsByClassName('nav_content_after');

Button1.addEventListener('click', () => {
 nav_content1.classList.add('nav_content_after'); 
});
