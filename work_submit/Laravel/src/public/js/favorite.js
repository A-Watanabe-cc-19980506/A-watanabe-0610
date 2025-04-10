  const favoriteBtn = document.getElementById('favorite');
  let  isBtnLoading = false;

  if(favoriteBtn){
    favorite.addEventListener('click', () => {
      const productId = favoriteBtn.dataset.productId;
      
      if (isBtnLoading)return;
      isBtnLoading = true;

      fetch('/work/favorites', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify({ product_id: productId }),
      })
      .then(response => response.json())
      .then(data => {
        if (data.favorited) {
          favoriteBtn.classList.add('liked');
        } else {
          favoriteBtn.classList.remove('liked');
        }
      })
      .catch(error => {
        console.error('通信エラー：', error);
      })
      .finally(() =>{
        isBtnLoading = false;
      });
    });
  }
