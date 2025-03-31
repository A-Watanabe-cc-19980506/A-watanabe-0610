window.addEventListener('scroll', function () {
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const boxy = document.querySelectorAll('.naiyoubun');
  boxy.forEach(function (box) {
    const distanceToBox = box.offsetTop;
    if (scroll + windowHeight > distanceToBox) {
      box.classList.add('naiyou');
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
  document.querySelector(".nav-drawer");
  const openMenu = document.getElementById("nav-open");
  const closeMenu = document.getElementById("nav-close");
  const sideMenu = document.querySelector(".link_collection");

  openMenu.addEventListener("click", () => {
    sideMenu.classList.add("show");
  });

  closeMenu.addEventListener("click", () => {
    sideMenu.classList.remove("show");
  });
});




function setupButtons(contentSelector) {
  document.getElementsByClassName("slide_content1")[0].classList.remove('slide_active');
  document.getElementsByClassName("slide_content2")[0].classList.remove('slide_active');
  document.getElementsByClassName("slide_content3")[0].classList.remove('slide_active');


  let targetContent = document.getElementsByClassName(contentSelector);
  targetContent[0].classList.add('slide_active');
}
