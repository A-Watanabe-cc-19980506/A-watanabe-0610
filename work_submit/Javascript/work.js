//スクロール
let scrollAnimationElm = document.querySelectorAll('.scroll-up');
let scrollAnimationFunc = function () {
    for (let i = 0; i < scrollAnimationElm.length; i++) {
        let triggerMargin = 10;
        if (window.innerHeight > scrollAnimationElm[i].getBoundingClientRect().top + 
triggerMargin) {
            scrollAnimationElm[i].classList.add('active');
        }
    }
};

window.addEventListener('scroll', scrollAnimationFunc);

//切り替えボタン
let orange_btn = document.querySelector("#orange_btn");
let grape_btn = document.querySelector("#grape_btn");
let strawberry_btn = document.querySelector("#strawberry_btn");

let orange_screen = document.querySelector("#orange_screen");
let grape_screen = document.querySelector("#grape_screen");
let strawberry_screen = document.querySelector("#strawberry_screen");

orange_btn.onclick = () => {
    orange_screen.classList.remove("hidden");
    grape_screen.classList.add ("hidden");
    strawberry_screen.classList.add ("hidden");
};

grape_btn.onclick = () => {
    orange_screen.classList.add("hidden");
    grape_screen.classList.remove ("hidden");
    strawberry_screen.classList.add ("hidden");
};

strawberry_btn.onclick = () => {
    orange_screen.classList.add("hidden");
    grape_screen.classList.add ("hidden");
    strawberry_screen.classList.remove ("hidden");
};

//ハンバーガーメニュー 
let nav = document.querySelector("#navArea");
let btn = document.querySelector(".hamburger");
let mask = document.querySelector("#mask");
let ul = document.querySelector("ul");

btn.onclick = () => {
    nav.classList.toggle("open");
};

mask.onclick = () => {
    nav.classList.toggle("open");
};

ul.onclick = () => {
    nav.classList.toggle("open");
};

