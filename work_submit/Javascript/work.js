// フェードイン発火処理
//onloadいらない(今回はbodyの一番下に <script src="work.js"></script>を入れたいる
//よって読み込んだ時点で必要なclassタグ（ph_titleなど）がscriptよりも上にいるから自動的に発火できる)
//ただし、html内でbody前に <script src="work.js"></script>を入れた場合は読み込まれるタイミングの指定が必要だからいる
// window.onload = function(){
    document.getElementById("ph_title").classList.add("fadein")
    document.getElementById("kenkou").classList.add("fadein")
    document.getElementById("biyou").classList.add("fadein")
    document.getElementById("zouhin").classList.add("fadein")
// }
/*
  スクロールイベント発火処理
  1024px以下の場合（レスポンシブ対応処理）
  1025px以上の場合（レスポンシブ対応処理）
*/
let inner = window.innerHeight
// console.log(inner + "inner")
let scroll = window.scrollY
let Height = document.documentElement.clientHeight;
all = scroll + Height
// console.log(scroll)
// console.log(Height)
// console.log (all)
window.addEventListener('scroll' , function(){
  const text = this.document.querySelectorAll('.text_contents')
  // console.log(text[0].offsetTop + "kenko")
  // console.log(text[1].offsetTop + "biyou")
  // console.log(text[2].offsetTop + "zouhin")
  for(let i=0; i < text.length; i++ ){
    var targetTop = text[i].offsetTop
    if(this.window.matchMedia('(max-width: 1024px)').matches){
      if(inner < targetTop + this.window.scrollY){
        text[i].classList.add('text_aft')
        // console.log(this.window.scrollY + "plus")
      }
      text[i].classList.add('text_aft')
    }
    else if (this.window.matchMedia('(min-width:1025px)').matches){
      if(inner < targetTop + this.window.scrollY){
        text[i].classList.add('text_aft')
        content = targetTop + scrollY
        // console.log(content)
        // console.log(this.window.scrollY + "plus")
      }
    }
  }
})
  // window.addEventListener('scroll' , function(){
  //   const text = this.document.querySelectorAll('.text_contents')
  //    for(let i=0; i < text.length; i++ ){
  //     var targetTop = text[i].offsetTop;
  //     if (window.matchMedia('(max-width: 1024px)').matches) {
  //       if(this.window.scrollY + 10000 > targetTop){
  //         text[i].classList.add('text_aft')
  //       }
  //     } 
  //     else if (window.matchMedia('(min-width:1025px)').matches) {
  //       if(this.window.scrollY + 700 > targetTop){
  //         text[i].classList.add('text_aft')
  //       }
  //     }
  //   }
  // })
 
// 果物紹介の画像切り替え処理
  const fruits = document.querySelectorAll('.content-fruits')
  const orange = fruits[0]
  const grape = fruits[1]
  const strawberry = fruits[2]
  const select_btns = document.querySelectorAll('.select_button')
  const orange_btn = select_btns[0]
  const grape_btn = select_btns[1]
  const strawberry_btn = select_btns[2]
  /*
    オレンジ・ブドウ・ストロベリーそれぞれの切り替え処理
    containsメソッドで、showクラスがすでに付与されているか判定
    showクラスがついている場合、showクラス削除
    showクラスがついていない場合、showクラス追加
  */
    orange_btn.addEventListener('click', () => {
      if(orange.classList.contains('show')){
      grape.classList.remove('show')
      strawberry.classList.remove('show')
      }
      else{
        orange.classList.add('show')
      }
    })
    grape_btn.addEventListener('click', () => {
      if(grape.classList.contains('show')){
      orange.classList.remove('show')
      strawberry.classList.remove('show')
      }
      else{
        grape.classList.add('show')
      }
    })
    strawberry_btn.addEventListener('click', () => {
      if(strawberry.classList.contains('show')){
      orange.classList.remove('show')
      grape.classList.remove('show')
      }
      else{
        strawberry.classList.add('show')
      }
    })
// 　ハンバーガー処理
  // ハンバーガーメニュー開閉
    const navInput = document.getElementById('drawer_input')
  // ハンバーガーメニュー内のリンクタグを全部取得
    const hamburger = document.querySelectorAll('#hamburger_menu .area-nav .area-li .area')
  // forEachで回す
    hamburger.forEach( function(element) {
      // ハンバーガーメニュー内のリンクタグをクリックしたらchecked外す
        element.addEventListener('click',function(){
          navInput.checked = false
        })
    })