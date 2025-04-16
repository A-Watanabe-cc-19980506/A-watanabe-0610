let list = document.getElementById('list');
let favorite = document.getElementById('favorite');
let category = document.getElementById('category');

let tablist = document.getElementById('list-tab');
let tabfavorite = document.getElementById('favorite-tab');
let tabcategory = document.getElementById('category-tab');

list.addEventListener('click',function(){
    list.classList.remove('active');
    favorite.classList.remove('active');
    category.classList.remove('active');
    tablist.classList.remove('active');
    tabfavorite.classList.remove('active');
    tabcategory.classList.remove('active');
});
favorite.addEventListener('click',function(){
    list.classList.add('active');
    favorite.classList.add('active');
    category.classList.remove('active');
    tablist.classList.add('active');
    tabfavorite.classList.add('active');
    tabcategory.classList.remove('active');
});
category.addEventListener('click',function(){
    list.classList.add('active');
    favorite.classList.remove('active');
    category.classList.add('active');
    tablist.classList.add('active');
    tabfavorite.classList.remove('active');
    tabcategory.classList.add('active');
});