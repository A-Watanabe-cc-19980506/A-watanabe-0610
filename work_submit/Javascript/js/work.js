const targets = document.querySelectorAll('.fruit_life_text');
console.log(targets);

window.addEventListener('scroll', function () {
  var scroll = window.scrollY; 
  var windowHeight = window.innerHeight; 
  for (let target of targets) { 
        var targetPos = target.getBoundingClientRect().top + scroll;
        if (scroll > (targetPos - windowHeight)) {
        target.classList.add('fruit_life_text_after'); 
        }
    }
});

const strawberry_button = document.getElementById("strawberry_button");
const grape_button = document.getElementById("grape_button");
const orange_button = document.getElementById("orange_button");

const strawberry_visibility = document.getElementById("strawberry");
const grape_visibility = document.getElementById("grape");
const orange_visibility = document.getElementById("orange");


strawberry_button.addEventListener('click', () => {
  strawberry_visibility.classList.remove('strawberry_visibility_hidden');
  grape_visibility.classList.add('grape_visibility_hidden_hidden');
  orange_visibility.classList.add('orange_visibility_hidden');

  strawberry_visibility.classList.add('strawberry_visibility');
});

grape_button.addEventListener('click', () => {
  strawberry_visibility.classList.add('strawberry_visibility_hidden');
  grape_visibility.classList.remove('grape_visibility_hidden');
  orange_visibility.classList.add('orange_visibility_hidden');

  grape_visibility.classList.add('grape_visibility');
});

orange_button.addEventListener('click', () => {
  strawberry_visibility.classList.add('strawberry_visibility_hidden');
  grape_visibility.classList.add('grape_visibility_hidden');
  orange_visibility.classList.remove('orange_visibility_hidden');

  orange_visibility.classList.add('orange_visibility');
});

const hamburger_button = document.getElementById("hamburger_button");
const hamburger_visibility = document.getElementById("nav_content");
const mask_visibility = document.getElementById("mask_visibility");

hamburger_button.addEventListener('click', () => {
  hamburger_visibility.classList.remove('slide_out');
  hamburger_visibility.classList.add('slide_in');
  mask_visibility.classList.toggle("mask");
});

const mask_area = document.getElementById("mask_visibility");
mask_area.addEventListener('click', () => {
  hamburger_visibility.classList.remove('slide_in');
  hamburger_visibility.classList.add('slide_out');

  mask_visibility.classList.toggle("mask");
});

const mask_menu = document.querySelectorAll(".nav_text");
mask_menu.forEach(element => {
  element.addEventListener('click', () => {
  hamburger_visibility.classList.remove('slide_in');
  hamburger_visibility.classList.add('slide_out');

  mask_visibility.classList.toggle("mask");
  })
});