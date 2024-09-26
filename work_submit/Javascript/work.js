/*content_1のスクロールアニメーション */
window.addEventListener("scroll", function(){
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
 
    const texts = document.querySelectorAll('.content_text');

    texts.forEach(function(content_text) {
        const distanceToText = content_text.offsetTop;

        if(scroll + windowHeight > distanceToText) {
        content_text.classList.add('content_text_active');
        }
    });
});


/* スライダーの切り替えボタン動作 */
/* ボタン要素の取得*/
const button1 =  document.getElementById("button_1");
const button2 =  document.getElementById("button_2");
const button3 =  document.getElementById("button_3");

/*スライダー要素の定義*/
const srider1 =  document.getElementById("slider_orange");
const srider2 =  document.getElementById("slider_grape");
const srider3 =  document.getElementById("slider_strawberry");


/* ボタンの動作指定 */
button1.addEventListener("click",function(){
    srider1.classList.remove("slider_div_hide")
    srider2.classList.add("slider_div_hide")
    srider3.classList.add("slider_div_hide")
});

button2.addEventListener("click",function(){
    srider1.classList.add("slider_div_hide")
    srider2.classList.remove("slider_div_hide")
    srider3.classList.add("slider_div_hide")
});

button3.addEventListener("click",function(){
    srider1.classList.add("slider_div_hide")
    srider2.classList.add("slider_div_hide")
    srider3.classList.remove("slider_div_hide")
});

/* ハンバーガーメニューのページ内リンクでメニューを閉じる*/
const navInput = document.getElementById('drawer_input')
undefined
const hamburger = document.querySelectorAll('.link_list li a')
undefined
const hamburgerA = Array.from(hamburger)
undefined
hamburgerA.forEach( function(element) {
    element.addEventListener('click',function(){
    // ハンバーガーメニューのcheckedを外す
    navInput.checked = false
  })
})