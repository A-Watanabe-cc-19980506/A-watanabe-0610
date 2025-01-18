const favoriteBtn = document.querySelector('.material-symbols-outlined');
const productId = document.querySelector('.product_id').dataset.product_id;

favoriteBtn.addEventListener('click', async () => {
    let status;

    if(favoriteBtn.classList.contains('favorited')){
        favoriteBtn.classList.remove('favorited');
        status = 0;
    }else{
        favoriteBtn.classList.add('favorited');
        status = 1;
    }

    const response = await fetch(
        'favorite',
        {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json' },            
            body: JSON.stringify({ 
                product_id: productId,
                status: status
            })
        }
    );
    console.log(response.json());
    // const result = document.querySelector('#result');
    // result.innerHTML += 
    // `ステータス：${response.status} （${response.statusText}）`;
});