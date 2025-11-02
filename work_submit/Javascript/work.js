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
const btn = document.getElementsByClassName('select_button');
const hide = document.getElementsByClassName('slider_div')

btn.addEventListener('click', function(){
  for(var i = 0;i < btn.length; i++){
  btn.classList.toggle('select_button')
  hide.classList.add('slider_div')};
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