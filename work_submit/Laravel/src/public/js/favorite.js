document.addEventListener('DOMContentLoaded', () => {
  const favIcon = document.getElementById('fav_icon');

  if (favIcon) {

    const productId = favIcon.dataset.productId;
    const csrfToken = document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute('content');

    let isProcessing = false;

    favIcon.addEventListener('click', async () => {
      if (isProcessing) return;

    const isFavorited = favIcon.dataset.favorited === 'true';

    isProcessing = true;

    try {
        const response = await fetch(`/products/${productId}/favorite`, {
          method: isFavorited ? 'DELETE' : 'GET', 
          headers: {'X-CSRF-TOKEN': csrfToken,},
        });

        if (!response.ok) {
          throw new Error('Network response was not ok');
        }

        favIcon.classList.toggle('fav_on');
        favIcon.dataset.favorited = (!isFavorited).toString();

      } catch (error) {
        alert('お気に入り処理に失敗しました');
        console.error(error);
      } finally {
        isProcessing = false;
      }
    });
  }

  const loginBtn = document.getElementById('need_login_btn');

  if (!loginBtn) return;

  loginBtn.addEventListener('click', () => {
    alert('購入するにはログインが必要です。');
  });

});