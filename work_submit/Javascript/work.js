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
    const openmenu = document.getElementById("nav-open");
    const closeMenu = document.getElementById("nav-close");
    const sideMenu = document.querySelector("link_collection");

    openmenu.addEventListener("click", () => {
      openmenu.classList.add("show");
    });
  
    closeMenu.addEventListener("click", () => {
      sideMenu.classList.remove("show");
    });
  });
  
  










function setupButtons(buttonSelector, contentSelector) {
    const buttons = document.querySelectorAll(buttonSelector);
    const contents = document.querySelectorAll('.slide_contents');

    buttons.forEach((button) => {
        button.addEventListener('click', function () {
            contents.forEach(content => content.classList.remove('.slide_active'));

            let targetContent = document.querySelector(contentSelector);
            if (targetContent) {
                targetContent.classList.add('.slide_active');
            }
        });
    });
}

setupButtons('.ora_col_button', '.slide_contents1');
setupButtons('.gra_col_button', '.slide_contents2');
setupButtons('.aka_col_button', '.slide_contents3');
