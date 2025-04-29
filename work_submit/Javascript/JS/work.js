/*ハンバーガー */
window.onload = function () {
  var nav = document.getElementsById('nav-content');
  var hamburger = document.getElementsById('.nav-input:checked');
  var blackBg = document.getElementsById('.nav-close')

  hamburger.addEventListener('click', function () {
    nav.classList.toggle('.nav-open');
  });
  blackBg.addEventListener('click', function () {
    nav.classList.toggle('.nav-open');
  });
};
console.log(window)

/*   トップテキスト   */
const topText = document.getElementsByClassName('top_text');
topText[0].classList.add('top_text_after');

/*   果物のある生活   */
/*タイトル */
const circleTitle = document.getElementsByClassName('circle_title');
circleTitle[0].classList.add('circle_title_after1');
circleTitle[1].classList.add('circle_title_after2');
circleTitle[2].classList.add('circle_title_after3');
/*まる*/
const titleBg = document.getElementsByClassName('title_bg');
titleBg[0].classList.add('bg_color_1')
titleBg[1].classList.add('bg_color_2')
titleBg[2].classList.add('bg_color_3')
/*文章*/
window.addEventListener('scroll', function(){
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const boxes = document.querySelectorAll('.content_text');

  boxes.forEach(function(box) {
    const distanceToBox = box.offsetTop;
    if(scroll + windowHeight > distanceToBox) {
      box.classList.add('content_text_after');
    }
  });
});


/*   果物紹介   */
/*ボタン*/
//オレンジ
window.addEventListener('DOMContentLoaded', () => {
  const buttons1 = document.querySelectorAll('.select_1');
  const sliders1 = document.querySelectorAll('.slider_div_1_on');
  const sliders2 = document.querySelectorAll('.slider_div_2');
  const sliders3 = document.querySelectorAll('.slider_div_3');
  

  buttons1.forEach((but, index) => {
    but.addEventListener('click', () => {
      buttons1.forEach( but => but.classList.remove('slider_div_1'));
      sliders1.forEach(slider  => slider.classList.remove('slider_div_1'));

      console.log(sliders1);

      but.classList.add('select_1');
      sliders1[index].classList.add('slider_div_1_on');
      sliders2[index].classList.add('slider_div_2');
      sliders3[index].classList.add('slider_div_3');
    });
  });
});



//ブドウ
window.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.select_2');
  const sliders = document.querySelectorAll('.slider_div_2');
  const sliders3 = document.querySelectorAll('.slider_div_3');

  buttons.forEach((but, index) => {
    but.addEventListener('click', () => {
      buttons.forEach( but => but.classList.remove('slider_div_2'));
      sliders.forEach(slider => slider.classList.remove('slider_div_2'));
      
      but.classList.add('select_2');
      sliders[index].classList.add('slider_div_2_on');
      sliders3[index].classList.add('slider_div_3');
    });
  });
});

//イチゴ
window.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.select_3');
  const sliders = document.querySelectorAll('.slider_div_3');

  buttons.forEach((but, index) => {
    but.addEventListener('click', () => {
      buttons.forEach( but => but.classList.remove('slider_div_3'));

      sliders.forEach(slider => slider.classList.remove('slider_div_3'));
      
      but.classList.add('select_3');
      sliders[index].classList.add('slider_div_3_on');
    })
  })
});