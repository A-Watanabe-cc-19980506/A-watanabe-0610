document.addEventListener('DOMContentLoaded', function() {

    const tabItems = document.querySelectorAll('input[name="tab_item"]');
    const tabContents = {
        list: document.getElementById('list_content'),
        favorite: document.getElementById('favorite_content'),
        category: document.getElementById('category_content')
    };

    const path = window.location.pathname;
    const categoryMatch = path.match(/\/product\/category\/(\d+)/);

    let initialTabId = 'list';
    if (categoryMatch) {
        initialTabId = 'category';
        
        const categoryRadio = document.getElementById('category');
        if (categoryRadio) {
            categoryRadio.checked = true;
        }

        const categoryId = categoryMatch[1];
        document.querySelectorAll('.category-link').forEach(link => {
            link.classList.remove('is-active');
        });
        const activeLink = document.querySelector(`.category-link[data-category-id="${categoryId}"]`);
        if (activeLink) {
            activeLink.classList.add('is-active');
        }
    } else {
        const listRadio = document.getElementById('list');
        if (listRadio) {
            listRadio.checked = true;
        }

        document.querySelectorAll('.category-link').forEach(link => {
            link.classList.remove('is-active');
        });
        const allCategoryLink = document.querySelector('.category-link[data-category-id="all"]');
        if (allCategoryLink) {
            allCategoryLink.classList.add('is-active');
        }
    }

    // 決定した初期タブを表示する
    showTab(initialTabId);

    tabItems.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                showTab(this.id);
            }
        });
    });

    // 指定されたタブを表示する関数
    function showTab(tabId) {
        // すべてのコンテンツを非表示
        Object.keys(tabContents).forEach(key => {
            if (tabContents[key]) {
                tabContents[key].style.display = 'none';
            }
        });

        // 指定されたタブコンテンツを表示
        if (tabContents[tabId]) {
            tabContents[tabId].style.display = 'block';
        }
    }

    document.querySelectorAll('[id^="fav_icon_"]').forEach(icon => {
        icon.addEventListener('click', function() {
            // idから商品IDを抽出
            const productId = this.id.replace('fav_icon_', '');

            //filled（赤）かどうかをチェック
            const isFavorited = this.classList.contains('fav_on');

            if (isFavorited) {
                // お気に入り解除
                fetch(`/favorites/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    //空のハートに変更
                    this.classList.remove('fav_on');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('お気に入り解除に失敗しました');
                });
            } else {
                // // お気に入り登録
                fetch(`/favorites`, { 
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // 赤いハートに変更
                    this.classList.add('fav_on');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('お気に入り登録に失敗しました');
                });
            }
        });
    });

     // お気に入り登録をすべて取得
    document.querySelectorAll('[id^="fav_icon_"]').forEach(icon => {
        if (icon.dataset.favorited === 'true') {
            icon.classList.add('fav_on');
        }
    });

    // ログイン状態チェック
    document.querySelectorAll('.buy-button').forEach(button => {
        button.addEventListener('click', function(event) {
            //ログイン状態をチェック
            const isLoggedIn = this.dataset.isLoggedIn === 'true';

            if (!isLoggedIn) {
                // ログインしていない場合
                alert('購入するにはログインが必要です。');
                event.preventDefault(); 
            }
        });
    });
});
