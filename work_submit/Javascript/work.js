window.addEventListener('scroll', function () {
    const text = document.querySelectorAll('.content_text');
    for (let i = 0; i < text.length; i++) {
        var targetTop = text[i].offsetTop;
        if (window.scrollY + 1500 > targetTop) {
            text[i].classList.add('show');
        }
    }
});

const menu = document.querySelector('#drawer-hamburger')
const ham = document.querySelector('#hamburger-content')
const bg = document.querySelector('.black-bg')
const button1 = document.getElementById('btn1')
const button2 = document.getElementById('btn2')
const button3 = document.getElementById('btn3')
const orange = document.getElementById('orange_coner')
const grape = document.getElementById('grape_coner')
const strawberry = document.getElementById('strawberry_coner')



ham.addEventListener('click', () => {
    ham.classList.toggle('active')
    menu.classList.toggle('active')
    bg.classList.toggle('active')

});
bg.addEventListener('click', () => {
    ham.classList.remove('active')
    menu.classList.remove('active')
    bg.classList.remove('active')

});
menu.addEventListener('click', () => {
    ham.classList.remove('active')
    menu.classList.remove('active')
    bg.classList.remove('active')

});
button1.addEventListener('click', function () {
    orange.style.display = 'block';
    grape.style.display = 'none';
    strawberry.style.display = 'none';
});
button2.addEventListener('click', function () {
    orange.style.display = 'none';
    grape.style.display = 'block';
    strawberry.style.display = 'none';
});
button3.addEventListener('click', function () {
    orange.style.display = 'none';
    grape.style.display = 'none';
    strawberry.style.display = 'block';
});

