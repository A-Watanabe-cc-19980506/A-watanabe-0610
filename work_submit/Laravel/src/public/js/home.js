const tabList = document.getElementsByClassName('tab-label');

const listContent = document.getElementById('list-content'); 
const favoriteContent = document.getElementById('favorite-content'); 
const categoryContent = document.getElementById('category-content'); 

tabList[0].addEventListener('click', function(){
    listContent.style.display = 'block';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'none';
});

tabList[1].addEventListener('click', function(){
    listContent.style.display = 'none';
    favoriteContent.style.display = 'block';
    categoryContent.style.display = 'none';
});

tabList[2].addEventListener('click', function(){
    listContent.style.display = 'none';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'block';
});