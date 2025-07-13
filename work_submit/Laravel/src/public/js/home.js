window.addEventListener('DOMContentLoaded', function() {
    
    const listTab = document.getElementById('list');
    const favoriteTab = document.getElementById('favorite');
    const categoryTab = document.getElementById('category');
    const listContent = document.getElementById('list_content');
    const favoriteContent = document.getElementById('favorite_content');
    const categoryContent = document.getElementById('category_content');

     if (!listTab || !favoriteTab || !categoryTab || !listContent || !favoriteContent || !categoryContent) {
        return;
    }

    function toggleContent() {
        listContent.style.display = listTab.checked ? 'block' : 'none';
        favoriteContent.style.display = favoriteTab.checked ? 'block' : 'none';
        categoryContent.style.display = categoryTab.checked ? 'block' : 'none';
    }

    toggleContent();

    [listTab, favoriteTab, categoryTab].forEach(tab => {
        tab.addEventListener('change', toggleContent);
    });
    
});

