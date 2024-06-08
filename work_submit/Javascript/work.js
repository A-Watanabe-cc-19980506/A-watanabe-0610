//ここから果物のある生活のコード
//スクロールのイベントがあった時コードを実施
window.addEventListener("scroll", function () {
  const elements = document.querySelectorAll(".fruit_life_scroll");

  if (elements.length === 0) return;
//elm要素の一とサイズを取得　getBoundingClientRect
//elmはelementsのなかの要素1つ1つを指している。
  elements.forEach(elm => {
    const rect = elm.getBoundingClientRect();

    // 要素が画面内に完全に表示されているか
    if (rect.top >= 0 && rect.bottom <= window.innerHeight || elm.dataset.displayed === "true") {
      elm.style.opacity = "1";
      elm.style.zIndex = "1";
      // 要素が表示されたことをマーク
      //htmlのdata-displayed="false"をtrueに
      elm.dataset.displayed = "true";
    } 
  });
});

//ここから果物紹介のコード
// HTMLが完全に読み込まれた後にコードが実行するためのコードDOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
  const buttons = document.querySelectorAll('.select_button');
  const contents = document.querySelectorAll('.fruit_introduction_content');

  buttons.forEach((button, index) => {
      button.addEventListener('click', function() {
          // すべてのコンテンツを非表示にする
          contents.forEach(content => {
              content.style.display = 'none';
          });

          // [index]これによって押されたボタンに対応した順番の要素を表示
          contents[index].style.display = 'flex';
      });
  });
});

//ここからハンバーガーメニューのコード
document.addEventListener('DOMContentLoaded', function() {
  const hamburger = document.querySelector('.hamburger-menu');
  const bars = document.querySelectorAll('.hamburger-menu .bar');
  const spMenu = document.querySelector('.sp_navi_wrap');
  const mask = document.querySelector('.mask');
  const menuItems = document.querySelectorAll('.sp_navi li');

  // ハンバーガーメニューがクリックされたときの処理
  hamburger.addEventListener('click', function() {
      // activeというクラス名が変数の中の要素にあれば削除しなければ追加
      spMenu.classList.toggle('active');
      // mask要素がdisplay:blockと厳密に等しければdisplay:none;に
      //要するにハンバーガーメニューをクリックしたらnone状態のマスクをblockにして表示させる
      mask.style.display = (mask.style.display === 'block' ? 'none' : 'block');
      //for Eachループ構文、ハンバーガーメニューがクリックされた時に
      //全てのbarにdisplay:blockか問い（表示されているか）表示されていれば消し、消されていれば表示する
      bars.forEach(bar => {
          bar.style.display = (bar.style.display === 'none' ? 'block' : 'none');
      });
  });

  // メニュー項目がクリックされたときの処理
  menuItems.forEach(item => {
      item.addEventListener('click', function() {
          // メニュー部分とマスクを非表示にする
          spMenu.classList.remove('active');
          mask.style.display = 'none';
          bars.forEach(bar => {
              bar.style.display = 'block';
          });
      });
  });

  // マスクがクリックされたときの処理
  mask.addEventListener('click', function() {
    //マスクの部分がクリックされた際にactiveというクラスを削除する
    //要するにマスクの部分を消す
      spMenu.classList.remove('active');
    //thisはmuskを指す
      this.style.display = 'none';
    //下のコードでnoneにしたbarをblockにして再表示
      bars.forEach(bar => {
          bar.style.display = 'block';
      });
  });
});








