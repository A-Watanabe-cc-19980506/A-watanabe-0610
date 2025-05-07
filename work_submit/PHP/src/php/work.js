//要素取得
const content = document.getElementsByClassName('circle')
const logo = document.getElementsByClassName('logo_bg')
const fadein_t = document.getElementById('fadeIn_text')
const button = document.getElementsByClassName('button')
const slide = document.getElementsByClassName('slide')
let input_check = document.getElementById('nav_input')
const anker = document.getElementsByClassName('tab_t')
//フェードインテキストにCSSを付与
fadein_t.classList.add('fadeIn_text')
//初期値
function initial() {
    //初期状態で要素を透明にする
    fadein_t.style.opacity = "0";
    //フェードインのアニメーションを設定
    fadein_t.style.transition = "opacity 1s ease-in-out"
    for (var i = 0; i < content.length; i++) {
        content[i].style.opacity = "0";
        if (i == 0) {
            content[0].style.transition = "opacity 1s ease-in-out"
        }
        if (i == 1) {
            content[1].style.transition = "opacity 3s ease-in-out"
        }
        if (i == 2) {
            content[2].style.transition = "opacity 5s ease-in-out"
        }
    }
    for (var i = 0; i < logo.length; i++) {
        logo[i].style.opacity = "0";
        if (i == 0) {
            logo[0].style.backgroundColor = "rgb(255, 128, 82)"
            logo[0].style.transition = 'opacity 1s ease-in-out'
        }
        if (i == 1) {
            logo[1].style.backgroundColor = "rgb(224, 192, 192)"
            logo[1].style.transition = 'opacity 3s ease-in-out'
        }
        if (i == 2) {
            logo[2].style.backgroundColor = "rgb(213, 234, 216)"
            logo[2].style.transition = 'opacity 5s ease-in-out'
        }
    }
}

initial();
//ページが読み込まれたらアニメーション開始
window.addEventListener("load", function () {
    fadein_t.style.opacity = "1";
    for (var i = 0; i < content.length; i++) {
        content[i].style.opacity = "1";
    }
    for (var i = 0; i < logo.length; i++) {
        logo[i].style.opacity = "1";
    }
});
//ギャラリーセレクト
button[0].addEventListener('click', function () {
    slide[0].classList.remove("slider_div_hide")
    slide[1].classList.add('slider_div_hide')
    slide[2].classList.add('slider_div_hide')
});
button[1].addEventListener('click', function () {
    slide[1].classList.remove("slider_div_hide")
    slide[0].classList.add('slider_div_hide')
    slide[2].classList.add('slider_div_hide')
});

button[2].addEventListener('click', function () {
    slide[2].classList.remove("slider_div_hide")
    slide[1].classList.add('slider_div_hide')
    slide[0].classList.add('slider_div_hide')
});
//リンクへ遷移するとハンバーガーメニューを閉じる
for (var i = 0; i < anker.length; i++) {
    anker[i].addEventListener('click', function () {
        input_check.checked = false;
    });
}
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        location.reload();
    }
    if (performance.getEntriesByType("navigation")[0].type === "reload") {
        fetch("clear_session.php", { method: "POST" });
    }
});