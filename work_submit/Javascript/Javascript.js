window.onload = function () {
    const navLinks = document.querySelectorAll('[id*="nav"]');
    const navInput = document.getElementById('nav-input');

    navLinks.forEach(link => {
        link.addEventListener('click',()  => {
            navInput.checked = false;
        });
    });
    document.querySelector('.top_text1').classList.add('top_text_after');

    document.querySelector('.circletitle1').classList.add('circle1_after1');
    document.querySelector('.circletitle2').classList.add('circle2_after2');
    document.querySelector('.circletitle3').classList.add('circle3_after3');

   window.addEventListener('scroll',textappear,false);
   function textappear(){
     (document.querySelectorAll('.cirtext')).forEach(function (element) {
            element.classList.add('circle_text_after');
           }, 100);

   }
           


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




