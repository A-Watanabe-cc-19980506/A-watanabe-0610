//フェードイン発火処理
window.addEventListener("load", function() {
// 写真タイトルフェードイン
  const ph_title = document.getElementById("ph-title-aft")
  ph_title.style.opacity = "0"
  ph_title.style.transition = "opacity 3s ease-in-out"
  ph_title.style.opacity = "1"
// 健康タイトルフェードイン
  const kenkou =document.getElementById("kenkou")
  kenkou.style.opacity = "0"
  kenkou.style.transition = "opacity 1s ease-in-out"
  kenkou.style.opacity = "1"
// 美容タイトルフェードイン
  const biyou =document.getElementById("biyou")
  biyou.style.opacity = "0"
  biyou.style.transition = "opacity 2s ease-in-out"
  biyou.style.opacity = "1"
// 贈品タイトルフェードイン
  const zouhin =document.getElementById("zouhin")
  zouhin.style.opacity = "0"
  zouhin.style.transition = "opacity 3s ease-in-out"
  zouhin.style.opacity = "1"
})
//スクロールイベント発火処理
window.addEventListener('scroll' , function(){
  const text = this.document.querySelectorAll('.text_contents')
  for(let i=0; i < text.length; i++ ){
    var targetTop = text[i].offsetTop;
    //スマホ(1024px以下)処理
    if (window.matchMedia('(max-width: 1024px)').matches) {
      if(this.window.scrollY + 10000 > targetTop){
        text[i].classList.add('text_aft')
      }
    } 
    //PC(1025px以上)処理
    else if (window.matchMedia('(min-width:1025px)').matches) {
      if(this.window.scrollY + 700 > targetTop){
        text[i].classList.add('text_aft')
      }
    }
  }
})
//果物紹介の画像切り替え処理
const fruits = document.querySelectorAll('.content-fruits')
const orange = fruits[0]
const grape = fruits[1]
const strawberry = fruits[2]
const select_btns = document.querySelectorAll('.select_button')
const orange_btn = select_btns[0]
const grape_btn = select_btns[1]
const strawberry_btn = select_btns[2]
orange_btn.addEventListener('click', () => {
  if(orange.classList.contains('show')){
// containsメソッドで、showクラスがすでに付与されているか判定
  grape.classList.remove('show')
  strawberry.classList.remove('show')
// showクラスがついている場合、showクラスを削除する
  }
  else{
    orange.classList.add('show')
//showクラスがついていない場合、showクラスを追加する
  }
})
grape_btn.addEventListener('click', () => {
  if(grape.classList.contains('show')){
// containsメソッドで、showクラスがすでに付与されているか判定
  orange.classList.remove('show')
  strawberry.classList.remove('show')
// showクラスがついている場合、showクラスを削除する
  }
  else{
    grape.classList.add('show')
// showクラスがついていない場合、showクラスを追加する
  }
})
strawberry_btn.addEventListener('click', () => {
  if(strawberry.classList.contains('show')){
// containsメソッドで、showクラスがすでに付与されているか判定
  orange.classList.remove('show')
  grape.classList.remove('show')
// showクラスがついている場合、showクラスを削除する
  }
  else{
    strawberry.classList.add('show')
// showクラスがついていない場合、showクラスを追加する
  }
})
//ハンバーガー処理
// ハンバーガーメニューを開閉する<input id="nav-input" type="checkbox" class="nav-unshown">を取得（ここがcheckedになるとハンバーガーメニューが開く）
const navInput = document.getElementById('drawer_input')
// ハンバーガーメニューの中、リンクタグを全部取得
const hamburger = document.querySelectorAll('#hamburger_menu .area-nav .area-li .area')
// // 返り値は Array ではなく NodeListなので、配列にする（多分しなくてもいいforEach() メソッドを使うので）
// const hamburgerA = hamburger;
// forEachで回す
hamburger.forEach( function(element) {
  // ハンバーガーメニュー内のリンクタグをクリックしたら
  element.addEventListener('click',function(){
    // ハンバーガーメニューのcheckedを外す
    navInput.checked = false
  })
})