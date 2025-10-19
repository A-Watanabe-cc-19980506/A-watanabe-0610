// 健康・美容・贈品　フェード
document.addEventListener("DOMContentLoaded",() =>{
    
    const fadeInElements = document.querySelectorAll(".content_child");
    
    const option = {
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries ,observer) =>{
        entries.forEach(entry => {
            if(entry.isIntersecting){
                const texts = entry.target.querySelectorAll(".content_text_after")
                texts.forEach(text => text.classList.add("show"));

                observer.unobserve(entry.target);
            }
        });
    },option);
    fadeInElements.forEach(el =>{
        observer.observe(el)
    });
});

// ボタン
const buttons = document.querySelectorAll(".select_button");
const sliders = document.querySelectorAll(".slider_div")

Array.from(buttons).forEach((button,index) => {
    button.addEventListener("click",() =>{
        Array.from(sliders).forEach((slider,i) =>{
            slider.classList.toggle("slider_hidden", i !== index) ;
        });
    });
});

// ハンバーガー 閉じる
document.addEventListener("DOMContentLoaded",function() {
    const drawerLinks = document.querySelectorAll("#nav-content a");
    const hamIn = document.getElementById("nav-input");

    drawerLinks.forEach(link => {
        link.addEventListener("click", function () {
            hamIn.checked = false; // メニューを閉じる
        });
    });
});

