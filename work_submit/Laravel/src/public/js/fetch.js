const fav_icon = document.getElementById('fav_icon');

fav_icon.addEventListener('click',async(e)=>{
    const clickedEl = e.target

    clickedEl.classList.toggle('fav_on')

    const productId = document.getElementById('hidden_product_id').dataset.productId

    fetch('/laravel/favorite',{
        method: 'POST',
        body: JSON.stringify({ product_id: productId }),
        headers:{
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
    })
    .catch(
        ()=>alert('処理が失敗しました。画面を再読み込みし、通信環境の良い場所で再度お試しください。')
    )
})