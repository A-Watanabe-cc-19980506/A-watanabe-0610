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
        const isFav_on = document.getElementsByClassName('fav_on')[0];
        console.log(isFav_on);
        if(!isFav_on){
            const response = await fetch(productId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
    
            if (response.ok) {
                event.target.classList.add('fav_on');
            } else {
                console.error('お気に入り登録に失敗しました。');
            }
        }else{
            const response = await fetch(productId, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
    
            if (response.ok) {
                event.target.classList.remove('fav_on');
            } else {
                console.error('お気に入り削除に失敗しました。');
            }
        }
    }finally{
        isFetching = false;
        favoriteBtn.disabled = false;
    }
});