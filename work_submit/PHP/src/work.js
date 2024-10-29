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
const button1 = document.getElementById("button_1");
const button2 = document.getElementById("button_2");
const button3 = document.getElementById("button_3");

/*スライダー要素の定義*/
const slider1 = document.getElementById("slider_orange");
const slider2 = document.getElementById("slider_grape");
const slider3 = document.getElementById("slider_strawberry");


/* ボタンの動作指定 */
button1.addEventListener("click",function(){
    slider1.classList.remove("slider_div_hide");
    slider2.classList.add("slider_div_hide");
    slider3.classList.add("slider_div_hide");
});

button2.addEventListener("click",function(){
    slider1.classList.add("slider_div_hide");
    slider2.classList.remove("slider_div_hide");
    slider3.classList.add("slider_div_hide");
});

button3.addEventListener("click",function(){
    slider1.classList.add("slider_div_hide");
    slider2.classList.add("slider_div_hide");
    slider3.classList.remove("slider_div_hide");
});

/* ハンバーガーメニューのページ内リンクでメニューを閉じる*/
const navInput = document.getElementById('drawer_input');
const hamburger = document.querySelectorAll('.link_list li a');
const hamburgerA = Array.from(hamburger);
hamburgerA.forEach( function(element) {
    element.addEventListener('click',function(){
    // ハンバーガーメニューのcheckedを外す
    navInput.checked = false;
  });
});
