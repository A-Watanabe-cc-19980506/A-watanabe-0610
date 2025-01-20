window.addEventListener("scroll", function(){
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const meritContent = document.querySelectorAll(".merit-content")

  meritContent.forEach(function(content){
    const distanceCircle = content.offsetTop;
    if(scroll + windowHeight > distanceCircle) {
      content.classList.add("active-content")
    }
  });
});

