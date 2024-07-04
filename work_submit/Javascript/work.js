/*Contents 1*/
/*スクロールしてきたら要素が動くようにする*/
//クラス名を取得

window.addEventListener('scroll', function(){
    const scroll = window.scrollY; /*scrollY:スクロール量*/
    const windowHeight = window.innerHeight; /*innerHeight:画面の高さ*/
    const scrollFadeIn = document.getElementsByClassName('health_textbox, beauty_textbox, gift_textbox');
    
    scrollFadeIn.forEach(function(fadeIn){
        const distanceToContents = /*何か書く*/
        if(scroll + windowHeight > distanceToContents){
            distanceToContents.classList.add('display');
        }
    });
});


/*Contents 2*/
/*ボタンを押すと表示要素が変わるようにする*/

document.getElementsByClassName('fruits_grape') = 'hidden';
document.getElementsByClassName('fruits_strawberry') = 'hidden';