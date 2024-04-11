//ウィンドウのスクロールイベントをリスニングし、.explain_inner要素の表示を制限する
//発火位置要素
const objectKenko = document.getElementsByClassName('explain_inner')[0];
//ターゲット要素
const targetKenko = document.getElementsByClassName('explain_inner')[0];
const targetBiyo = document.getElementsByClassName('explain_inner')[1];
const targetZohin = document.getElementsByClassName('explain_inner')[2];
//スクロールイベント
window.addEventListener('scroll', () => {
    // ブラウザの高さ取得
    const windowHeight = window.innerHeight;
    // ブラウザのY座標の最上を取得
    const screenY = window.screenTop;
    //要素の上端がブラウザの表示領域の上端に来た時に０になります
    const objectRect = objectKenko.getBoundingClientRect().top;
    //条件　ブラウザの高さから要素上端が上から近づいた時、下から近づいた時はY座標を過ぎた時
    if ((windowHeight >= objectRect) && (screenY <= objectRect)) {
        //表示クラス追加
        targetKenko.classList.add('show');
        targetBiyo.classList.add('show');
        targetZohin.classList.add('show');
    } else {
    }
});


// ボタン要素を取得
const select1 = document.querySelector('.select_1');
const select2 = document.querySelector('.select_2');
const select3 = document.querySelector('.select_3');
//各フルーツ要素を取得
const orange = document.querySelector('#orange');
const grape = document.querySelector('#grape');
const strawberry = document.querySelector('#strawberry');

const classNameHide = 'slider_div_hide'
// select1がクリックされたときの処理
select1.addEventListener('click', () => {
    // orangeを表示し、他の要素を非表示にする
    orange.classList.remove(classNameHide)

    grape.classList.add(classNameHide)
    strawberry.classList.add(classNameHide)
});
// select2がクリックされたときの処理
select2.addEventListener('click', () => {
    // grapeを表示し、他の要素を非表示にする
    grape.classList.remove(classNameHide)

    orange.classList.add(classNameHide)
    strawberry.classList.add(classNameHide)
});
// select3がクリックされたときの処理
select3.addEventListener('click', () => {
    // strawberryを表示し、他の要素を非表示にする
    strawberry.classList.remove(classNameHide)

    orange.classList.add(classNameHide)
    grape.classList.add(classNameHide)
});

const checkbox = document.querySelector('#nav-input');
const navContents = document.querySelectorAll('.link_contact');
//ナビゲーションコンテンツがクリックされたときに、関連するチェックボックスの状態を非チェックに変更する
for (let i = 0; i < navContents.length; i++) {
    navContents[i].addEventListener('click', () => {
        // チェックボックスの状態を変更する
        checkbox.checked = false
    })
};