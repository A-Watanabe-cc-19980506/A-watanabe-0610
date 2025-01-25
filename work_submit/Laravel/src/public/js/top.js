const product = document.getElementById('product');
const favoriite = document.getElementById('favorite');
const category = document.getElementById('category');

const product_list = document.getElementById('product_list');
const favorite_list = document.getElementById('favorite_list');
const category_list = document.getElementById('category_list');

product.addEventListener('click', ()=>{
    product_list.classList.remove('hide');
    favorite_list.classList.add('hide');
    category_list.classList.add('hide');
});

favoriite.addEventListener('click', ()=>{
    favorite_list.classList.remove('hide');
    product_list.classList.add('hide');
    category_list.classList.add('hide');
});

category.addEventListener('click', ()=>{
    category_list.classList.remove('hide');
    product_list.classList.add('hide');
    favorite_list.classList.add('hide');
});

window.addEventListener('pageshow', function(event){
    if(event.persisted){
        checkRadioStatus();
    }
});

function checkRadioStatus(){
    if(product.checked){
        product_list.classList.remove('hide');
        favorite_list.classList.add('hide');
        category_list.classList.add('hide');
    }

    if(favoriite.checked){
        favorite_list.classList.remove('hide');
        product_list.classList.add('hide');
        category_list.classList.add('hide');
    }

    if(category.checked){
        category_list.classList.remove('hide');
        product_list.classList.add('hide');
        favorite_list.classList.add('hide');
    }
};
