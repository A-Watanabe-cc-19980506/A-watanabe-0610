//スクロールイベント
let targets = document.querySelectorAll('.guide'); //アニメーションさせたい要素
window.addEventListener('scroll', ()=> {
  var scroll = window.scrollY; //スクロール量を取得
  var windowHeight = window.innerHeight; //画面の高さを取得
  for (let target of targets) { //ターゲット要素がある分、アニメーション用のクラスをつける処理を繰り返す
    var targetPos = target.getBoundingClientRect().top + scroll; //ターゲット要素の位置を取得
    if (scroll > targetPos - windowHeight) { //スクロール量 > ターゲット要素の位置
      target.classList.add('on'); //onクラスを加える
    }
  }
});
//画像切り替え
//切り替えたい要素
let box1=document.getElementById('box1');
let box2=document.getElementById('box2');
let box3=document.getElementById('box3');
let orange=document.getElementById('orange');
let grape=document.getElementById('grape');
let strawberry=document.getElementById('strawberry');
//オレンジ以外の要素を非表示

orange.classList.remove('hidden')
strawberry.classList.add('hidden')//strawberryを消す
grape.classList.add('hidden')//grapeを消す

//box1をクリックするとオレンジ以外非表示
box1.addEventListener('click',()=>{
  orange.classList.remove('hidden')
  grape.classList.add('hidden')
  strawberry.classList.add('hidden')
})
//box2をクリックするとグレープ以外非表示
box2.addEventListener('click',()=>{
  orange.classList.add('hidden')
  grape.classList.remove('hidden')
  strawberry.classList.add('hidden')
})
//box3をクリックするとストロベリー以外非表示
box3.addEventListener('click',()=>{
  orange.classList.add('hidden')
  grape.classList.add('hidden')
  strawberry.classList.remove('hidden')
});

//ハンバーガーメニューリンクを選択後閉じる

document.querySelectorAll('.inner_grobal').forEach(e=>e.addEventListener('click', ()=>document.getElementById('humclose').click()))
