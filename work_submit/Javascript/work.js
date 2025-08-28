document.addEventListener('DOMContentLoaded', () => {
  requestAnimationFrame(() => {
    textAppear();
    circleAppear();
  });

  window.addEventListener('scroll', explainAppear);

  const buttons = Array.from(document.getElementsByClassName('select_button'));
  const slides  = Array.from(document.getElementsByClassName('slider_div'));

  function showSlide(index) {
    slides.forEach((el, i) => {
      if (i === index) {
        el.classList.remove('slider_div_hide');
    } else {
      el.classList.add('slider_div_hide');
    }
  });
}

  buttons.forEach((btn, i) => {
    if (!btn) return;
    btn.addEventListener('click', () => {
      const isHidden = slides[i]?.classList.contains('slider_div_hide');
      if (isHidden) showSlide(i);
    });
  });

  const navInput = document.getElementById('nav-input');
  const menuAnchors = [
    ...document.getElementsByClassName('grobal_anchor'),
    ...document.getElementsByClassName('grobal_link')
  ];

  if (navInput && menuAnchors.length) {
    menuAnchors.forEach(a => {
      a.addEventListener('click', () => { 
        navInput.checked = false; 
      });
    });
  }
});

function textAppear() {
  const t = document.getElementsByClassName('top_text');
  if (!t[0]) return;

    t[0].classList.remove('top_text_before');
    t[0].classList.add('top_text_after');
  }
function circleAppear() {
  const bg = document.getElementsByClassName('title_bg');     // 3つ想定
  const ct = document.getElementsByClassName('circle_title'); // 3つ想定

  // 背景色
  bg[0]?.classList.add('bg_color_1');
  bg[1]?.classList.add('bg_color_2');
  bg[2]?.classList.add('bg_color_3');

  // サークルタイトル演出
  ct[0]?.classList.add('circle_title_after1');
  ct[1]?.classList.add('circle_title_after2');
  ct[2]?.classList.add('circle_title_after3');
}
function explainAppear() {
  const first = document.querySelector('.content_text');
  if (!first) return;

  const top = first.getBoundingClientRect().top;
  const h   = document.body.clientHeight || window.innerHeight;

  if (top > 0 && top < h) {
    const all = document.querySelectorAll('.content_text');
    all.forEach(el => el.classList.add('content_text_after'));
  }
}