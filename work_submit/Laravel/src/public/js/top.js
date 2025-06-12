// タブの一覧を取得
const tabList = document.getElementsByClassName('tab_label');

// 各コンテンツを取得
const listContent = document.getElementById('list_content');
const favoriteContent = document.getElementById('favorite_content');
const categoryContent = document.getElementById('category_content');
listContent.style.display = 'block';
favoriteContent.style.display = 'none';
categoryContent.style.display = 'none';

// clickイベント:コンテンツの表示/非表示切り替え
tabList[0].addEventListener('click', function () {
    listContent.style.display = 'block';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'none';
});

tabList[1].addEventListener('click', function () {
    listContent.style.display = 'none';
    favoriteContent.style.display = 'block';
    categoryContent.style.display = 'none';
});

tabList[2].addEventListener('click', function () {
    listContent.style.display = 'none';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'block';
});
