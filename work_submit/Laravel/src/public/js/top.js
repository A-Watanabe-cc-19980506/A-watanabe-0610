const btnAll = document.getElementById('all');
const btnFavorite = document.getElementById('favorite');
const btnCategory = document.getElementById('category');
const contentAll = document.getElementById('product_all');
const contentFavorite = document.getElementById('product_favorite');
const contentCategory = document.getElementById('product_category');
btnAll.addEventListener('click', function(){
    contentAll.classList.remove('active');
    contentFavorite.classList.remove('active');
    contentCategory.classList.remove('active');
});
btnFavorite.addEventListener('click', function(){
    contentAll.classList.add('active');
    contentFavorite.classList.add('active');
    contentCategory.classList.remove('active');
});
btnCategory.addEventListener('click', function(){
    contentAll.classList.add('active');
    contentFavorite.classList.remove('active');
    contentCategory.classList.add('active');
});

let elements = document.getElementsByName('tab_item');
let len = elements.length;
let checkValue = ' ';

for (let i = 0; i < len ; i++){
    if(elements.item(i).checked){
        checkValue = elements.item(i).value;
    }
}

if(checkValue = [1]){
    contentAll.classList.remove('active');
    contentFavorite.classList.remove('active');
    contentCategory.classList.remove('active');
}else if(checkValue = [2]){
    contentAll.classList.add('active');
    contentFavorite.classList.add('active');
    contentCategory.classList.remove('active');
}else if(checkValue = [3]){
    contentAll.classList.add('active');
    contentFavorite.classList.remove('active');
    contentCategory.classList.add('active');
}