const targetDivs = document.getElementsByClassName('lwf_content');
window.addEventListener('scroll', () => {
    const targetDivPos = targetDivs[0].offsetTop;
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    if (scroll > targetDivPos - windowHeight + windowHeight / 10 && scroll<800) {
        for (let i = 0; i < targetDivs.length; i++) {
            targetDivs[i].classList.add('_after');
            targetDivs[i].style.opacity = 1;
        }
    }
}, false);


const targetCircleOrange = document.getElementById('orange_button');
const targetCircleGrape = document.getElementById('grape_button');
const targetCircleStrawberry = document.getElementById('strawberry_button');
const targetOrangeDiv = document.getElementById('orange_div');
const targetGrapeDiv = document.getElementById('grape_div');
const targetStrawberryDiv = document.getElementById('starwberry_div');

const changeAnime1 = (text) => {
    targetOrangeDiv.classList.add(text);
    targetGrapeDiv.classList.remove(text);
    targetStrawberryDiv.classList.remove(text);
};

const changeAnime2 = (text) => {
    targetOrangeDiv.classList.remove(text);
    targetGrapeDiv.classList.add(text);
    targetStrawberryDiv.classList.remove(text);
};

const changeAnime3 = (text) => {
    targetOrangeDiv.classList.remove(text);
    targetGrapeDiv.classList.remove(text);
    targetCircleStrawberry.classList.add(text);
};

targetCircleOrange.addEventListener('click', () => {
    changeAnime1('float');
}, false);

targetCircleGrape.addEventListener('click', () => {
    changeAnime2('float');
}, false);

targetCircleStrawberry.addEventListener('click', () => {
    changeAnime3('float');
}, false);

document.addEventListener('DOMContentLoaded', function () {

    const hamburger = document.getElementById('hamburger_button');
    const headNav = document.getElementById('js-nav');
    const overlay = document.getElementById('js-overlay');

    hamburger.addEventListener('click', () => {
        if (hamburger.classList.contains("_active")) {
            hamburger.classList.remove('_active');
            headNav.classList.remove('_active');
            overlay.classList.remove('overlay_active');
        } else {
            hamburger.classList.add('_active');
            headNav.classList.add('_active');
            overlay.classList.add('overlay_active');
        };
    });

    headNav.addEventListener('click', () => {
        hamburger.classList.remove('_active');
        headNav.classList.remove('_active');
        overlay.classList.remove('overlay_active');
    });
    overlay.addEventListener('click', () => {
        hamburger.classList.remove('_active');
        headNav.classList.remove('_active');
        overlay.classList.remove('overlay_active');
    });
});

