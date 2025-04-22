const button1 = document.getElementsByClassName('select_1');

const button2 = document.getElementsByClassName('select_2');

const button3 = document.getElementsByClassName('select_3');

const slider = document.getElementsByClassName('slider_div');

button1[0].addEventListener('click',function() {
    slider[0].classList.remove('slider_div_hide');
    slider[1].classList.add('slider_div_hide');
    slider[2].classList.add('slider_div_hide');
});

button2[0].addEventListener('click',function() {
    slider[0].classList.add('slider_div_hide');
    slider[1].classList.remove('slider_div_hide');
    slider[2].classList.add('slider_div_hide');
});

button3[0].addEventListener('click',function() {
    slider[0].classList.add('slider_div_hide');
    slider[1].classList.add('slider_div_hide');
    slider[2].classList.remove('slider_div_hide');
});

const top_text = document.getElementsByClassName('top_text');
const circle_title = document.getElementsByClassName('circle_title');
const content_text = document.querySelectorAll('.content_text');
const scroll = window.scrollY;
const windowIH = window.innerHeight;
const height_top = circle_title[0].offsetTop;

window.addEventListener('load',function() {
    top_text[0].classList.remove('top_text_b');
    top_text[0].classList.add('top_text_after');
});

window.addEventListener('scroll',function() {
    if(scrollY + windowIH > height_top){
        circle_title[0].classList.add('circle_title_after1');
        circle_title[1].classList.add('circle_title_after2');
        circle_title[2].classList.add('circle_title_after3');
    };
});

window.addEventListener('scroll', function() {
    if (scrollY + windowIH > height_top) {
        content_text.forEach(element => { 
            element.classList.add('content_text_after'); 
        });
    };
});

const nav = document.getElementsByClassName('grobal_anchor');

const link = document.querySelectorAll('.grobal_link');
const input = document.getElementById('nav-input');

link.forEach( element => {
    element.addEventListener('click',() => {
        input.checked = false;
    });
});