// ページの読み込みが完了した後に実行される
window.addEventListener('load', function () {

    const element = document.querySelector('.top_text');

    element.classList.add('visible');

    const titleCircle = document.querySelector('.title_circle');
    titleCircle.classList.add('log_after1');

    const contents = document.querySelectorAll('.title_log');
    contents.forEach(function (content, index) {
        let className = '';
        switch (index) {
            case 0:
                className = 'log_health';
                break;
            case 1: 
                className = 'log_beauty';
                break;
            case 2:
                className = 'log_present';
                break;
        }
        content.classList.add(className);
    });

    const titleCircle2 = document.querySelectorAll('.title_circle')[1];
    const titleCircle3 = document.querySelectorAll('.title_circle')[2];
    titleCircle2.classList.add('log_after2');
    titleCircle3.classList.add('log_after3');

});


const options = {  
    root: null, 
    rootMargin: '0px', 
    threshold: 0.1 
};

function handleIntersection(entries, observer) {
    entries.forEach(entry => {
        if (entry.isIntersecting) { 
            document.querySelectorAll('.text_contents').forEach((element) => {
                element.classList.add('text_contents_after');
            });

            observer.disconnect();
        }
    });
}

const observer = new IntersectionObserver(handleIntersection, options); 


document.querySelectorAll('.text_contents').forEach((element) => {
    observer.observe(element);
});



document.querySelector('.select_1').addEventListener('click', function () {

    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });

    document.querySelector('.slide_gallery:nth-child(1)').classList.add('active');
});

document.querySelector('.select_2').addEventListener('click', function () {
    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });
    document.querySelector('.slide_gallery:nth-child(2)').classList.add('active');
});

document.querySelector('.select_3').addEventListener('click', function () {
    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });
    document.querySelector('.slide_gallery:nth-child(3)').classList.add('active');
});


// ハンバーガーメニューの開閉の処理
document.addEventListener("DOMContentLoaded", function () {
    const navInput = document.getElementById("nav_input");
    const navOpen = document.getElementById("nav_open");
    const navClose = document.getElementById("nav_close");
    const navContents = document.getElementById("nav_contents");

    function closeNav() {
        navInput.checked = false;
        navContents.style.transform = "translateX(-100%)";
        navClose.style.display = "none";
        navClose.style.opacity = "0";
        document.body.style.overflow = "";
    }

    navOpen.addEventListener("click", function () {
        navInput.checked = true;
        navContents.style.transform = "translateX(0%)";
        navClose.style.display = "block";
        navClose.style.opacity = "0.5";
    });

    navClose.addEventListener("click", closeNav);

    const links = document.querySelectorAll('.nav_link');

    links.forEach(function (link) {
        link.addEventListener('click', closeNav);
    });

});