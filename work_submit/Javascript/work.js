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

//ボタン
const orange = document.getElementById('select_1');
const grape = document.getElementById('select_2');
const strawberry = document.getElementById('select_3');

const allbtn = document.getElementsByClassName('select_button');
const img = document.getElementsByClassName('photo_div');

orange.addEventListener('click',function(){
    changeImage('img/orange.jpg');
    setActiveButton(orange);
});

grape.addEventListener('click',function(){
    changeImage('img/grape.jpg');
    setActiveButton(grape);
});

strawberry.addEventListener('click',function(){
    changeImage('img/strawberry.jpg');
    setActiveButton(strawberry);
});

function changeImage(path){ 
    img.src = path;
}

function setActiveButton(activeButton){
    for(var i = 0; i < allbtn.length; i++){
        allbtn[i].classList.remove('show');
    }
    activeButton.classList.add('show');
}


window.onload = function () {
    var nav = document.getElementById('nav-wrapper');
    var hamburger = document.getElementById('js-hamburger');
    var blackBg = document.getElementById('js-black-bg');

    hamburger.addEventListener('click', function () {
        nav.classList.toggle('open');
    });
    blackBg.addEventListener('click', function () {
        nav.classList.remove('open');
    });
};


