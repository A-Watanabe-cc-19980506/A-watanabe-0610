

//果物のある生活
const fade = document.querySelector('.top_title');

const fadeKeyframes = {
    opacity: [0, 1],
}
const fadeOptions = {
    duration: 3000,
    easing: 'ease',
    fill: 'forwards',
}

fade.animate(fadeKeyframes, fadeOptions);


//健康
const circle = document.querySelector('.health_box');

const circleKeyframes = {
    opacity: [0, 1],
}
const circleOptions = {
    duration: 1000,
    easing: 'ease',
    fill: 'forwards',
}

circle.animate(circleKeyframes, circleOptions);


//美容
const circlemin = document.querySelector('.beauty_box');

const circleminKeyframes = {
    opacity: [0, 1],
}
const circleminOptions = {
    duration: 2000,
    easing: 'ease',
    fill: 'forwards',
}

circlemin.animate(circleminKeyframes, circleminOptions);


//贈品
const circleminbox = document.querySelector('.gift_box');

const circleminboxKeyframes = {
    opacity: [0, 1],
}
const circleminboxOptions = {
    duration: 3000,
    easing: 'ease',
    fill: 'forwards',
}

circleminbox.animate(circleminboxKeyframes, circleminboxOptions);


//テキストフェードイン//
const scrollTrigger = document.querySelectorAll('.scroll-trigger'); 

let hasScrolled = false; 
window.addEventListener('scroll',() => {
    if(!hasScrolled){
        scrollTrigger.forEach(el=>el.classList.add
            ('fade-in-active'));
            hasScrolled=true;
    }
});

//ハンバーガーリンク開閉
document.addEventListener('DOMContentLoaded', function() {

    const menuLinks = document.querySelectorAll('#nav_minbox a[href^="#"]');
    const menuToggle = document.getElementById('nav-input');

    menuLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            if (this.getAttribute('href').startsWith('#')) {

                menuToggle.checked = false;
            }
        });
    });
});

//ボタンの入れ替え
document.addEventListener('DOMContentLoaded', function() {
    const contents = document.querySelectorAll('.content');
    const buttons = document.querySelectorAll('.button_1');
    const defaultContentId = 'fruits_box1';

    contents.forEach(content => {
        content.classList.remove('active');
        if(content.id === defaultContentId){
            content.classList.add('active');
        }
    });

    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.dataset.target;

        contents.forEach(content => {
            content.classList.remove('active');
        });

        document.getElementById(targetId).classList.add('active');
      });
    });
});