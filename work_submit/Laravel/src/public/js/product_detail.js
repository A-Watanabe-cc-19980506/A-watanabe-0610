document.addEventListener('DOMContentLoaded', () => {
  const btn  = document.getElementById('fav_btn');
  const icon = document.getElementById('fav_icon');
  if (!btn || !icon) return;

  const token = document.querySelector('meta[name="csrf-token"]')?.content;
  const url   = btn.dataset.url;

  btn.addEventListener('click', async () => {
    try {
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
        },
        credentials: 'same-origin',
      });

      if (res.status === 401 || res.redirected) {
        window.location.href = '/login';
        return;
      }
      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const data = await res.json();
      icon.classList.toggle('fav_on', !!data.isFav);
      btn.setAttribute('aria-pressed', data.isFav ? 'true' : 'false');
    } catch (e) {
      alert('お気に入りの更新に失敗しました。');
    }
  });
});
