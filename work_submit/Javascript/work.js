window.addEventListener('load', () => {
  // 健康（フェードイン）
  setTimeout(() => {
    document.querySelector('.bg_color_1').classList.add('show');
  }, 300);

  //美容（フェードイン）
  setTimeout(() => {
    document.querySelector('.bg_color_2').classList.add('show');
  }, 600);

  //贈品（フェードイン）
  setTimeout(() => {
    document.querySelector('.bg_color_3').classList.add('show');
  }, 900);
});
window.addEventListener('scroll', () => {
  const elements = document.querySelectorAll('.content_text');
  const windowHeight = window.innerHeight;

  elements.forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < windowHeight - 100) {
      el.classList.add('content_next_after');
    }
  });
});
window.addEventListener('load', () => {
  const buttons = document.querySelectorAll('.select_button');
  const sliders = document.querySelectorAll('.slider_div');

  buttons.forEach((button, index) => {
    button.addEventListener('click', () => {
      sliders.forEach((slider, sliderIndex) => {
        if (index === sliderIndex) {
          slider.classList.remove('slider_div_hide');
        } else {
          slider.classList.add('slider_div_hide');
        } 
      });
    });
  });
});
window.addEventListener('load', () => {
  const menuLinks = document.querySelectorAll('#nav-content a');
  const navInput = document.getElementById('nav-input');

  menuLinks.forEach(link => {
    link.addEventListener('click', () => {
      navInput.checked = false;
    });
  });
});