const fade = document.querySelector('.title_1');

const fadeKeyframes = {
    opacity: [0, 1],
}
const fadeOptions = {
    duration: 3000,
    easing: 'ease',
    fill: 'forwards',
}

fade.animate(fadeKeyframes, fadeOptions);

const circle = document.querySelector('.life_1_box');

const circleKeyframes = {
    opacity: [0, 1],
}
const circleOptions = {
    duration: 1000,
    easing: 'ease',
    fill: 'forwards',
}

circle.animate(circleKeyframes, circleOptions);

const circlemin = document.querySelector('.life_7_box');

const circleminKeyframes = {
    opacity: [0, 1],
}
const circleminOptions = {
    duration: 2000,
    easing: 'ease',
    fill: 'forwards',
}

circlemin.animate(circleminKeyframes, circleminOptions);

const circleminbox = document.querySelector('.life_14_box');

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
//allはこの要素を全部探す//
//二文字目はこの名前を動かず//
const scrollTrigger = document.querySelectorAll('.scroll-trigger'); 
//!は動かないときの指示//
let hasScrolled = false; 
window.addEventListener('scroll',() => {
    if(!hasScrolled){
        scrollTrigger.forEach(el=>el.classList.add
            ('fade-in-active'));
            hasScrolled=true;
    }
});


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