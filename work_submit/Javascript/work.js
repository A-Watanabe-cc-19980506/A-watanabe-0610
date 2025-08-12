  // 果物のある生活をのテキスト表示
window.addEventListener('DOMContentLoaded', () => {
  const text = document.querySelector('.top_text');

  setTimeout(() => {
    text.classList.remove('top_text_before');
    text.classList.add('top_text_after');
  }, 500);
});

  // 健康
window.addEventListener('DOMContentLoaded', () => {
  const circle = document.querySelectorAll('.circle_title');

  setTimeout(() => {
    circle.forEach((el) => {
      el.classList.add('.circle_title_after2');
    });
  }, 500); 
});

  // 本文
window.addEventListener('DOMContentLoaded', () => {
  const texts = document.querySelectorAll('.content_text');

  setTimeout(() => {
    texts.forEach((el) => {
      el.classList.add('content_text_after');
    });
  }, 500); 
});

   //健康〇の部分
window.addEventListener('document.getElementsByClassName', () => {
  const text = document.querySelector('.title_bg');

  setTimeout(() => {
    text.classList.remove('.title_bg');
    text.classList.add('circle_title_after1');
  }, 500);
});