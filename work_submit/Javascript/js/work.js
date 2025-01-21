let targets = document.querySelectorAll('.syokai_content');
// 文字が浮くやつ
window.addEventListener(('scroll'),function() {
    //情報取得するやつ
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    for(const target of targets){
        const targetPos = target.getBoundingClientRect().top + scroll;
        if (scroll >= targetPos - windowHeight) { //スクロール量 > ターゲット要素の位置
        target.classList.add('is_animated');//is-animatedクラスを加える
        }
    }
});
//ボタン押して切り替えるやつ
let buttonOrange = document.getElementById('button_orange');
let buttonGrape = document.getElementById('button_grape');
let buttonStrawberry = document.getElementById('button_strawberry');

let fruitOrange = document.querySelector('.fruit_orange');
let fruitGrape = document.querySelector('.fruit_grape');
let fruitStrawberry = document.querySelector('.fruit_strawberry');


buttonOrange.addEventListener(('click'),function(){
    fruitOrange.classList.remove("hidden");
    fruitGrape.classList.add("hidden");
    fruitStrawberry.classList.add("hidden");
});
buttonOrange.addEventListener(('click'),function(){ 
    fruitOrange.classList.add("hidden");
    fruitGrape.classList.remove("hidden");
    fruitStrawberry.classList.add("hidden");
});
buttonStrawberry.addEventListener(('click'),function(){
    fruitOrange.classList.add("hidden");
    fruitGrape.classList.add("hidden");
    fruitStrawberry.classList.remove("hidden");
});

