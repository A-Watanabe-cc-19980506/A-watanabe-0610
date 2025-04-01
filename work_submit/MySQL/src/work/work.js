const scroll = window.scrollY;
const windowHeight = window.innerHeight;
const height = document.getElementsByClassName('opacity')[0];
const height2 = document.getElementsByClassName('opacity')[1];
const height3 = document.getElementsByClassName('opacity')[2];
const heightop = height.offsetTop;
window.addEventListener('scroll', function(){
    if(scrollY + windowHeight > heightop){
        height.classList.add('opacity1');
        height2.classList.add('opacity1');
        height3.classList.add('opacity1');
    };
});
const btn1 = document.getElementById("button_1");
const orange = document.getElementsByClassName("orange_i")[0];
const grape = document.getElementsByClassName("grape_i")[0];
const strawberry = document.getElementsByClassName("strawberry_i")[0];
btn1.addEventListener("click",function(){
    orange.classList.remove("orange_c")
    grape.classList.add("grape_c")
    strawberry.classList.add("strawberry_c")
});
const btn2 = document.getElementById("button_2");
btn2.addEventListener("click",function(){
    grape.classList.remove("grape_c")
    orange.classList.add("orange_c")
    strawberry.classList.add("strawberry_c")
});
const btn3 = document.getElementById("button_3");
btn3.addEventListener("click",function(){
    strawberry.classList.remove("strawberry_c")
    orange.classList.add("orange_c")
    grape.classList.add("grape_c")
});
const drawerbtn = document.getElementById("hamburger");
const drawer = document.getElementsByClassName("drawer_content")[0];
const bg = document.getElementsByClassName("bg")[0];
drawerbtn.addEventListener("click",function(){
    drawer.classList.add("drawer_none")
    bg.classList.add("bg_open")
});
bg.addEventListener("click",function(){
    drawer.classList.remove("drawer_none")
    bg.classList.remove("bg_open")
});
const draweritem1 = document.getElementsByClassName("draweritem1")[0];
const draweritem2 = document.getElementsByClassName("draweritem2")[0];
const draweritem3 = document.getElementsByClassName("draweritem3")[0];
draweritem1.addEventListener("click",function(){
    drawer.classList.remove("drawer_none")
    bg.classList.remove("bg_open")
});
draweritem2.addEventListener("click",function(){
    drawer.classList.remove("drawer_none")
    bg.classList.remove("bg_open")
});
draweritem3.addEventListener("click",function(){
    drawer.classList.remove("drawer_none")
    bg.classList.remove("bg_open")
});