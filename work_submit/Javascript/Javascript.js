
window.onload = function() {
    const navLinks = document.querySelectorAll('#nav');
    const navInput = document.getElementById('nav-input');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navInput.checked = false; 
        });
    });

    document.querySelector('.top_text_before').classList.add('.top_text_after');

    document.querySelector('.circletitle1').classList.add('.circle1_after1');
    document.querySelector('.circletitle2').classList.add('.circle2_after2');
    document.querySelector('.circletitle3').classList.add('.circle3_after3');

    setTimeout(function(){
        const textElements = document.querySelectorAll('.ctext');
        textElements.forEach(function(element) {
        element.classList.add('.content_text_after');
        });
    },100);

    const slide = document.querySelectorAll('.slidediv');
    const cbuttons = document.querySelectorAll('.cbutton');

    slide.forEach((sw, i) => {
        sw.style.display = (i === 0) ? 'flex' : 'none';
    });

    cbuttons.forEach((btn, index) => {
        cbuttons.addEventListener('click', () => {
            slide.forEach((sw, i) => {
                sw.style.display = (i === index) ? 'flex' : 'none';
            });
        });
    });

};