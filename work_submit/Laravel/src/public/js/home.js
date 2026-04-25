const tabs = document.getElementsByClassName('tab-btn');

const listContent = document.getElementById('list_content');
const favoriteContent = document.getElementById('favorite_content');
const categoryContent = document.getElementById('category_content');

for (let i = 0; i < tabs.length; i++) {

    tabs[i].addEventListener('click', function(){

        for (let j = 0; j < tabs.length; j++) {
            tabs[j].classList.remove('active');
        }

        this.classList.add('active');
        
        listContent.style.display = 'none';
        favoriteContent.style.display = 'none';
        categoryContent.style.display = 'none';

        // 表示切替
        if (i === 0) listContent.style.display = 'block';
        if (i === 1) favoriteContent.style.display = 'block';
        if (i === 2) categoryContent.style.display = 'block';

    });

}