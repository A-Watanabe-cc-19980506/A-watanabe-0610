 const toptext = document.querySelector('.top_text');
toptext.classList.add('top_text_after');

const contenttext = document.querySelectorAll('.content_text');
const textafter = 'content_text_after';

window.addEventListener('scroll', function () {
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;

    const boxes = document.querySelectorAll(
        '.content_text, .circle_title, .slider_div, .content_title, .content_subtitle'
    );

    boxes.forEach(function (box) {
        const boxTop = box.offsetTop;
        if (scroll + windowHeight > boxTop) {
            box.classList.add('content_text_after');
        }
    });
});

const orange = document.querySelector('.orange_hide');
const grape = document.querySelector('.grape_hide');
const strawberry = document.querySelector('.strawberry_hide');

const button = document.querySelectorAll('.select_button');

document.addEventListener('DOMContentLoaded', function() {
    orange.style.display = 'flex';
    grape.style.display = 'none';
    strawberry.style.display = 'none';
});

button[0].addEventListener('click', function () {
    orange.style.display = 'flex';
    grape.style.display = 'none';
    strawberry.style.display = 'none';
});

button[1].addEventListener('click', () => {
    orange.style.display = 'none';
    grape.style.display = 'flex';
    strawberry.style.display = 'none';
});

button[2].addEventListener('click', () => {
    orange.style.display = 'none';
    grape.style.display = 'none';
    strawberry.style.display = 'flex';
});

const navlink1 = document.querySelectorAll('.nav-link')[0];
const navlink2 = document.querySelectorAll('.nav-link')[1];
const navlink3 = document.querySelectorAll('.nav-link')[2];

const switchbtn = document.getElementById('nav-input');

navlink1.addEventListener('click', () => {
    switchbtn.checked = false;
});

navlink2.addEventListener('click', () => {
    switchbtn.checked = false;
});

navlink3.addEventListener('click', () => {
    switchbtn.checked = false;
});