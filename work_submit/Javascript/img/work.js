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
const contents = document.querySelectorAll('.content-item');
buttons.forEach(button=>{
    button.addEventListener('click',()=>{
        contents.forEach(content=>{
            content.style.display='none';
        });
        const num = button.textContent.trim();
        const target = document.getElementById(`list_1,list_2,list_3`);
        if(target){
            target.style.display = 'flex';
        }
    });
});