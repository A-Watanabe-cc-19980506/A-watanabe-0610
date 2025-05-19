window.onload = function() {
    const hamLinks = document.querySelectorAll('#ham a');
    const hamInput = document.getElementById('ham_input');

    hamLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamInput.checked = false; 
        });
    });

    document.querySelector('.white_before').classList.add('white_after');

    document.querySelector('.circle1').classList.add('circle1_after1');
    document.querySelector('.circle2').classList.add('circle2_after2');
    document.querySelector('.circle3').classList.add('circle3_after3');

    // setTimeout(function(){
    //     const textElements = document.querySelectorAll('.circle_text');
    //     textElements.forEach(function(element) {
    //     element.classList.add('circle_text_after');
    //     });
    // },100);
    addEventListener('scroll', function() {
        const textElements = document.querySelectorAll('.circle_text');
        textElements.forEach(function(element) {
          const rect = element.getBoundingClientRect();
          if (rect.top < window.innerHeight) {
            element.classList.add('circle_text_after');
          }
        });
    });

    const switches = document.querySelectorAll('.switch');
    const btns = document.querySelectorAll('.btn');

    switches.forEach((sw, i) => {
        sw.style.display = (i === 0) ? 'flex' : 'none';
    });

    btns.forEach((btn, index) => {
        btn.addEventListener('click', () => {
            switches.forEach((sw, i) => {
                sw.style.display = (i === index) ? 'flex' : 'none';
            });
        });
    });
              
};

