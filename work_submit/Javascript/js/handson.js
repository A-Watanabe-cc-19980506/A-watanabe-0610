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

// 移動したい要素を取得
const fruitsmerits = document.querySelector("#fruits_merits");

// スクロールさせる
document.querySelector(".fruits_merits").addEventListener("click", (event) => {
  event.preventDefault(); // デフォルトのリンク動作を無効化

  const fruitsmerits = document.querySelector("#fruits_merits");
  fruitsmerits.scrollIntoView({ behavior: "smooth" });
});

const fruitsintroduce = document.querySelector("#fruits_introduce");

// スクロールさせる
document
  .querySelector(".fruits_introduce")
  .addEventListener("click", (event) => {
    event.preventDefault(); // デフォルトのリンク動作を無効化

    const fruitsintroduce = document.querySelector("#fruits_introduce");
    fruitsintroduce.scrollIntoView({ behavior: "smooth" });
  });

const fruitscontact = document.querySelector("#fruits_introduce");

// スクロールさせる
document.querySelector(".fruits_contact").addEventListener("click", (event) => {
  event.preventDefault(); // デフォルトのリンク動作を無効化

  const fruitscontact = document.querySelector("#fruits_contact");
  fruitscontact.scrollIntoView({ behavior: "smooth" });
});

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
  const overlay = document.getElementById("overlay");
  const hamburger = document.querySelector(".hamburger");
  const menu = document.getElementById("menu");

  hamburger.classList.remove("active");
  menu.classList.remove("active");
  overlay.style.display = "none";
}

document.getElementById("overlay").addEventListener("click", closeMenu);
