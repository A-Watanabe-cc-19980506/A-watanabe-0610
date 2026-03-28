document.addEventListener('DOMContentLoaded', () => {

  const listTab = document.getElementById('list');
  const favoriteTab = document.getElementById('favorite');
  const categoryTab = document.getElementById('category');
    
  const listContent = document.getElementById('list_content');
  const favoriteContent = document.getElementById('favorite_content');
  const categoryContent = document.getElementById('category_content');
   
  listTab.addEventListener('change', () => {
    listContent.style.display = 'block';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'none';
  });

  favoriteTab.addEventListener('change', () => {
    listContent.style.display = 'none';
    categoryContent.style.display = 'none';
    favoriteContent.style.display = 'block';
  });

  categoryTab.addEventListener('change', () => {
    listContent.style.display = 'none';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'block';
  });
});