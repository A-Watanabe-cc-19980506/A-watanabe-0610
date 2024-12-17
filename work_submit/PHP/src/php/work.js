/*Contents_1*/
/*スクロールしてきたら要素が動くようにする*/

window.addEventListener('scroll', function(){
    const scroll = window.scrollY;  /*scrollY:Y軸(縦軸)のスクロール量:今の高さを取得*/
    const scrollFadeIn = document.querySelectorAll('.main_textbox'); /*配列に入れる*/
        
    scrollFadeIn.forEach(function(fadeIn) { /*forEach:中身を展開=取り出した中身をfadeInとする*/
        const distanceToContents = fadeIn.offsetTop; /*offsetTop:画面トップからfadeInまでの距離*/
        if(scroll > distanceToContents){ /*縦軸のscroll量がdistanceToContents(.main_textbox)を超えたらイベント発火*/
            fadeIn.classList.add('display');
        }
    });
});

/*Contents_2*/
/*ボタンを押すと表示要素が変わるようにする = 他のdivを非表示にする*/

const btn1 = document.getElementById('button_orange');
const btn2 = document.getElementById('button_grape');
const btn3 = document.getElementById('button_strawberry');

const orange = document.querySelector('.fruits_orange');
const grape = document.querySelector('.fruits_grape');
const strawberry = document.querySelector('.fruits_strawberry');

btn1.addEventListener('click', function(){
    orange.classList.remove('hidden');
    grape.classList.add('hidden');
    strawberry.classList.add('hidden');
});

btn2.addEventListener('click', function(){
    orange.classList.add('hidden');
    grape.classList.remove('hidden');
    strawberry.classList.add('hidden');
});

btn3.addEventListener('click', function(){
    orange.classList.add('hidden');
    grape.classList.add('hidden');
    strawberry.classList.remove('hidden');
});



/*ハンバーガーメニュー*/

const icon = document.getElementById('hamburger_icon');
const menu = document.querySelector('.hamburger_menu');
const mask = document.querySelector('.mask');
const link = document.querySelector('.link');

/*ハンバーガーを押したら展開する*/
icon.addEventListener('click', function () {
    menu.classList.toggle('menu_active');
    mask.classList.toggle('mask_active');
});

/*マスク部分を押したらメニューとマスクが閉じる*/
mask.addEventListener('click', function () {
    menu.classList.toggle('menu_active');
    mask.classList.toggle('mask_active');
});

/*メニューの各項目を押したらメニューとマスクが閉じる*/
link.addEventListener('click', function () {
    menu.classList.toggle('menu_active');
    mask.classList.toggle('mask_active');
});