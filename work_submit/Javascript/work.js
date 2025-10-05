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

//画像きりかえ
const btn = document.getElementsByClassName("select_button");

const slider = document.getElementsByClassName("slider_div");

btn.addEventListener('click',() =>{
  if(slider.classList.contains(".slider_div_hide")){
    slider.classList.remove(".slider_div_hide");
  }
    else
  {
    slider.classList.add(".slider_div_hide");
  }
});

window.onload = function()
{
  const nav = document.getElementById('nav-open');
  const hamburger = document.getElementById('nav-content');

  hamburger.addEventListener('click',function(){
    nav.classList.add('nav-input');
  });
  hamburger.addEventListener('click',function(){
    nav.classList.remove('nav-close');
  });
};