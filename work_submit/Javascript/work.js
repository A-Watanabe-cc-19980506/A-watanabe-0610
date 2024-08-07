let target = document.querySelectorAll('.content');
for (let target of targets){
    target.classList.add('is-animated');
}

window.addEventListener('scroll', function(){
});

var scroll = window.scrollY;
var windowHeight = window.innerHeight;
var targetPos = target.getBoundingClientRect().top + scroll; 
