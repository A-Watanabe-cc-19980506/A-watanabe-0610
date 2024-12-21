const input = document.getElementById('hamburger_line');
const Link =  document.querySelectorAll('.top_menu_SP li a');
const hamburgerA = Array.from(Link);
hamburgerA.forEach(
    function(elemant){
        elemant.addEventListener('click',function () {
            input.checked = false;
    })
});

window.addEventListener('scroll', function (){
const text = document.querySelectorAll(".topic1_text");
for(let i = 0; i < text.length; i++){
    var targetTop = text[i].offsetTop;
        if (window.scrollY + 500 > targetTop) {
            text[i].classList.add('after');
            }
        }
});

const btnO = document.getElementById('orange_button');
const btnG = document.getElementById('grape_button');
const btnS = document.getElementById('strawberry_button');
const ore = document.getElementById('orange');
const gre = document.getElementById('grape');
const str = document.getElementById('strawberry');
btnO.addEventListener('click',function(){
    ore.classList.remove('active');
    gre.classList.remove('active');
    str.classList.remove('active');
});
btnG.addEventListener('click',function(){
    ore.classList.add('active');
    gre.classList.add('active');
    str.classList.remove('active');
});
btnS.addEventListener('click',function(){
    ore.classList.add('active');
    gre.classList.remove('active');
    str.classList.add('active');
});