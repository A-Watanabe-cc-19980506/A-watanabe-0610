// お気に入りボタン定義
const favoriteBtn = document.getElementById('fav_icon');
// リクエスト中かどうかを示すフラグ
let isFetching = false;
// お気に入りボタンクリック
favoriteBtn.addEventListener("click", async(event) =>{
    if(isFetching){
        return;
    }

    isFetching = true;
    favoriteBtn.disabled = true;
    
    try {
        const product = document.getElementById('hidden_product_id');
        const productId = product.dataset.productId;
        const response = await fetch('favorite', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ product_id: productId })
        });

        if (response.ok) {
            event.target.classList.toggle('fav_on');
        } else {
            console.error('お気に入り登録に失敗しました。');
        }
    }finally{
        isFetching = false;
        favoriteBtn.disabled = false;
    }
});