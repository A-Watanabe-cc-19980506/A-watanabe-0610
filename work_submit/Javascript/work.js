window.addEventListener('load', function() {
      document.getElementById('text_box').classList.add('visible');
    });

window.addEventListener('load', function() { 

const color = document.getElementsByClassName('title_bg');

color[0].classList.add('bg_color_1');
color[1].classList.add('bg_color_2');
color[2].classList.add('bg_color_3');
});

window.addEventListener('load', function(){
const theme = document.getElementsByClassName('circle_title');

theme[0].classList.add('circle_title_after1');
theme[1].classList.add('circle_title_after2');
theme[2].classList.add('circle_title_after3');
});

const el = document.getElementById('nav-input');

const hmbs = document.querySelectorAll('.global_anchor');
hmbs.forEach(function(hmb) {
  hmb.addEventListener('click', () => {
    el.checked = false;
  })
});


 window.addEventListener('load', function()  {
const explains = document.querySelectorAll('.content_text');

      window.addEventListener('scroll', function() {

      const windowHeight = window.innerHeight;
      const triggerThreshold = windowHeight * 0.9;

       explains.forEach(function(explain) {
      if (explain.classList.contains('content_text_after')) {
                return;
            }

            const rect = explain.getBoundingClientRect();
            const elementTop = rect.top; 
            
            if (elementTop < triggerThreshold) {

                explain.classList.add('content_text_after');
            }
        });
    });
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