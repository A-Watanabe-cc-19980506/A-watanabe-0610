document.addEventListener('DOMContentLoaded', () => {

  const listTab = document.getElementById('list');
  const favoriteTab = document.getElementById('favorite');
  const categoryTab = document.getElementById('category');
    
  const listContent = document.getElementById('list_content');
  const favoriteContent = document.getElementById('favorite_content');
  const categoryContent = document.getElementById('category_content');
   
  const showContent = (target) => {

    listContent.style.display = 'none';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'none';

    target.style.display = 'block';
  };

  listTab.addEventListener('change', () => showContent(listContent));
  favoriteTab.addEventListener('change', () => showContent(favoriteContent));
  categoryTab.addEventListener('change', () => showContent(categoryContent));

});