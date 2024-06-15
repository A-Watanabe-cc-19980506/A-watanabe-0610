//グローバルメニューのリンクをクリックした後の処理
const nav = document.querySelector('#nav-area');
const icon = document.querySelector('.icon');
const mask = document.querySelector('#mask');

function active_nav (){
    nav.classList.toggle('active');
    mask.classList.toggle('active');
};
function remove (){
    nav.classList.remove('active');
    mask.classList.remove('active');
};
icon.addEventListener('click',active_nav,false)
mask.addEventListener('click',active_nav,false)

const link = document.getElementsByClassName('gnav-item');
const links = Array.from(link);

links.forEach(function(target){
    target.addEventListener('click',remove,false)
});

//スクロールして表示を切り替える部分

const getWindowHeight = window.scrollY; //スクロールする度にウィンドウの高さを取得し、その高さの応じて”果物のある生活”の説明文の表示を切り替える//
const text_area = document.getElementsByClassName('text-area');

window.addEventListener('load',function() {
    const getWindowHeight = window.scrollY;
    if(110 <= getWindowHeight && getWindowHeight < 600) {
            Array.prototype.forEach.call(text_area,function (text_area) {
                text_area.classList.add("active");
            });
    }
});

window.addEventListener('scroll',function() {
    const getWindowHeight = window.scrollY;
    if(110 <= getWindowHeight && getWindowHeight < 600) {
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

function reset() {
orange_content.classList.remove("active");
grape_content.classList.remove("active");
strawberry_content.classList.remove("active");
};

function orange (){
    orange_content.classList.add('active');
};

function grape (){
    grape_content.classList.add('active');
};

function strawberry (){
    strawberry_content.classList.add('active');
};

orange_button.addEventListener("click",reset,false); 
orange_button.addEventListener("click",orange,false);

grape_button.addEventListener("click",reset,false);
grape_button.addEventListener("click",grape,false);
   
strawberry_button.addEventListener("click",reset,false);    
strawberry_button.addEventListener("click",strawberry,false);

orange_content.classList.add("active");