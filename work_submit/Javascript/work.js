/*Contents 1*/
/*スクロールしてきたら要素が動くようにする*/

window.addEventListener('scroll', function(){
    const scroll = window.scrollY; /*scrollY:Y軸(縦軸)のスクロール量:今の高さを取得*/
    const windowHeight = window.innerHeight; /*innerHeight:画面の高さ*/
    const scrollFadeIn = document.querySelectorAll('.main_textbox'); /*配列に入れる*/
    
    scrollFadeIn.forEach(function(fadeIn) { /*forEach:中身を展開=取り出した中身をfadeInとする*/
        const distanceToContents = fadeIn.offsetTop; /*offsetTop:画面トップからfadeInまでの距離*/
        if(scroll + windowHeight > distanceToContents){
            fadeIn.classList.add('display'); /*スクロール量+画面の高さがdistanceToContentsの値を超えたときにfadeInに.displayを追加する*/
        }
    });
});


/*Contents 2*/
/*ボタンを押すと表示要素が変わるようにする = 他のdivを非表示にする*/

const btn1 = document.getElementById('button_1');
const btn2 = document.getElementById('button_2');
const btn3 = document.getElementById('button_3');

const orange = document.querySelector('.fruits_orange');
const grape = document.querySelector('.fruits_grape');
const strawberry = document.querySelector('.fruits_strawberry');

btn1.addEventListener('click', function(){
    orange.classList.remove('hidden');
    grape.classList.add('hidden');
    strawberry.classList.add('hidden');
    console.log('bnt1をクリックしました');
});

btn2.addEventListener('click', function(){
    orange.classList.add('hidden');
    grape.classList.remove('hidden');
    strawberry.classList.add('hidden');
    console.log('bnt2をクリックしました');
});

btn3.addEventListener('click', function(){
    orange.classList.add('hidden');
    grape.classList.add('hidden');
    strawberry.classList.remove('hidden');
    console.log('bnt3をクリックしました');
});
