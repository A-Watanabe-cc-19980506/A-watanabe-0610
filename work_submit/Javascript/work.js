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

const orangeBtn = document.getElementById("orange-btn");
const grapeBtn = document.getElementById("grape-btn");
const strawberryBtn = document.getElementById("strawberry-btn");

const orangeArea = document.getElementById("orange-area");
const grapeArea = document.getElementById("grape-area");
const strawberryArea = document.getElementById("strawberry-area");

orangeBtn.addEventListener("click", () => {
  orangeArea.classList.add("fruit-front");
  grapeArea.classList.remove("fruit-front");
  strawberryArea.classList.remove("fruit-front");
});

grapeBtn.addEventListener("click", () => {
  grapeArea.classList.add("fruit-front");
  orangeArea.classList.remove("fruit-front");
  strawberryArea.classList.remove("fruit-front");
});

strawberryBtn.addEventListener("click", () => {
  strawberryArea.classList.add("fruit-front");
  orangeArea.classList.remove("fruit-front");
  grapeArea.classList.remove("fruit-front");
});

const openDrawer = document.getElementById("open-drawer");
const navContent = document.querySelector(".nav-content");
const drawerShadow = document.querySelector(".drawer-shadow");
const navJumps = document.querySelectorAll(".nav-jump");

openDrawer.addEventListener("click", () => {
  navContent.style.display = "block";
  navContent.style.animation = "fadeInLeft 0.3s";
  drawerShadow.style.display = "block";
});

drawerShadow.addEventListener("click", () => {
  drawerShadow.style.display = "none";
});

drawerShadow.addEventListener("click", () => {
  navContent.style.animation = "fadeOutLeft 0.5s";
    setTimeout(() => {
    navContent.style.display = "none";
  }, 500);
});

navJumps.forEach((navJump) => {
  navJump.addEventListener("click", () => {
    drawerShadow.style.display = "none";
    navContent.style.animation = "fadeOutLeft 0.5s";
      setTimeout(() => {
      navContent.style.display = "none";
    }, 500);
  });
});