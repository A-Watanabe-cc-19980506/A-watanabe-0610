window.addEventListener("load", () => {
  const pElement = document.querySelector(".appearText");
  // ページが読み込まれたら、opacityを1にして表示する
  pElement.style.opacity = 1;
});

//スクロールした時にテキストを表示する
window.addEventListener("scroll", () => {
  const textBoxes = document.querySelectorAll(".textBoxAppear");
  textBoxes.forEach((box) => {
    const rect = box.getBoundingClientRect();
    if (rect.top < window.innerHeight - 50) {
      box.style.opacity = 1;
    }
  });
});

//スクロールした時に丸を順番に表示する
window.addEventListener("scroll", () => {
  const circles = document.querySelectorAll(".circleAppear");
  circles.forEach((cir, index) => {
    const rect2 = cir.getBoundingClientRect();

    if (rect2.top < window.innerHeight - 50) {
      setTimeout(() => {
        cir.style.opacity = 1;
      }, index * 200);
    }
  });
});

//スライダー
function showBox(boxNumber) {
  // すべてのfruitsContainerを非表示に
  document.getElementById("box1").style.display = "none";
  document.getElementById("box2").style.display = "none";
  document.getElementById("box3").style.display = "none";
  // 選択したboxのみ表示
  document.getElementById(`box${boxNumber}`).style.display = "flex";
}

// ハンバーガーメニュー開閉
document.getElementById("hamClick").addEventListener("click", function () {
  const menu = document.querySelector(".hamburgerListContainer");
  menu.classList.toggle("open");
  const mask = document.querySelector(".hamMask");
  mask.classList.toggle("open");
});
document.getElementById("maskSpace").addEventListener("click", function () {
  const menuClose = document.querySelector(".hamburgerListContainer");
  menuClose.classList.remove("open");
  const maskClose = document.querySelector(".hamMask");
  maskClose.classList.remove("open");
});
const hamItem = document.querySelectorAll(".hamListClick");
hamItem.forEach((item) => {
  item.addEventListener("click", function () {
    const hamClose = document.querySelector(".hamburgerListContainer");
    if (hamClose) hamClose.classList.remove("open");

    const hambClose = document.querySelector(".hamMask");
    if (hambClose) hambClose.classList.remove("open");
  });
});
