//スクロールして表示を切り替える部分

const getWindowHeight = window.scrollY;
const text_area1 = document.getElementById('text-area1')
const text_area2 = document.getElementById('text-area2')
const text_area3 = document.getElementById('text-area3')

window.addEventListener('scroll',() => {
    const getWindowHeight = window.scrollY;
    if(250 <= getWindowHeight && getWindowHeight < 290) {
            text_area1.classList.add('active');
            text_area2.classList.add('active');
            text_area3.classList.add('active');
    }
    else {;}
});

//ボタンで切り替える部分

const orange_button = document.getElementById('orange-button');
const grape_button = document.getElementById('grape-button');
const strawberry_button = document.getElementById('strawberry-button');

const orange_content = document.getElementById('orange-content');
const grape_content = document.getElementById('grape-content');
const strawberry_content = document.getElementById('strawberry-content');

function reset() {
orange_content.classList.remove("active");
grape_content.classList.remove("active");
strawberry_content.classList.remove("active");
}

function orange (){
    orange_content.classList.add('active')
}

function grape (){
    grape_content.classList.add('active')
}

function strawberry (){
    strawberry_content.classList.add('active')
}

orange_button.addEventListener("click",reset,false); 
orange_button.addEventListener("click",orange,false);

grape_button.addEventListener("click",reset,false);
grape_button.addEventListener("click",grape,false);
   
strawberry_button.addEventListener("click",reset,false);    
strawberry_button.addEventListener("click",strawberry,false);

orange_content.classList.add("active");