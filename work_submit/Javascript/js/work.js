let targets = document.querySelectorAll('.syokai_content');
// 文字が浮くやつ
window.addEventListener(('scroll'),function() {
    //情報取得するやつ
    var scroll = window.scrollY;
    var windowHeight = window.innerHeight;
    for(let target of targets){
        var targetPos = target.getBoundingClientRect().top + scroll;
        if (scroll > targetPos - windowHeight) { //スクロール量 > ターゲット要素の位置
        target.classList.add('is_animated');//is-animatedクラスを加える
        }
    }
});
//ボタン押して切り替えるやつ
let buttonA = document.getElementsById('button_select_orange');
let buttonB = document.getElementsById('button_select_grape');
let buttonC = document.getElementsById('button_select_strawberry');

let fruitA = document.querySelector('.fruit_orange');
let fruitB = document.querySelector('.fruit_grape');
let fruitC = document.querySelector('.fruit_strawberry');

fruitA.classList.add('active');

buttonA.addEventListener(('click'),function(){
    fruitA.classList.add('active');
    fruitB.classList.remove('active');
    fruitC.classList.remove('active');
});
buttonB.addEventListener(('click'),function(){
    fruitA.classList.remove('active');
    fruitB.classList.add('active');
    fruitC.classList.remove('active');
});
buttonC.addEventListener(('click'),function(){
    fruitA.classList.remove('active');
    fruitB.classList.remove('active');
    fruitC.classList.add('active');
});