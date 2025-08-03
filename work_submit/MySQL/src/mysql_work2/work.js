//fade in//
const fadeIn = document.querySelector('.fade-in');

const keyframes = {
    opacity:[0,1],
};
const option ={
    duration: 2000,
};

fadeIn.animate(keyframes,option)

//textのfade in//
const txElements = document.querySelectorAll('.tx-effection');
let hasScrolled = false;

window.addEventListener('scroll', () => {
  if (!hasScrolled) {
    txElements.forEach(el => el.classList.add('fade-in-active'));
    hasScrolled = true;
  }
});

//ボタン//
const slides = document.querySelectorAll('.slider-div');
const buttons = document.querySelectorAll('.select-button');

buttons.forEach((button, index) => {
  button.addEventListener('click', () => {
    slides.forEach(slide => {
      slide.classList.add('sd-hide');
    });
    slides[index].classList.remove('sd-hide');
  });
});

//ハンバーガー🍔//
  document.addEventListener('DOMContentLoaded', function () {
  const globalAnchor = document.querySelectorAll('.global-anchor');
  const hamInput = document.getElementById('ham-input');
  globalAnchor.forEach(link => {
    link.addEventListener('click', function () {
      hamInput.checked = false; 
    });
  });
});

