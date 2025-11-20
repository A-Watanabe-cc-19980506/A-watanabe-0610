//スクロールで要素が表示された時の処理を定義
function showElements(entries, observer) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('explain_opacity_after');
      observer.unobserve(entry.target);
    }
  });
}

// Intersection Observerの設定と監視の開始
const observer = new IntersectionObserver(showElements);
const opacityItems = document.querySelectorAll('.explain_opacity');

// 監視対象に下記要素を追加
opacityItems.forEach(el => {
  observer.observe(el);
});

// クリックしたら果物紹介が切り替わるやつ
function switchFruit(fruitName) {

// 要素を取得する
  const allContentDivs = document.querySelectorAll('.slider_div');

// 全部非表示にする
allContentDivs.forEach(content => {
  content.classList.add('slider_div_hide');
});

// クリックされた果物を探して表示する
allContentDivs.forEach(content => {
  if (content.classList.contains(fruitName)) {
      content.classList.remove('slider_div_hide');
  }
});
}