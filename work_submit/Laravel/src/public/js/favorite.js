const favoriteBtn = document.querySelector('.favorite');
favoriteBtn.addEventListener('click', async(e)=>{
    const clickedEl = e.target
    clickedEl.classList.toggle('liked')
    const productId = document.getElementsByName("product_id")[0].value;
    const res = await fetch("/user/product/favorite",{
        method: 'POST',
        headers:{
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({product_id: productId})
    })
    .then((response) => {
        if(!response.ok){
            ()=>alert('error')
        }
    })
    .catch(
        ()=>alert('error')
    )
})