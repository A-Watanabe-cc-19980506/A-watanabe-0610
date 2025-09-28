(function () {
    const icon = document.getElementById('fav_icon');
    const pidEl = document.getElementById('hidden_product_id');
    if (!icon || !pidEl) return;
  
    const pid = pidEl.dataset.productId;
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  
    icon.addEventListener('click', async () => {
      const pressed = icon.getAttribute('aria-pressed') === 'true';
      const res = await fetch(`/favorites/${pid}`, {
        method: pressed ? 'DELETE' : 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
      });
      if (!res.ok) { alert('お気に入り更新に失敗しました'); return; }
  
      const now = !pressed;
      icon.setAttribute('aria-pressed', now ? 'true' : 'false');
      icon.textContent = now ? 'favorite' : 'favorite_border';
      icon.classList.toggle('fav_on', now);
    });
  })();
  