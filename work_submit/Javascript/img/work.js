window.addEventListener('load',() =>{
    const text =document.querySelector('.top_text_after');
    text.classList.add('is-active');
});
const targets = document.querySelectorAll('.js-fade');
targets.forEach((target, index) => {
setTimeout(() => {
target.classList.add('is-move');
}, index * 300);
});
const scrollObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
    if (entry.isIntersecting) {
        entry.target.classList.add('is-animated'); 
    }
});
}, { threshold: 0.1 });
document.querySelectorAll('.js-scroll-fade').forEach(el => {
    scrollObserver.observe(el);
});
const buttons = document.querySelectorAll('.select_button');
const contents = document.querySelectorAll('.slider_div');
buttons.forEach((button , index)=>{
    button.addEventListener('click',()=>{
        contents.forEach(content=>{
            content.style.display='none';
        });
        const target = document.getElementById(`list_${index +1}`);
        if(target){
            target.style.display = 'flex';
        }
    });
});
const navLink = document.querySelectorAll('.global_anchor');
const navInput = document.getElementById('nav-input');
navLink.forEach(link =>{
    link.addEventListener('click',()=>{
        navInput.checked = false;
        ham.classList.remove('active');
        nav.classList.remove('active');
        console.log('activeクラスを削除しました');
    });
});
