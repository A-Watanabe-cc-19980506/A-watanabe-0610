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
  const texts = document.querySelectorAll('.circle_title');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('circle_title_after');
    });
  }, 500); 
});
  // 各本文
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.content_text');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('content_text_after');
    });
  }, 500); 
});

   //各〇の部分
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg1');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('bg_color_1');
    });
  }, 500); 
});

window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg2');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('bg_color_2');
    });
  }, 500); 
});

window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.title_bg3');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('bg_color_3');
    });
  }, 500); 
});

//ボタンクリックで画像変化【作業途中】
const btn1 = document.getElementById('select_1');
const allButtons = document.getElementsByClassName('select_button');