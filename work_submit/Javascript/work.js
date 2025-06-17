//スクロール
const Fadelnelements = () => {
  const context = document.querySelectorAll(".content_text");
  const displayPos = window.innerHeight * 0.8;""

  context.forEach((context) => {
    const contextPos = context.getBoundingClientRect().top;
    if(displayPos > contextPos){
        context.classList.add("after");
    }
  });
};


window.addEventListener("load",Fadelnelements);
window.addEventListener("scroll",Fadelnelements);

$(function(){
const selectbutton =$(".select_button"),
  sliderbutton = $(".slider_div");

  selectbutton.on("click", function(){
    let index = selectbutton.index(this);

    selectbutton.removeClass("is-active");
    sliderbutton.removeClass("is-active");

    selectbutton.eq(index).addClass("is-active");
    sliderbutton.eq(index).addClass("is-active");
  });
});