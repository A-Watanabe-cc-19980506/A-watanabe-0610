const toptext = document.querySelector('.top_text');
toptext.classList.add('top_text_after');

const orange = document.getElementById('orange');
const grape = document.getElementById('grape');
const strawberry = document.getElementById('strawberry');

const button = document.querySelectorAll('.select_button');

document.addEventListener('DOMContentLoaded', function () {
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

const switchBtn = document.getElementById('nav-input');
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(function (navLink) {
    navLink.addEventListener('click', () => {
        switchBtn.checked = false;
    });
});

window.addEventListener('scroll', function () {
    const items = document.querySelectorAll('.item');

    for (let i = 0; i < items.length; i++) {
        const itemTop = items[i].offsetTop;
        const scroll = window.scrollY;
        const windowHeight = window.innerHeight;

        if (scroll + windowHeight > itemTop + 50) {
            items[i].classList.add('show');
        }
    }
});