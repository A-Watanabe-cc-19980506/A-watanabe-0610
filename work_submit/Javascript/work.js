// const load_effect = () => {
//   const elemant = document.getElementById("appearText");
//   if (!elemant) return;

//   for (var i = 0; i < elemant.length; i++) {
//     elemant[1].classList.add("is-show");
//   }
// };
// setTimeout(load_effect, 600);
window.addEventListener("load", () => {
  const pElement = document.querySelector(".appearText");
  // ページが読み込まれたら、opacityを1にして表示する
  pElement.style.opacity = 1;
});

window.addEventListener("scroll", () => {
  const textBoxes = document.querySelectorAll(".textBoxAppear");
  textBoxes.forEach((box) => {
    const rect = box.getBoundingClientRect();
    if (rect.top < window.innerHeight - 50) {
      box.style.opacity = 1;
    }
  });
});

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

// ボタンをクリックするとその他のやつが非表示になる
// ボタンをクリックするとそのやつが表示になる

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
  console.log("ok");
  const menu = document.querySelector(".hamburgerListContainer");
  menu.classList.toggle("open");
  const mask = document.querySelector(".hamMask");
  mask.classList.toggle("open");
});
document.getElementById("maskSpace").addEventListener("click", function () {
  console.log("ok");
  const menuClose = document.querySelector(".hamburgerListContainer");
  menuClose.classList.remove("open");
  const maskClose = document.querySelector(".hamMask");
  maskClose.classList.remove("open");
});
const hamItem = document.querySelectorAll(".hamListClick");
hamItem.forEach((item) => {
  item.addEventListener("click", function () {
    console.log("ok");
    const hamClose = document.querySelector(".hamburgerListContainer");
    if (hamClose) hamClose.classList.remove("open");

    const hambClose = document.querySelector(".hamMask");
    if (hambClose) hambClose.classList.remove("open");
  });
});

// {
//   const hBtn = document.querySelector(".hamJs");
//   console.log(hBtn);
//   const hamList = document.querySelector(".hamListJs");
//   console.log(hamList);

//   hBtn.addEventListener("click", function () {
//     if (hamList.classList.contains("open")) {
//       hamList.classList.remove("open");
//       console.log("close");
//     } else {
//       hamList.classList.add("open");
//       console.log("open");
//     }
//   });
// }

// function hamMenu() {
//   const hamLink = document.getElementById("hamburgerListContainer");
//   hamLink.classList.toggle("show");
// }

// const changeVisibility = () => {
//   const ele = document.getElementById("btn1");
//   if (ele.style.visibility === "hidden") {
//     ele.style.visibility = "visible";
//   } else {
//     ele.style.visibility = "hidden";
//   }
// };

// window.addEventListener("scroll", function () {      // 下からフェードインしてくる
//   const scroll = window.scrollY;
//   const windowHeight = window.innerHeight;
//   const boxes = document.querySelectorAll(".textBox");

//   boxes.forEach(function (box) {
//     const distanceToBox = box.offsetTop;

//     if (scroll + windowHeight > distanceToBox) {
//       box.classList.add("is-active");
//     }
//   });
// });
