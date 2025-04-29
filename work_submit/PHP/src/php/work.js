window.addEventListener('scroll', function () {
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    const boxy = document.querySelectorAll('.naiyoubun');
    boxy.forEach(function (box) {
      const distanceToBox = box.offsetTop;
      if (scroll + windowHeight > distanceToBox) {
        box.classList.add('visible_naiyou');
      }
    });
  });
  
  document.addEventListener("DOMContentLoaded", function () {
    const navInput = document.getElementById("nav-input");
    const menuLinks = document.querySelectorAll(".global_li");
  
    menuLinks.forEach(link => {
      link.addEventListener("click", function () {
        navInput.checked = false;
      });
    });
  });
  
  function setupButtons(contentSelector) {
    document.getElementsByClassName("slide_content1")[0].classList.remove('slide_active');
    document.getElementsByClassName("slide_content2")[0].classList.remove('slide_active');
    document.getElementsByClassName("slide_content3")[0].classList.remove('slide_active');
  
  
    let targetContent = document.getElementsByClassName(contentSelector);
    targetContent[0].classList.add('slide_active');
  }
  
 
  