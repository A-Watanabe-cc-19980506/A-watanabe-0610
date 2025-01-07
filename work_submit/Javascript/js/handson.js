// ボタンとメッセージを取得(grapeButton押したとき)
const grapebutton = document.querySelector("#grapeButton");
const strawberrybutton = document.querySelector("#strawberryButton");
const orangebutton = document.querySelector("#orangeButton");
const strawberry = document.querySelector("#showStrawberry");
const orange = document.querySelector("#showOrange");
const grape = document.querySelector("#showGrape");

// ボタンにクリックイベントを追加
grapebutton.addEventListener("click", () => {
  // メッセージを表示
  grape.style.display = "";
  strawberry.style.display = "none";
  orange.style.display = "none";
});

strawberrybutton.addEventListener("click", () => {
  // メッセージを表示
  grape.style.display = "none";
  strawberry.style.display = "";
  orange.style.display = "none";
});

orangebutton.addEventListener("click", () => {
  // メッセージを表示
  grape.style.display = "none";
  strawberry.style.display = "none";
  orange.style.display = "";
});

// "果物紹介"リンクをクリックしたときの処理
document.getElementById("link_fruits_introduce").addEventListener("click", function(e) {
  // デフォルトのリンク動作（ページ遷移）を無効化
  e.preventDefault();

  const targetElement = document.getElementById("fruits_introduce"); // ターゲット要素（<h2 id="fruits_introduce">）
  const headerHeight = document.querySelector('.fruits_header').offsetHeight; // ヘッダーの高さを取得

  // スクロール位置を調整してスムーズにスクロール
  window.scrollTo({
      top: targetElement.offsetTop - headerHeight - 50, // ヘッダーの高さ + 50px上にスクロール
  });
});

document.getElementById("link_fruits_merits").addEventListener("click", function(e) {
  // デフォルトのリンク動作（ページ遷移）を無効化
  e.preventDefault();

  const targetElement = document.getElementById("fruits_merits"); // ターゲット要素（<h2 id="fruits_introduce">）
  const headerHeight = document.querySelector('.fruits_header').offsetHeight; // ヘッダーの高さを取得

  // スクロール位置を調整してスムーズにスクロール
  window.scrollTo({
      top: targetElement.offsetTop - headerHeight - 50, // ヘッダーの高さ + 50px上にスクロール
  });
});

// スクロールさせる
document.addEventListener("scroll", () => {
  const targets = document.querySelectorAll(".fruits_merit_dtl"); // クラスを持つ全要素を取得
  const windowHeight = window.innerHeight;

  targets.forEach((target) => {
    const targetPosition = target.getBoundingClientRect().top;

    // 要素が画面内に入ったらクラスを追加
    if (targetPosition < windowHeight) {
      target.classList.add("text_float");
    }
  });
});

function toggleMenu() {
  const hamburger = document.querySelector(".hamburger");
  const menu = document.getElementById("menu");
  const overlay = document.getElementById("overlay");

  hamburger.classList.toggle("active");
  menu.classList.toggle("active");
  overlay.style.display = "block";
}

function closeMenu() { 
  const hamburger = document.querySelector(".hamburger");
  const menu = document.getElementById("menu");
  const overlay = document.getElementById("overlay");
  

  hamburger.classList.toggle("active");
  menu.classList.toggle("active");
  overlay.style.display = "none";
}

document.getElementById("overlay").addEventListener("click", closeMenu);
document.getElementById("menu").addEventListener("click", closeMenu);

