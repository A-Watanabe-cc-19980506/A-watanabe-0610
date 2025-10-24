const hmb = document.getElementsByClassName('grobal_anchor');
const el = document.getElementById('nav-input');

hmb[3].addEventListener('click', () => {
    el.checked = false;
});
    
hmb[4].addEventListener('click', () => {
    el.checked = false;
});

hmb[5].addEventListener('click', () => {
    el.checked = false;
});

window.addEventListener('load', function() {
      document.getElementById('text_box').classList.add('visible');
    });

const btn_2 = document.getElementsByClassName('select_button'); 
const img = document.getElementsByClassName('slider_div');

  btn_2[0].addEventListener('click', () => { 
 
  img[0].classList.remove('slider_div_hide'); 
  img[1].classList.add('slider_div_hide');
  img[2].classList.add('slider_div_hide');
});

btn_2[1].addEventListener('click', () => { 
  
  img[1].classList.remove('slider_div_hide'); 
  img[0].classList.add('slider_div_hide');
  img[2].classList.add('slider_div_hide');
});

btn_2[2].addEventListener('click', () => { 
 
  img[2].classList.remove('slider_div_hide'); 
  img[0].classList.add('slider_div_hide');
  img[1].classList.add('slider_div_hide');
});






