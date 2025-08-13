  // 果物のある生活をのテキスト表示
window.addEventListener('DOMContentLoaded', () => {
  const text = document.querySelector('.top_text');

  setTimeout(() => {
    text.classList.remove('top_text_before');
    text.classList.add('top_text_after');
  }, 500);
});

  // 〇の中の文字
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.ballmozi');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('ballmozi_after');
    });
  }, 500); 
});
  // 各本文
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.bun');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('bun_after');
    });
  }, 500); 
});

   //各〇の部分
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg1');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('ball_1');
    });
  }, 500); 
});

window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg2');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('ball_2');
    });
  }, 500); 
});

window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg3');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('ball_3');
    });
  }, 500); 
});


// 全スライドと全ボタンを取得
const slides = document.querySelectorAll('.kirikae');
const buttons = document.querySelectorAll('.select_button');

// スライドを切り替える関数
function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.toggle('kirikae_hide', i !== index);
  });

  // ボタンのアクティブ状態を更新
  buttons.forEach((btn, i) => {
    btn.style.transform = (i === index) ? 'scale(1.5)' : 'scale(1)';
  });
}

// 各ボタンにクリックイベントを設定
buttons.forEach((btn, index) => {
  btn.addEventListener('click', () => {
    showSlide(index);
  });
});


