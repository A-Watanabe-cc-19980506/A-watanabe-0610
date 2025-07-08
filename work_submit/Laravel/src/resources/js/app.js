import './favorite.js';

document.addEventListener("DOMContentLoaded", () => {
    const listBtn = document.getElementById('list');
    const favoriteBtn = document.getElementById('favorite');
    const categoryBtn = document.getElementById('category');

    const listContent = document.getElementById('list_content');
    const favoriteContent = document.getElementById('favorite_content');
    const categoryContent = document.getElementById('category_content');

    if (!listBtn || !favoriteBtn || !categoryBtn) {
        console.warn("★ タブ用のボタンが見つかりませんでした。");
        return;
    }

    if (!listContent || !favoriteContent || !categoryContent) {
        console.warn("★ タブ用の表示エリアが見つかりませんでした。");
        return;
    }

    const switchTab = (active) => {
        listContent.style.display = (active === 'list') ? 'block' : 'none';
        favoriteContent.style.display = (active === 'favorite') ? 'block' : 'none';
        categoryContent.style.display = (active === 'category') ? 'block' : 'none';
    };

    listBtn.addEventListener("change", () => switchTab('list'));
    favoriteBtn.addEventListener("change", () => switchTab('favorite'));
    categoryBtn.addEventListener("change", () => switchTab('category'));

    if (listBtn.checked) {
        switchTab('list');
    } else if (favoriteBtn.checked) {
        switchTab('favorite');
    } else if (categoryBtn.checked) {
        switchTab('category');
    }
});

