document.addEventListener('DOMContentLoaded', () => {
    const likeButton = document.querySelector('.material-symbols-outlined');
    likeButton.addEventListener('click', async (e) => {
        //クリックされた要素を取得しています。
        const clickedEl = e.target
        //クリックされた要素にfav_onというクラスがあれば削除し、なければ付与します。これにより星の色の切り替えができます。      
        clickedEl.classList.toggle('fav_on')
        //商品のidを取得しています。
        const Fav_iconId = e.target.id
        //fetchメソッドを利用し、バックエンドと通信します。非同期処理のため、画面がかくついたり、真っ白になることはありません。
        const res = await fetch('/products/{$product}', {
            //リクエストメソッドはPOST
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            //バックエンドにいいねをした記事のidを送信します。
            body: JSON.stringify({
                product_id: product_id
            })
                .then((res) => res.json())
        })
    })
};