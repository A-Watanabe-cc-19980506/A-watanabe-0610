document.addEventListener('DOMContentLoaded', () => {
    // どのタブ押されたか判断
    const listTab = document.getElementById('list');
    const favoriteTab = document.getElementById('favorite');
    const categoryTab = document.getElementById('category');
    // 表示を切り替える対象のもの
    const listContent = document.getElementById('list_content');
    const favoriteContent = document.getElementById('favorite_content');
    const categoryContent = document.getElementById('category_content');
    // お気に入り関連
    const favoriteTabLabel = document.getElementById('favorite_tab');
    const favoriteMessage = document.getElementById('favorite_message');
    const favoriteList = document.getElementById('favorite_list');
    const productItems = document.querySelectorAll('.product_item');
    const favoriteEmptyMessage = document.getElementById('favorite_empty_message');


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

        // ログインしてるかチェック
        const isLoggedIn = favoriteTabLabel.dataset.loggedIn === 'true';

        // 未ログインの場合
        if (!isLoggedIn) {
            favoriteMessage.style.display = 'block';
            favoriteList.innerHTML = '';
            return;
        }

        favoriteMessage.style.display = 'none';
        favoriteList.innerHTML = '';
        let hasFavorite = false;


        // ログインしている場合
        productItems.forEach(item => {
            if (item.dataset.favorited === 'true') {
                hasFavorite = true;
                favoriteList.appendChild(item.cloneNode(true));
            }
        });

        if (!hasFavorite) {
            favoriteEmptyMessage.style.display = 'block';
        } else {
            favoriteEmptyMessage.style.display = 'none';
        }
    });

    // カテゴリタブ
    categoryTab.addEventListener('change', () => {
        listContent.style.display = 'none';
        favoriteContent.style.display = 'none';
        categoryContent.style.display = 'block';
    });



});

