window.onpageshow = function(event) {
    const tabItems = document.querySelectorAll('input[name="tab_item"]');
    const tabContents = {
        list: document.getElementById('list_content'),
        favorite: document.getElementById('favorite_content'),
        category: document.getElementById('category_content')
    };

    const path = window.location.pathname;
    const categoryMatch = path.match(/\/product\/category\/(\d+)/);

    let initialTabId;

    if (categoryMatch) {
        // カテゴリタブを表示
        initialTabId = 'category';
        const categoryId = categoryMatch[1];
        document.querySelectorAll('.category-link').forEach(link => link.classList.remove('is-active'));
        const activeLink = document.querySelector(`.category-link[data-category-id="${categoryId}"]`);
        if (activeLink) {
            activeLink.classList.add('is-active');
        }
    } else {
        //sessionStorageから復元
        initialTabId = sessionStorage.getItem('lastTabId') || 'list';
    }
    
    // `initialTabId`チェックし、タブを表示
    const initialRadio = document.getElementById(initialTabId);
    if (initialRadio) {
        initialRadio.checked = true;
    }
    showTab(initialTabId);

    // タブ切り替え時に状態を保存
    tabItems.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                sessionStorage.setItem('lastTabId', this.id);
                showTab(this.id);
            }
        });
    });
    
    // カテゴリリンククリック時に状態を保存
    document.querySelectorAll('.category-link').forEach(link => {
        link.addEventListener('click', function() {
            sessionStorage.setItem('lastTabId', 'category');
        });
    });

    function showTab(tabId) {
        Object.keys(tabContents).forEach(key => {
            if (tabContents[key]) {
                tabContents[key].style.display = 'none';
            }
        });
        if (tabContents[tabId]) {
            tabContents[tabId].style.display = 'block';
        }
    }
};
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id^="fav_icon_"]').forEach(icon => {
        icon.addEventListener('click', function() {
            
            const productId = this.id.replace('fav_icon_', '');
            this.style.pointerEvents = 'none';
            this.style.opacity = '0.5';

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
                    alert('お気に入り解除に失敗しました。');
                })
                .finally(() => {

                    this.style.pointerEvents = 'auto';
                    this.style.opacity = '1';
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
                .then(response => {
                    
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => { 
                    this.classList.add('fav_on'); 
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('お気に入り登録に失敗しました。');
                })
                .finally(() => {
                    // レスポンスが返ってきたら、ボタンを有効化
                    this.style.pointerEvents = 'auto';
                    this.style.opacity = '1';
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