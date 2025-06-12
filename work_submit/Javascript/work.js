window.onload = function () {
  
    const navclick = document.querySelectorAll('#nav a');
    const navclose = document.getElementById('nav-input');
    navclick.forEach(link => {
        link.addEventListener('click', () => {
            navclose.checked = false; 
        });
    });




    document.querySelector('.top_text1').classList.add('top_text_after');

    document.querySelector('.circletitle1').classList.add('circle1_after1');
    document.querySelector('.circletitle2').classList.add('circle2_after2');
    document.querySelector('.circletitle3').classList.add('circle3_after3');

    const target = document.getElementsByClassName('.cirtext');
    const position = Math.floor(window.innerHeight * .100);
    for (let i = 0; i < target.length; i++) {
        let offsetTop = Math.floor(target[i].getBoundingClientRect().top);
        if (offsetTop < position)
            target[i].classList.add('circle_text_after');
    }


    function textappear() {
        (document.querySelectorAll('.cirtext')).forEach(function (element) {
            element.classList.add('circle_text_after');
        })
    }

    window.addEventListener('scroll', textappear, false);


    const slide = document.querySelectorAll('.slidediv');
    const btn = document.querySelectorAll('.cbutton');
    btn.forEach((btn, index) => {
        btn.addEventListener('click', () => {
            slide.forEach((sw, i) => {
                sw.style.display = (i === index) ? 'flex' : 'none';
            });
        });
    });



}
