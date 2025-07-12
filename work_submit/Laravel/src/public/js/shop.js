document.addEventListener('DOMContentLoaded', function(){
    const productButton = document.getElementById('product');
    const favoriteButton = document.getElementById('favorite');
    const categoryButton = document.getElementById('category');

    const productSection = document.getElementById('product_section');
    const favoriteSection = document.getElementById('favorite_section');
    const categorySection = document.getElementById('category_section');

    function radioSelection(){
        if (productButton.checked) {
            productSection.style.display = 'flex';
            favoriteSection.style.display = 'none';
            categorySection.style.display = 'none';
        }else if (favoriteButton.checked){
            productSection.style.display = 'none';
            favoriteSection.style.display = 'flex';
            categorySection.style.display = 'none';
        } else {
            productSection.style.display = 'none';
            favoriteSection.style.display = 'none';
            categorySection.style.display = 'flex';
        }
    }

    const radioButtons = [productButton, favoriteButton, categoryButton];

    radioButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            radioSelection();
        });
    });
    radioSelection();
});
