const favoritebtn = document.getElementById('favorite-icon');
const productId = favoritebtn.dataset.productId;

favoritebtn.addEventListener('click',function(){
    if (favoritebtn.classList.contains('processing')) return; 

    favoritebtn.classList.add('processing');
    fetch('/favorite',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },
        body:JSON.stringify({product_id:productId})
    })
    .then(Response=>Response.json())
    .then(data=>{
        if(data.status === 'added'){
            favoritebtn.classList.add('active');
        }else if(data.status ==='removed'){
            favoritebtn.classList.remove('active');
        }
    })
    .finally(() => {
        favoritebtn.classList.remove('processing');
    })
    .catch(error => console.error('エラー:',error));
});
