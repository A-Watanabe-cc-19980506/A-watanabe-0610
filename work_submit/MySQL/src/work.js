//果物のある生活
//タイトル
//要素を取得
const textFadeIn0 = document.getElementsByClassName("fadeIn")[0];
const textFadeIn2 = document.getElementsByClassName("fadeIn")[2];
const textFadeIn4 = document.getElementsByClassName("fadeIn")[4];
// 初期状態で要素を透明にする
textFadeIn0.style.opacity = "0";
textFadeIn2.style.opacity = "0";
textFadeIn4.style.opacity = "0";
// フェードインのアニメーションを設定
textFadeIn0.style.transition = "opacity 0.5s ease-in";
textFadeIn2.style.transition = "opacity 1s ease-in";
textFadeIn4.style.transition = "opacity 2s ease-in";
// ページが読み込まれたときにフェードイン
window.addEventListener("load", function () {
    textFadeIn0.style.opacity = "1";
});
window.addEventListener("load", function () {
    textFadeIn2.style.opacity = "1";
});
window.addEventListener("load", function () {
    textFadeIn4.style.opacity = "1";
});
//本文
//要素を取得
const textFadeIn1 = document.getElementsByClassName("fadeIn")[1];
const textFadeIn3 = document.getElementsByClassName("fadeIn")[3];
const textFadeIn5 = document.getElementsByClassName("fadeIn")[5];
// 初期状態で要素を透明にする
textFadeIn1.style.opacity = "0";
textFadeIn3.style.opacity = "0";
textFadeIn5.style.opacity = "0";
// フェードインのアニメーションを設定
textFadeIn1.style.transition = "opacity 2s ease-in";
textFadeIn3.style.transition = "opacity 2s ease-in";
textFadeIn5.style.transition = "opacity 2s ease-in";
// ページがスクロールされたときにフェードイン
window.addEventListener("scroll", function () {
    textFadeIn1.style.opacity = "1";
});
window.addEventListener("scroll", function () {
    textFadeIn3.style.opacity = "1";
});
window.addEventListener("scroll", function () {
    textFadeIn5.style.opacity = "1";
});

//果物紹介
//各ボタンをクリックを取得
const btnClick0 = document.getElementsByClassName("btn-format")[0];
const btnClick1 = document.getElementsByClassName("btn-format")[1];
const btnClick2 = document.getElementsByClassName("btn-format")[2];
//各紹介文を取得
const introduction0 = document.getElementsByClassName("introduction")[0];
const introduction1 = document.getElementsByClassName("introduction")[1];
const introduction2 = document.getElementsByClassName("introduction")[2];
//オレンジボタンをクリック
btnClick0.addEventListener("click", () => {
    introduction0.classList.remove("display-none");
});
btnClick0.addEventListener("click", () => {
    introduction1.classList.add("display-none");
});
btnClick0.addEventListener("click", () => {
    introduction2.classList.add("display-none");
});
//ブドウボタンをクリック
btnClick1.addEventListener("click", () => {
    introduction1.classList.remove("display-none");
});
btnClick1.addEventListener("click", () => {
    introduction0.classList.add("display-none");
});
btnClick1.addEventListener("click", () => {
    introduction2.classList.add("display-none");
});
//イチゴボタンをクリック
btnClick2.addEventListener("click", () => {
    introduction2.classList.remove("display-none");
});
btnClick2.addEventListener("click", () => {
    introduction0.classList.add("display-none");
});
btnClick2.addEventListener("click", () => {
    introduction1.classList.add("display-none");
});

//ハンバーガーメニューオープン
//オープンボタンの要素取得
const openBtn = document.getElementsByClassName("menu-open")[0];
//header-divを取得
const headerDiv = document.getElementsByClassName("header-div")[0];
//マスク要素取得
const closeMenu = document.getElementsByClassName("menu-close")[0];
//リンク要素を取得
const closeBtn = document.getElementById("close");
//スライドアニメーションを追加
headerDiv.style.transition = "0.5s ease";
//クリックでメニューオープン
openBtn.addEventListener("click", () => {
    headerDiv.classList.toggle("header-div-open");
});
openBtn.addEventListener("click", () => {
    closeMenu.classList.toggle("checkbox-open");
});
//リンククリックでメニュークローズ
closeBtn.addEventListener("click", () => {
    headerDiv.classList.remove("header-div-open");
})
closeBtn.addEventListener("click", () => {
    closeMenu.classList.remove("checkbox-open");
})