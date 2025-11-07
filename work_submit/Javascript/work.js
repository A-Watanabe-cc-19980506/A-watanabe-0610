// JSwork③のスクロールで要素が表示されるところ
window.addEventListener("scroll", function () {
    const content_text = document.querySelectorAll(".content_text");
    const scroll = window.scrollY;
    if (scroll > content_text[0].offsetTop - window.innerHeight + 100) {
        content_text.forEach((entry) => {
            entry.classList.add("content_text_after");
        });
    }
});

// JSwork5 ボタンのところ

const btns = document.querySelectorAll('.select_button');
//buttonの要素取得
const sliders = document.querySelectorAll('.slider_div');
//sliderの要素取得
btns.forEach((btn, index) => {
    btn.addEventListener('click', function () {
        sliders.forEach((slider) => {
            slider.classList.add('slider_div_hide');
        });
        //ボタンに対応した画像とテキストの親要素のみ表示する
        sliders[index].classList.remove('slider_div_hide');
    });
});

//ハンバーガーのメニューが閉じる動作
const menus = document.querySelectorAll('.grobal_anchor');//メニュー要素
const input = document.getElementById('nav-input');//チェックボックス要素

menus.forEach((menu,index) =>{
    menu.addEventListener('click', function(){
        input.checked = false;
    });
});
