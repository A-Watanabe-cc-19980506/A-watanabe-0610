let targets = document.querySelectorAll('.syokai_content');
// 文字が浮くやつ
window.addEventListener(('scroll'),function() {
    //情報取得するやつ
    var scroll = window.scrollY;
    var windowHeight = window.innerHeight;
    for(let target of targets){
        var targetPos = target.getBoundingClientRect().top + scroll;
        if (scroll >= targetPos - windowHeight) { //スクロール量 > ターゲット要素の位置
        target.classList.add('is_animated');//is-animatedクラスを加える
        }
    }
});
//ボタン押して切り替えるやつ
let buttonA = document.getElementById('button_orange');
let buttonB = document.getElementById('button_grape');
let buttonC = document.getElementById('button_strawberry');

let fruitA = document.querySelector('.fruit_orange');
let fruitB = document.querySelector('.fruit_grape');
let fruitC = document.querySelector('.fruit_strawberry');

fruitA.classList.remove("hidden");
fruitB.classList.add("hidden");
fruitC.classList.add("hidden");

buttonA.addEventListener(('click'),function(){
    fruitA.classList.remove("hidden");
    fruitB.classList.add("hidden");
    fruitC.classList.add("hidden");
});
buttonB.addEventListener(('click'),function(){ 
    fruitA.classList.add("hidden");
    fruitB.classList.remove("hidden");
    fruitC.classList.add("hidden");
});
buttonC.addEventListener(('click'),function(){
    fruitA.classList.add("hidden");
    fruitB.classList.add("hidden");
    fruitC.classList.remove("hidden");
});

