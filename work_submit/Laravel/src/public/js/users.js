//*ボタンで切り替える部分*

//ボタン情報
const product_button = document.getElementById('list');
const favorite_button = document.getElementById('favorite');
const category_button = document.getElementById('category');

//それぞれの画面情報
const product_list = document.getElementById('list_content');
const favorite_list = document.getElementById('favorite_content');
const category = document.getElementById('category_content');

//各画面への切り替え機能
function change_list_area (){
    product_list.classList.remove("active");
    favorite_list.classList.remove("active");
    category.classList.remove("active");

    product_list.classList.add('active');
};

function change_favo_area (){
    product_list.classList.remove("active");
    favorite_list.classList.remove("active");
    category.classList.remove("active");


    favorite_list.classList.add('active');
};

function change_category_area (){
    product_list.classList.remove("active");
    favorite_list.classList.remove("active");
    category.classList.remove("active");

    category.classList.add('active');
};

product_button.addEventListener("click",change_list_area,false);
favorite_button.addEventListener("click",change_favo_area,false);
category_button.addEventListener("click",change_category_area,false);

product_list.classList.add('active');

//*値段の表示切り替え*

//価格情報
const price = document.getElementsByClassName('product_price');

price.toLocaleString();

console.log('¥', price);

