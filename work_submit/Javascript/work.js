//スクロールイベント
let targets = document.querySelectorAll('.guide'); //アニメーションさせたい要素
window.addEventListener('scroll', () => {
  var scroll = window.scrollY; 
  //スクロール量を取得
  var windowHeight = window.innerHeight; 
  //画面の高さを取得
  for (let target of targets) { 
    //ターゲット要素がある分、アニメーション用のクラスをつける処理を繰り返す
    var targetPos = target.getBoundingClientRect().top + scroll; 
    //ターゲット要素の位置を取得
    if (scroll > targetPos - windowHeight) { 
      //スクロール量 > ターゲット要素の位置
      target.classList.add('on'); 
      //onクラスを加える
    }
  }
});

//画像切り替え
//要素を取得
let box_or=document.getElementById('box_or');
let box_gr=document.getElementById('box_gr');
let box_st=document.getElementById('box_st');
let orange=document.getElementById('orange');
let grape=document.getElementById('grape');
let strawberry=document.getElementById('strawberry');

//オレンジ以外の要素を非表示
orange.classList.remove('hidden');
strawberry.classList.add('hidden');
grape.classList.add('hidden');

//box_orをクリックするとオレンジ以外非表示
box_or.addEventListener('click',() => {
  orange.classList.remove('hidden');
  grape.classList.add('hidden');
  strawberry.classList.add('hidden');
});

//box_grをクリックするとグレープ以外非表示
box_gr.addEventListener('click',() => {
  orange.classList.add('hidden');
  grape.classList.remove('hidden');
  strawberry.classList.add('hidden');
});

//box_stをクリックするとストロベリー以外非表示
box_st.addEventListener('click',() => {
  orange.classList.add('hidden');
  grape.classList.add('hidden');
  strawberry.classList.remove('hidden');
});

//リンクを押したとき.ハンバーガーチェックボタンをONからOFFに切り替え
const humcheck = document.getElementById('humcheck');
const inner_grobal = document.querySelectorAll('.inner_grobal');

//nodelistで取得しているため、forEach使用可
//配列データに特化した繰り返し処理を簡単に実行できるメソッドforEach使用
inner_grobal.forEach((e) => {
e.addEventListener('click',() => {
  // ハンバーガーメニューのcheckedを外す
  humcheck.checked = false;
});
});