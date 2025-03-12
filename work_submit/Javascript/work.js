    const orange = document.getElementById('fruit_orange');
    const grape = document.getElementById('fruit_grape');
    const strawberry = document.getElementById('fruit_strawberry');
    const hover1 = document.getElementById('orange_hover');
    const hover2 = document.getElementById('grape_hover');
    const hover3 = document.getElementById('strawberry_hover');

    hover1.addEventListener('click', () => {
        // 要素の表示状態を切り替える
        if (orange.style.display === 'none' || orange.style.display === '') {
            orange.style.display = 'block';
            grape.style.display = 'none';
            strawberry.style.display = 'none';
        } 
    });

    hover2.addEventListener('click', () => {
        if (grape.style.display === 'none' || grape.style.display === '') {
            grape.style.display = 'block';
            orange.style.display = 'none';
            strawberry.style.display = 'none';
        }
    });

    hover3.addEventListener('click', () => {
        if (strawberry.style.display === 'none' || strawberry.style.display === '') {
            strawberry.style.display = 'block';
            orange.style.display = 'none';
            grape.style.display = 'none';
        }
    });

function scrollAddClass() {
    const scrollEffect = document.querySelectorAll('.explanation');
    let windowHeight = window.innerHeight;
    for (let i = 0; i < scrollEffect.length; i++) {
      target = scrollEffect[i].getBoundingClientRect().top;
      if (target < windowHeight) {
        scrollEffect[i].classList.add('visible');
      }
    }
}
document.addEventListener('DOMContentLoaded', scrollAddClass);
document.addEventListener('scroll', scrollAddClass);


function hamburger_menu(){
    document.getElementById('nav').classList.toggle('slide');
    document.getElementById('gray').classList.toggle('remove');
};
document.getElementById('hamburger_menu').addEventListener('click',function(){
    hamburger_menu();
});
document.getElementById('gray').addEventListener('click',function(){
    hamburger_menu();
});
document.getElementById('link1').addEventListener('click',function(){
    hamburger_menu();
});
document.getElementById('link2').addEventListener('click',function(){
    hamburger_menu();
});
document.getElementById('link3').addEventListener('click',function(){
    hamburger_menu();
});
