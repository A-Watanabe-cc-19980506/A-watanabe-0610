const indexTitle = document.getElementById('index_title');
const indexFav = document.getElementById('index_fav');
const indexCategory = document.getElementById('index_category');
const listProduct = document.getElementById('list_product');
const listFav = document.getElementById('list_favorite');
const listCategory = document.getElementById('list_category');

indexTitle.addEventListener('mouseover',() => {
  if (!indexTitle.classList.contains('underline')){
    indexTitle.classList.add('gray_area');
  }
});

indexTitle.addEventListener('mouseleave',() => {
  if (!indexTitle.classList.contains('underline')){
    indexTitle.classList.remove('gray_area');
  }
});

indexTitle.addEventListener('click',() => {
  if (!indexTitle.classList.contains('underline')){
    listProduct.style.display = null;
    listFav.style.display= 'none';
    listCategory.style.display ='none';
    indexTitle.classList.add('underline');
    indexTitle.classList.remove('gray_area');
    indexFav.classList.remove('underline');
    indexCategory.classList.remove('underline');
  }
});

indexFav.addEventListener('mouseover',() => {
  if (!indexFav.classList.contains('underline')){
    indexFav.classList.add('gray_area');
  }
});

indexFav.addEventListener('mouseleave',() => {
  if (!indexFav.classList.contains('underline')){
    indexFav.classList.remove('gray_area');
  }
});

indexFav.addEventListener('click',() => {
  if (!indexFav.classList.contains('underline')){
    listProduct.style.display = 'none';
    listFav.style.display = null;
    listCategory.style.display ='none';
    indexFav.classList.add('underline');
    indexFav.classList.remove('gray_area');
    indexTitle.classList.remove('underline');
    indexCategory.classList.remove('underline');
  }
});

indexCategory.addEventListener('mouseover',() => {
  if (!indexCategory.classList.contains('underline')){
    indexCategory.classList.add('gray_area');
  }
});

indexCategory.addEventListener('mouseleave',() => {
  if (!indexCategory.classList.contains('underline')){
    indexCategory.classList.remove('gray_area');
  }
});

indexCategory.addEventListener('click',() => {
  if (!indexCategory.classList.contains('underline')){
    listProduct.style.display = 'none';
    listFav.style.display= 'none';
    listCategory.style.display =null;
    indexCategory.classList.add('underline');
    indexCategory.classList.remove('gray_area');
    indexFav.classList.remove('underline');
    indexTitle.classList.remove('underline');
  }
});