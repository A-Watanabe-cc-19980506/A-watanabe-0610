const title = document.getElementsByClassName('top_text');
title[0].classList.add('top_text_after');

 const btn = document.getElementById('nav-input');
 const nav = document.getElementById('nav-content');
 const link = document.querySelectorAll('.grobal_anchor.nav-link');

  link.forEach(function(link) {
   link.addEventListener('click', () => {
    btn.checked = false
  });
  })

window.addEventListener('scroll', function(){
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const show = document.querySelectorAll('.content_text');
  show.forEach(function(show) {
    const distanceToShow = show.offsetTop;
    if(scroll + windowHeight > distanceToShow) {
      show.classList.add('content_text_after');
    }
  });
});

const orange = document.getElementsByClassName('orange');
const grape = document.getElementsByClassName('grape');
const strawberry = document.getElementsByClassName('strawberry');

const button1 = document.getElementsByClassName('select_button select_1');
const button2 = document.getElementsByClassName('select_button select_2');
const button3 = document.getElementsByClassName('select_button select_3');

button1[0].addEventListener('click', () => {
   orange[0].classList.add('orangeslider');
   grape[0].classList.remove('grapeslider');
   strawberry[0].classList.remove('strawberryslider');
});

button2[0].addEventListener('click', () => {
    orange[0].classList.remove('orangeslider');
    grape[0].classList.add('grapeslider');
    strawberry[0].classList.remove('strawberryslider');
 });

 button3[0].addEventListener('click', () => {
    orange[0].classList.remove('orangeslider');
    grape[0].classList.remove('grapeslider');
    strawberry[0].classList.add('strawberryslider');
 });

