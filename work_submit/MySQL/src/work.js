document.addEventListener('DOMContentLoaded',function(){
    const navInput = document.getElementById('nav-input');
    const menuLinks = document.querySelectorAll('#nav-content .global-anchor');

    menuLinks.forEach(function(link){
        link.addEventListener('click',function(){
            navInput.checked = false;
        })
    })
})


window.addEventListener('scroll',function(){
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    const contenttext = document.querySelectorAll('.content-text');

    contenttext.forEach(function(text){
        const distanceToContentText = text.getBoundingClientRect().top;
    if(distanceToContentText < windowHeight * 0.9) {
      text.classList.add('is-active');
    }
    })
})

document.addEventListener("DOMContentLoaded",function(){
    const orangeDiv = document.querySelector(".orange-div");
    const grapeDiv = document.querySelector(".grape-div");
    const strawberryDiv = document.querySelector(".strawberry-div");
    const buttons = document.querySelectorAll(".select-botton");

    orangeDiv.classList.add("active")

    buttons.forEach((btn,index)=>{
        btn.addEventListener("click",()=>{
            orangeDiv.classList.remove("active");
            grapeDiv.classList.remove("active");
            strawberryDiv.classList.remove("active");

            if(index===0){
                orangeDiv.classList.add("active");
            } 
            else if(index===1){
                grapeDiv.classList.add("active");
            }
            else if(index===2){
                strawberryDiv.classList.add("active");
            }
        
        });
    });
});

