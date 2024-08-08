//ハンバーガー内リンククリックでメニュー非表示
const clickLink1 = document.getElementsByClassName('nav_item')[3];
const clickLink2 = document.getElementsByClassName('nav_item')[4];
const clickLink3 = document.getElementsByClassName('nav_item')[5];

const checkbox = document.getElementById('bur_input');

clickLink1.addEventListener('click' , () => {
    checkbox.checked = false;
});

clickLink2.addEventListener('click' , () => {
    checkbox.checked = false;
});

clickLink3.addEventListener('click' , () => {
        checkbox.checked = false;
});

//work3 スクロールイベントで表示
window.addEventListener('scroll' , function(){
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    const content = document.querySelectorAll('.contents');

    content.forEach(function(contents){
        const distanceToContents = contents.offsetTop;
        if(scroll > distanceToContents){
            contents.classList.add('is-active');
        }
    });
});

// work5 ボタンクリックで要素を表示・非表示
const btn1 = document.getElementsByClassName('button_1')[0];
const btn2 = document.getElementsByClassName('button_2')[0];
const btn3 = document.getElementsByClassName('button_3')[0];

const click1 = document.getElementsByClassName('info_div')[0];
const click2 = document.getElementsByClassName('info_div')[1];
const click3 = document.getElementsByClassName('info_div')[2];

btn1.addEventListener('click', () => {
    //オレンジ表示
    click1.classList.remove('hide');
    click2.classList.add('hide')
    click3.classList.add('hide')
});

btn2.addEventListener('click', () => {
    //ブドウ表示
    click2.classList.remove('hide');
    click3.classList.remove('hide');
    click1.classList.add('hide');
    click3.classList.add('hide');
});

btn3.addEventListener('click', () => {
    //イチゴ表示
    click1.classList.remove('hide');
    click3.classList.remove('hide');
    click1.classList.add('hide');
    click2.classList.add('hide');
});
