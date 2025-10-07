window.addEventListener('scroll', function () {
    var fadeInElements = document.querySelectorAll('.content_text');
    fadeInElements.forEach(function (element) {
        element.style.opacity = 1;
    });
});

var btn1 = document.getElementById('select_1');
var btn2 = document.getElementById('select_2');
var btn3 = document.getElementById('select_3');

var allButtons = document.querySelectorAll('.select_area');

var img = document.getElementsByClassName('slider_div');


btn1.addEventListener('click', function () {
    img[0].classList.remove('slider_div_hide')
    img[1].classList.add('slider_div_hide');
    img[2].classList.add('slider_div_hide');
    setActiveButton(btn1);
});

btn2.addEventListener('click', function () {
    img[1].classList.remove('slider_div_hide');
    img[0].classList.add('slider_div_hide');
    img[2].classList.add('slider_div_hide');
    setActiveButton(btn2);
});

btn3.addEventListener('click', function () {
    img[1].classList.add('slider_div_hide');
    img[0].classList.add('slider_div_hide');
    img[2].classList.remove('slider_div_hide'); 
    setActiveButton(btn3);
});

function changeImage(path) {
    img.src = path;
}

function setActiveButton(activeButton) {

    for (var i = 0; i < allButtons.length; i++) {
        allButtons[i].classList.remove('show');
    }


    activeButton.classList.add('show');
}
