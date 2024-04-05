const targetDiv1=document.getElementById('content_fadein_1');
const targetDiv2=document.getElementById('content_fadein_2');
const targetDiv3=document.getElementById('content_fadein_3');

const fadeAnime1 = (text) => {
    targetDiv1.classList.add(text);
}

const fadeAnime2 = (text) => {
    targetDiv2.classList.add(text);
}

const fadeAnime3 = (text) => {
    targetDiv3.classList.add(text);
}

window.addEventListener('scroll',() => {
    fadeAnime1('_after');
    targetDiv1.style.opacity=1;
},false)

window.addEventListener('scroll',() => {
    fadeAnime2('_after');
    targetDiv2.style.opacity=1;
},false)

window.addEventListener('scroll',() => {
    fadeAnime3('_after');
    targetDiv3.style.opacity=1;
},false)

const targetCircleOrange = document.getElementById('orange_button');
const targetCircleGrape = document.getElementById('grape_button');
const targetCircleStrawberry = document.getElementById('strawberry_button');
const targetOrangeDiv =document.getElementById('orange_div');
const targetGrapeDiv = document.getElementById('grape_div');
const targetStrawberryDiv = document.getElementById('starwberry_div');

const changeAnime1 = (text) => {
    targetOrangeDiv.classList.add(text);
    targetGrapeDiv.classList.remove(text);
    targetStrawberryDiv.classList.remove(text);
}

const changeAnime2 =(text) => {
    targetOrangeDiv.classList.remove(text);
    targetGrapeDiv.classList.add(text);
    targetStrawberryDiv.classList.remove(text);
}

const changeAnime3 =(text) => {
    targetOrangeDiv.classList.remove(text);
    targetGrapeDiv.classList.remove(text);
    targetCircleStrawberry.classList.add(text);
}

targetCircleOrange.addEventListener('click',() => {
    changeAnime1('float');
},false);

targetCircleGrape.addEventListener('click',() => {
    changeAnime2('float');
},false);

targetCircleStrawberry.addEventListener('click',() => {
    changeAnime3('float');
},false);

document.addEventListener('DOMContentLoaded',function(){

    const hanburger =document.getElementById('hanburger_button');
    const headNav = document.getElementById('js-nav');
    const overlay =document.getElementById('js-overlay');

    hanburger.addEventListener('click',() => {
        if(hanburger.classList.contains("_active")){
            hanburger.classList.remove('_active');
            headNav.classList.remove('_active');
            overlay.classList.remove('overlay_active');
        }else{
            hanburger.classList.add('_active');
            headNav.classList.add('_active');
            overlay.classList.add('overlay_active');
        }
    });

    headNav.addEventListener('click',() => {
        hanburger.classList.remove('_active');
        headNav.classList.remove('_active');
        overlay.classList.remove('overlay_active');
    })
    overlay.addEventListener('click',() => {
        hanburger.classList.remove('_active');
        headNav.classList.remove('_active');
        overlay.classList.remove('overlay_active');
    })
});

