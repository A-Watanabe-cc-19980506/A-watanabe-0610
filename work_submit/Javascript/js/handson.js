// ボタンとメッセージを取得(grapeButton押したとき)
const grapebutton = document.querySelector('#grapeButton');
const strawberrybutton = document.querySelector('#strawberryButton');
const orangebutton = document.querySelector('#orangeButton');
const strawberry = document.querySelector('#showStrawberry');
const orange = document.querySelector('#showOrange');
const grape = document.querySelector('#showGrape');


// ボタンにクリックイベントを追加
grapebutton.addEventListener('click', () => {
    // メッセージを表示
    grape.style.display = '';
    strawberry.style.display = 'none';
    orange.style.display = 'none';
});

strawberrybutton.addEventListener('click', () => {
    // メッセージを表示
    grape.style.display = 'none';
    strawberry.style.display = '';
    orange.style.display = 'none';
});

orangebutton.addEventListener('click', () => {
    // メッセージを表示
    grape.style.display = 'none';
    strawberry.style.display = 'none';
    orange.style.display = '';
});

// 移動したい要素を取得
const target = document.querySelector('#fruits_merits');

// スクロールさせる
target.scrollIntoView({ behavior: 'smooth' }); // スムーズにスクロール
 // ページ内の特定の位置にスクロール
window.scrollTo({
    top: 500,  // 縦方向の位置（ピクセル）
    behavior: 'smooth' // スムーズにスクロール
  });

  
  

