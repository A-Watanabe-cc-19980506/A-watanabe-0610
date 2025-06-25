window.addEventListener('pageshow', () => {
  // キャッシュから復元された場合（ブラウザバック時など）
  document.getElementById("password").value = "";
});