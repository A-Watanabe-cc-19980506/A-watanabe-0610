
//スクロールイベントで説明文を表示する実装

//不透明度を変更する要素を全て取得
const sugTexts = document.querySelectorAll(".sug_text")
//forEach構文で全要素に適応させる
sugTexts.forEach((sugText) => {
  window.addEventListener("scroll", () => {
    //現時点のy軸の高さを取得
    const scrollY = window.scrollY;
    //セクションタイトルの「果実のある生活」を取得
    const title1 = document.querySelector(".title_1");
    //「果実のある生活」の高さを取得
    const title1H = title1.offsetHeight;
    //スクロールして「果実のある生活」の高さを超えたら、説明文を表示
    if (scrollY >= title1H) {
      sugText.style.opacity = 1;
    };
  });
});


//ギャラリーの実装

//全てのボタンを取得
const buttons = document.querySelectorAll(".btn");
//クリックイベントに応じて処理を実行
buttons.forEach((button) =>{
  button.addEventListener("click", () =>{
    //クリックされたボタンの data-index 属性から番号を取得
    const index = button.getAttribute("data-index");
    //番号に対応するギャラリー要素を取得
    const target = document.getElementById(`gallery_${index}`);
    //対応する要素に is-active クラスが既にある場合は何もせず処理を終了
    if (target.classList.contains(".is-active")) {
      return; 
    }
    //上記に該当しない場合
    else{
      //既存の is-active クラスを削除
      const element = document.querySelector (".is-active");
      element.classList.remove("is-active");
      //クリックされたボタンに対応する要素に is-active クラスを追加
      target.classList.add("is-active");
    }
  });
});

//ハンバーガーメニューで、メニュー名がクリックされたらチェックを外す
const drawerLinks = document.getElementsByClassName("drawer-link");
const drawerLinksArray = Array.from(drawerLinks);
drawerLinksArray.forEach((drawerLink) => {
  drawerLink.addEventListener("click", () =>{
    const checkbox = document.getElementById("nav-input");
    checkbox.checked = false;
  });
});


