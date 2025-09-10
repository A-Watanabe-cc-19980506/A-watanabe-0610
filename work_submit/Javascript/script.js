(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    try {
      textAppear();
      circleAppear();
      setupGallery();
      observeContentText();
    } catch (err) {
      console.error('なんかエラー起こしてる：', err);
    }
  });

  function textAppear() {
    const topText = document.querySelector('.top_text');
    if (!topText) return;
    topText.classList.remove('top_text_before');
    topText.classList.add('top_text_after');
  }

  function circleAppear() {
    const titleBgEls = document.getElementsByClassName('title_bg');
    const titleEls = document.getElementsByClassName('circle_title');

    if (titleBgEls[0]) titleBgEls[0].classList.add('bg_color_1');
    if (titleBgEls[1]) titleBgEls[1].classList.add('bg_color_2');
    if (titleBgEls[2]) titleBgEls[2].classList.add('bg_color_3');

    if (titleEls[0]) titleEls[0].classList.add('circle_title_after1');
    if (titleEls[1]) titleEls[1].classList.add('circle_title_after2');
    if (titleEls[2]) titleEls[2].classList.add('circle_title_after3');
  }

  function observeContentText() {
    const targets = document.querySelectorAll('.content_text');
    if (!targets || targets.length === 0) return;

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('content_text_after');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });

      targets.forEach(t => io.observe(t));
    } else {
      targets.forEach(t => t.classList.add('content_text_after'));
    }
  }

  function setupGallery() {
    const slides = Array.from(document.getElementsByClassName('slider_div'));
    const buttons = Array.from(document.getElementsByClassName('select_button'));

    if (!slides || slides.length === 0) return;
    if (!buttons || buttons.length === 0) return;

    slides.forEach((s, i) => {
      if (i === 0) {
        s.classList.remove('slider_div_hide');
      } else {
        s.classList.add('slider_div_hide');
      }
    });

    buttons.forEach((btn, idx) => {
      btn.addEventListener('click', () => changeGallery(idx));
      btn.addEventListener('keydown', (ev) => {
        if (ev.key === 'Enter' || ev.key === ' ') {
          ev.preventDefault();
          changeGallery(idx);
        }
      });
    });

    function changeGallery(index) {
      slides.forEach((s, i) => {
        if (i === index) {
          s.classList.remove('slider_div_hide');
        } else {
          s.classList.add('slider_div_hide');
        }
      });

      buttons.forEach((b, i) => {
        if (i === index) {
          b.classList.add('selected');
        } else {
          b.classList.remove('selected');
        }
      });
    }
  }

})();