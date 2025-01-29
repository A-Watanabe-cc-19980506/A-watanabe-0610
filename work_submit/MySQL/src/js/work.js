const input = document.getElementById('hamburger_line');
const Link = document.querySelectorAll('.top_menu_SP li a');
const hamburgerA = Array.from(Link);
hamburgerA.forEach(
    function (elemant) {
        elemant.addEventListener('click', function () {
            input.checked = false;
        })
    });

window.addEventListener('scroll', function () {
    const text = document.querySelectorAll(".topic1_text");
    for (let i = 0; i < text.length; i++) {
        const targetTop = text[i].offsetTop;
        if (window.scrollY + 500 > targetTop) {
            text[i].classList.add('after');
        }
    }
});

const btnOrange = document.getElementById('orange_button');
const btnGrape = document.getElementById('grape_button');
const btnStrawberry = document.getElementById('strawberry_button');
const topicOrange = document.getElementById('orange');
const topicGrape = document.getElementById('grape');
const topicStrawberry = document.getElementById('strawberry');
btnOrange.addEventListener('click', function () {
    topicOrange.classList.remove('active');
    topicGrape.classList.remove('active');
    topicStrawberry.classList.remove('active');
});
btnGrape.addEventListener('click', function () {
    topicOrange.classList.add('active');
    topicGrape.classList.add('active');
    topicStrawberry.classList.remove('active');
});
btnStrawberry.addEventListener('click', function () {
    topicOrange.classList.add('active');
    topicGrape.classList.remove('active');
    topicStrawberry.classList.add('active');
});