//スクロール
const Fadelnelements = () => {
  const context = document.querySelectorAll(".content_text");
  const displayPos = window.innerHeight * 0.8;

  context.forEach((context) => {
    const contextPos = context.getBoundingClientRect().top;
    if(displayPos > contextPos)
      {
        context.classList.add("after");
      }
  });
};

window.addEventListener("load",Fadelnelements);
window.addEventListener("scroll",Fadelnelements);

//画像切り替え
const btns = document.querySelectorAll('.select_button');
const sliders = document.querySelectorAll('.slider_div');
btns.forEach((btn, index) => {
  btn.addEventListener('click', function(){
    sliders.forEach((slider) => {
      slider.classList.add('slider_div_hide');
    });
    sliders[index].classList.remove('slider_div_hide');
  });
});



window.onload = function()
{
  const nav = document.getElementById('nav-open');
  const hamburger = document.getElementById('nav-content');

  nav.addEventListener('click',function(){
    nav.classList.add('nav-open');
  });
  nav.addEventListener('click',function(){
    nav.classList.remove('nav-open');
  });
};