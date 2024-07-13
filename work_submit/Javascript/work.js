window.addEventListener('scroll' , function(){
  const text = this.document.querySelectorAll('.text_contents');
  for(let i=0; i < text.length; i++ ){
    var targetTop = text[i].offsetTop;
    if (window.matchMedia('(max-width: 1024px)').matches) {
      if(this.window.scrollY + 10000 > targetTop){
        text[i].classList.add('text_aft');
      }
      //スマホ(1024px以下)処理
    } 
    else if (window.matchMedia('(min-width:1025px)').matches) {
      if(this.window.scrollY + 700 > targetTop){
        text[i].classList.add('text_aft');
      }
      //PC(1025px以上)処理
    }
    // if(this.window.scrollY + 0000> targetTop){
    //   text[i].classList.add('text_aft');
    // }
  }
});

window.addEventListener("load", function(){
  const fruits = document.querySelectorAll('.content-fruits');
  console.log(fruits);
  const orange = fruits[0];
  const grape = fruits[1];
  const strawberry = fruits[2];
  
  const select_btns = document.querySelectorAll('.select_button');
  console.log(select_btns);
  const orange_btn = select_btns[0];
  const grape_btn = select_btns[1];
  const strawberry_btn = select_btns[2];

  select_btns.forEach(function(select){

    orange_btn.addEventListener('click', () => {
      if(orange.classList.contains('show')){
    // containsメソッドで、showクラスがすでに付与されているか判定
      grape.classList.remove('show');
      strawberry.classList.remove('show');
    // showクラスがついている場合、showクラスを削除する
      }
      else{
        orange.classList.add('show');
    // showクラスがついていない場合、showクラスを追加する
      }
    });
    
    grape_btn.addEventListener('click', () => {
      if(grape.classList.contains('show')){
    // containsメソッドで、showクラスがすでに付与されているか判定
      orange.classList.remove('show');
      strawberry.classList.remove('show');
    // showクラスがついている場合、showクラスを削除する
      }
      else{
        grape.classList.add('show');
    // showクラスがついていない場合、showクラスを追加する
      }
    });

    strawberry_btn.addEventListener('click', () => {
      if(strawberry.classList.contains('show')){
    // containsメソッドで、showクラスがすでに付与されているか判定
      orange.classList.remove('show');
      grape.classList.remove('show');
    // showクラスがついている場合、showクラスを削除する
      }
      else{
        strawberry.classList.add('show');
    // showクラスがついていない場合、showクラスを追加する
      }
    });
  });
});

// ハンバーガーメニュー
// window.onload = function () {
//   //  読み込みが完了したら実行したい処理を記述
//   const btn = document.querySelector('#drawer_open')
//   const menu = document.getElementById('#hamburger_menu')
//   btn.addEventListener('click',function(){
//     console.log('ok!');
//     btn.classList.toggle('active');
//     menu.classList.toggle('active');
//   });
// };

// ハンバーガーメニューを開閉する<input id="nav-input" type="checkbox" class="nav-unshown">を取得（ここがcheckedになるとハンバーガーメニューが開く）
const navInput = document.getElementById('drawer_input')

// ハンバーガーメニューの中、リンクタグを全部取得
const hamburger = document.querySelectorAll('#hamburger_menu .area-nav .area-li .area')
console.log(hamburger);

// 返り値は Array ではなく NodeListなので、配列にする（多分しなくてもいいforEach() メソッドを使うので）
const hamburgerA = hamburger;

// forEachで回す
hamburgerA.forEach( function(element) {
  // ハンバーガーメニュー内のリンクタグをクリックしたら
  element.addEventListener('click',function(){
    // ハンバーガーメニューのcheckedを外す
    navInput.checked = false
  })
})