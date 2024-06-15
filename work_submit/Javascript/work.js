//グローバルメニューのリンクをクリックした後の処理
const nav = document.querySelector('#nav-area');
const icon = document.querySelector('.icon');
const mask = document.querySelector('#mask');

function active_nav (){
    nav.classList.toggle('active');
    mask.classList.toggle('active');
};

icon.addEventListener('click',active_nav,false)
mask.addEventListener('click',active_nav,false)

const link = document.getElementsByClassName('gnav-item');
const links = Array.from(link);

function remove (){
    nav.classList.remove('active');
    mask.classList.remove('active');
};

links.forEach(function(target){
    target.addEventListener('click',remove,false)
});

//スクロールして表示を切り替える部分

const text_area = document.getElementsByClassName('text-area');

window.addEventListener('load',function() {
    if(110 <= this.window.scrollY && this.window.scrollY < 600) {
            Array.prototype.forEach.call(text_area,function (text_area) {
                text_area.classList.add("active");
            });
    }
});

window.addEventListener('scroll',function() {
    if(110 <= this.window.scrollY && this.window.scrollY < 600) {
            Array.prototype.forEach.call(text_area,function (text_area) {
                text_area.classList.add("active");
            });
    }
});

//ボタンで切り替える部分

const orange_button = document.getElementById('orange-button');
const grape_button = document.getElementById('grape-button');
const strawberry_button = document.getElementById('strawberry-button');

const orange_content = document.getElementById('orange-content');
const grape_content = document.getElementById('grape-content');
const strawberry_content = document.getElementById('strawberry-content');

function orange (){
    orange_content.classList.remove("active");
    grape_content.classList.remove("active");
    strawberry_content.classList.remove("active");

    orange_content.classList.add('active');
};

function grape (){
    orange_content.classList.remove("active");
    grape_content.classList.remove("active");
    strawberry_content.classList.remove("active");

    grape_content.classList.add('active');
};

function strawberry (){
    orange_content.classList.remove("active");
    grape_content.classList.remove("active");
    strawberry_content.classList.remove("active");

    strawberry_content.classList.add('active');
};

orange_button.addEventListener("click",orange,false);
grape_button.addEventListener("click",grape,false);
strawberry_button.addEventListener("click",strawberry,false);

orange_content.classList.add("active");