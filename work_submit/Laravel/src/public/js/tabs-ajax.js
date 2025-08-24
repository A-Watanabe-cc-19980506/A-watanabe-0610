document.addEventListener('DOMContentLoaded', () => {
  const tabBar = document.getElementById('dashboard-tabs');
  if (!tabBar) return;

  const labels = [...tabBar.querySelectorAll('.tab_label')];

  const panes = labels.reduce((acc, lb) => {
    const sel = lb.dataset.target;
    const el  = sel ? document.querySelector(sel) : null;
    if (el) acc[sel] = el;
    return acc;
  }, {});

  const hideAll = () => Object.values(panes).forEach(p => p && (p.style.display = 'none'));
  const showPane = (sel) => { hideAll(); if (panes[sel]) panes[sel].style.display = 'block'; };

  const loadInto = async (lb) => {
    const url = lb.dataset.url;
    const sel = lb.dataset.target;
    const pane = panes[sel];
    if (!url || !pane) return;

    if (pane.dataset.loaded === '1') return;
    try {
      const res = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
      });
      if (res.redirected || res.status === 401) {
        pane.innerHTML = '<p>お気に入り機能はログインするとご利用できます。</p>';
        pane.dataset.loaded = '1';
        return;
      }
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const html = await res.text();
      pane.innerHTML = html;
      pane.dataset.loaded = '1';
    } catch {
      pane.innerHTML = '<p>読み込みに失敗しました。</p>';
    }
  };

  labels.forEach(lb => {
    lb.addEventListener('click', async () => {
      const sel = lb.dataset.target;
      showPane(sel);
      await loadInto(lb);
    });
  });

  const initialLabel = labels[0];
  if (initialLabel?.htmlFor) {
    const r = document.getElementById(initialLabel.htmlFor);
    if (r) r.checked = true;
  }
  showPane(initialLabel.dataset.target);
  loadInto(initialLabel);
});
