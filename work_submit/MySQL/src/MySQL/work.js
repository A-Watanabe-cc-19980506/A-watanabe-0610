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

    // document.addEventListener("DOMContentLoaded", function () {
    //     const form = document.querySelector("form");

    //     const nameInput = document.querySelector(".form_input");
    //     const nameError = document.querySelector(".name_error");
    
    //     const genderInputs = document.getElementsByName('gender');
    //     const genderError = document.querySelector(".gender_error");

    //     const messageInput = document.querySelector(".message_input");
    //     const messageError = document.querySelector(".message_error");

    //     // nameError.style.display = "none"; 
    //     // genderError.style.display = "none";
    //     // messageError.style.display = "none";

    //     form.addEventListener("submit", function (e) {
    //         let hasError = false;

    //         const nameValue = nameInput.value.trim();
    //         if (nameValue === "") {
    //             nameError.style.display = "block"; 
    //             hasError = true;
    //         } else {
    //             nameError.style.display = "none";
    //         }
        
    //         let genderSelected = false;
    //         for(let i = 0; i < genderInputs.length; i++){
    //             if (genderInputs[i].checked){
    //                 genderSelected = true;
    //                 break;
    //             }
    //         }
    //         if(!genderSelected){
    //             genderError.style.display = "block";
    //             hasError = true;
    //         }else{
    //             genderError.style.display= "none";
    //         }

    //         const messageValue = messageInput.value.trim();
    //         if(messageValue === ""){
    //             messageError.style.display = "block";
    //             hasError = true;
    //         }else{
    //             messageError.style.display = "none";
    //         }

    //         if(hasError){
    //             e.preventDefault();
    //         }
    //     });
    // });