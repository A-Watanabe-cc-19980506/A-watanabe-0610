const fav_btn = document.querySelector('.material-symbols-outlined');
const product_id = document.querySelector('.product_id').dataset.product_id;

//クリックイベントに応じてお気に入り削除・登録
fav_btn.addEventListener('click', async () => {

    fetch('favorite',{
      method: 'POST',
      headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json' },            
      body: JSON.stringify({ 
        product_id: product_id,
      })
    })

    .then(response => response.json())
    .then(data => {
      if (data.status === 'added') {
        fav_btn.classList.add('fav_on'); 
      } else if (data.status === 'removed') {
        fav_btn.classList.remove('fav_on'); 
      } else {
        throw new Error('不明なステータス');
      }
    })
    .catch(error => {
      console.error(error);
      fav_btn.classList.toggle('active');
    });
  });