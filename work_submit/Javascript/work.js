//ハンバーガー内リンククリックでメニュー非表示
const clickLink1 = document.getElementsByClassName('nav_item')[3];
const clickLink2 = document.getElementsByClassName('nav_item')[4];
const clickLink3 = document.getElementsByClassName('nav_item')[5];

const checkbox = document.getElementById('menu_input');

clickLink1.addEventListener('click', () => {
    checkbox.checked = false;
});

clickLink2.addEventListener('click', () => {
    checkbox.checked = false;
});

clickLink3.addEventListener('click', () => {
    checkbox.checked = false;
});

//work3 スクロールイベントで表示
window.addEventListener('scroll', function(){
    const scroll = window.scrollY; 
    const content = document.querySelectorAll('.contents');

    content.forEach(function(contents){
        const distanceToContents = contents.offsetTop;
        if(scroll > distanceToContents){
            contents.classList.add('is-active');
        }
    });
});

// work5 ボタンクリックで要素を表示・非表示
const buttonList = document.querySelectorAll('.select_button');

const infoList = document.querySelectorAll('.info_div');

infoList[0].classList.add('show');

function hideDiv(){
    infoList.forEach(function(info){
        info.classList.remove('show');
    })
};

buttonList.forEach(function(button, i){
    button.addEventListener('click', () => {
        hideDiv();
        infoList[i].classList.add('show');
    })
});