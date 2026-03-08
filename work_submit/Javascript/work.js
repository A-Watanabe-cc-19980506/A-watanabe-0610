const buttons = document.querySelectorAll('.select_button');
const sections = document.querySelectorAll('.orange2, .grape, .strawberry');

// 各ボタンにクリックイベントを設定
buttons.forEach(btn => {
  btn.addEventListener('click', function(event) {
    event.preventDefault();

    // 空白を削除
    sections.forEach(sec => sec.classList.remove('is-active'));

    // クリックされたボタンの属性を取得
    const targetId = this.getAttribute('href'); 
    
    // 要素にis-activeをつけて表示
    const targetSection = document.querySelector(targetId);
    if (targetSection) {
      targetSection.classList.add('is-active');
    }
  });
});