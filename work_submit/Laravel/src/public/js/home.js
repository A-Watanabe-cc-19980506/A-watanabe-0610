document.addEventListener('DOMContentLoaded', function() {
    // ラジオボタンとコンテンツを取得
    const tabItems = document.querySelectorAll('input[name="tab_item"]');
    const tabContents = {
        list: document.getElementById('list_content'),
        favorite: document.getElementById('favorite_content'),
        category: document.getElementById('category_content')
    };

    // 初期状態：一覧タブを表示
    showTab('list');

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
            .then(response => response.json())
            .then(data => {
                //空のハートに変更
                this.classList.remove('fav_on');
            });
        } else {
            // お気に入り登録
            fetch(`/favorites/${productId}`, { 
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                //赤いハートに変更
                this.classList.add('fav_on');
            });
            }
        });
    });
     // お気に入り登録をすべて取得
    document.querySelectorAll('[id^="fav_icon_"]').forEach(icon => {

        if (icon.dataset.favorited === 'true') {
            icon.classList.add('fav_on');
        }
    })

    document.querySelectorAll('.buy-button').forEach(button => {
        button.addEventListener('click', function(event) {
            // ログイン状態をチェック
            const isLoggedIn = this.dataset.isLoggedIn === 'true';

            if (!isLoggedIn) {
                // ログインしていない場合
                alert('購入するにはログインが必要です。');
                event.preventDefault(); 
            }
        });
    });
});