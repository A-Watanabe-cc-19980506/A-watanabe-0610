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
const target =() => {};

window.addEventListener("load",Fadelnelements);
window.addEventListener("scroll",Fadelnelements);
