document.addEventListener('DOMContentLoaded', () => {
    // どのタブ押されたか判断
    const listTab = document.getElementById('list');
    const favoriteTab = document.getElementById('favorite');
    const categoryTab = document.getElementById('category');
    // 表示を切り替える対象のもの
    const listContent = document.getElementById('list_content');
    const favoriteContent = document.getElementById('favorite_content');
    const categoryContent = document.getElementById('category_content');
   
    // 商品一覧タブ
    listTab.addEventListener('change', () => {
        listContent.style.display = 'block';
        favoriteContent.style.display = 'none';
        categoryContent.style.display = 'none';
    });

    // お気に入りタブ
    favoriteTab.addEventListener('change', () => {
        listContent.style.display = 'none';
        categoryContent.style.display = 'none';
        favoriteContent.style.display = 'block';
    });

    // カテゴリタブ
    categoryTab.addEventListener('change', () => {
        listContent.style.display = 'none';
        favoriteContent.style.display = 'none';
        categoryContent.style.display = 'block';
    });



});

