// 全てのドットにクリックイベントをつける
const allDots = document.querySelectorAll('.dot');

allDots.forEach(dot => {
    dot.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');

        // 1. 全てのカードとドットから active を消す
        document.querySelectorAll('.introduction-card').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));

        // 2. IDが一致するカードと、クリックされたドットに active をつける
        document.getElementById(targetId).classList.add('active');
        this.classList.add('active');
    });
});

const hamburger = document.getElementById('js-hamburger');
const mask = document.getElementById('js-mask');

// ボタンクリック時の動き
hamburger.addEventListener('click', function() {
  hamburger.classList.toggle('is-active');
  mask.classList.toggle('is-active'); // マスクの出し入れ
});

// 追加：マスクをクリックした時にもメニューを閉じる
mask.addEventListener('click', function() {
  hamburger.classList.remove('is-active');
  mask.classList.remove('is-active');
});