const tabList = document.getElementsByClassName('tab_label');

// 各コンテンツを取得
const listContent = document.getElementById('list_content'); 
const favoriteContent = document.getElementById('favorite_content'); 
const categoryContent = document.getElementById('category_content'); 

// clickイベント:コンテンツの表示/非表示切り替え
tabList[0].addEventListener('click', function(){
    listContent.classList.remove ('hidden');
    favoriteContent.classList.add ('hidden');
    categoryContent.classList.add  ('hidden');

    listContent.classList.add ('horizontal');
    favoriteContent.classList.remove ('horizontal');
    categoryContent.classList.remove  ('horizontal');
});

tabList[1].addEventListener('click', function(){
    listContent.classList.add ('hidden');
    favoriteContent.classList.remove  ('hidden');
    categoryContent.classList.add  ('hidden');

    listContent.classList.remove ('horizontal');
    favoriteContent.classList.add ('horizontal');
    categoryContent.classList.remove  ('horizontal');
});

tabList[2].addEventListener('click', function(){
    listContent.classList.add  ('hidden');
    favoriteContent.classList.add  ('hidden');
    categoryContent.classList.remove  ('hidden');

    listContent.classList.remove ('horizontal');
    favoriteContent.classList.remove ('horizontal');
    categoryContent.classList.add  ('horizontal');
});