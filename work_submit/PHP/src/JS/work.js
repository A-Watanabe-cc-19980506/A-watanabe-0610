//トップ画面タイトルフェードイン
document.getElementsByClassName("top_text")[0].classList.add('top_text_after');

//果物のある生活3要素の丸背景文字フェードイン
document.getElementsByClassName("circle_title")[0].classList.add("circle_title_after1");
document.getElementsByClassName("circle_title")[1].classList.add("circle_title_after2");
document.getElementsByClassName("circle_title")[2].classList.add("circle_title_after3");

//丸背景取得フェードイン
document.getElementsByClassName("title_bg")[0].classList.add("bg_color_1");
document.getElementsByClassName("title_bg")[1].classList.add("bg_color_2");
document.getElementsByClassName("title_bg")[2].classList.add("bg_color_3");

//果物のある生活3要素説明文フェードイン
function fadein() {
    const textNum = document.getElementsByClassName("content_text").length;
    for (let i = 0; i < textNum; i++) {
        document.getElementsByClassName("content_text")[i].classList.add("content_text_after");
    }
}

//スクロールイベントリスナー
window.addEventListener('scroll', function () {
    // スクロール量を取得
    const scroll = window.scrollY;
    // 画面の高さを取得
    const windowHeight = window.innerHeight;
    // // フェードインする文章(一番上)の要素を取得
    const targetText = document.querySelector(".content_text");
    const distanceToTarget = targetText.offsetTop;
    if (scroll + windowHeight > distanceToTarget) {
        fadein();
    }
});

//ハンバーガーメニュー用　グローバルメニュー非表示
Array.from(document.getElementById("nav-content").getElementsByClassName("grobal_link"))
.forEach((link) => link.addEventListener("click", () => {
    document.getElementById("nav-input").checked = false;
}));

//ここからギャラリー選択時の動き
//紫ボタン押下イベント
document.getElementsByClassName("select_button")[1].addEventListener('click', () => {
    purpleBtnClick();
});

//赤ボタン押下イベント
document.getElementsByClassName("select_button")[2].addEventListener('click', () => {
    redBtnClick();
});

//橙色ボタン押下イベント
document.getElementsByClassName("select_button")[0].addEventListener('click', () => {
    orangeBtnClick();
});

//紫ボタン押下時
function purpleBtnClick() {
    classReset();
    document.getElementsByClassName("slider_div")[1].classList.remove("slider_div_hide");
}

//赤ボタン押下時
function redBtnClick() {
    classReset();
    document.getElementsByClassName("slider_div")[2].classList.remove("slider_div_hide");
}

//橙色ボタン押下
function orangeBtnClick() {
    classReset();
    document.getElementsByClassName("slider_div")[0].classList.remove("slider_div_hide");
}

//ボタンクリックリセット
function classReset() {
    for (let i = 0; i < 3; i++) {
        document.getElementsByClassName("slider_div")[i].classList.add("slider_div_hide");
    }
}
//ここまでギャラリー選択時の動き
