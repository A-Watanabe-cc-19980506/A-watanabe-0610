document.addEventListener('click', (e) => {
    const menu = document.querySelector('.berger_link_colle');
    const hamburger = document.querySelector('.burger-drawer');
  
    if (!menu.contains(e.target) && !hamburger.contains(e.target)) {
      menu.classList.remove('active');
    }
  });


  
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


function setupButtons(buttonSelector, contentSelector) {
    const buttons = document.querySelectorAll(buttonSelector);
    const contents = document.querySelectorAll('.slide');

    buttons.forEach((button) => {
        button.addEventListener('click', function () {
            contents.forEach(content => content.classList.remove('active'));

            let targetContent = document.querySelector(contentSelector);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });
}

setupButtons('.ora_col_button', '.slide_mikan');
setupButtons('.gra_col_button', '.slide_budou');
setupButtons('.aka_col_button', '.slide_itigo');
