/*果物紹介*/

document.getElementById("orange_button").onclick = function() {
	// hideコンテンツの取得
	const hidden_orange_introduction = document.getElementById('hidden_orange_introduction');
	const hidden_grape_introduction = document.getElementById('hidden_grape_introduction');
	const hidden_strawberry_introduction = document.getElementById('hidden_strawberry_introduction');
	
	// displayのプロパティを変更
	hidden_orange_introduction.style.display = 'flex';
	hidden_grape_introduction.style.display = 'none';
	hidden_strawberry_introduction.style.display = 'none';
};

document.getElementById("grape_button").onclick = function() {
	const hidden_orange_introduction = document.getElementById('hidden_orange_introduction');
	const hidden_grape_introduction = document.getElementById('hidden_grape_introduction');
	const hidden_strawberry_introduction = document.getElementById('hidden_strawberry_introduction');
	
	hidden_orange_introduction.style.display = 'none';
	hidden_grape_introduction.style.display = 'flex';
	hidden_strawberry_introduction.style.display = 'none';
};

document.getElementById("strawberry_button").onclick = function() {
	const hidden_orange_introduction = document.getElementById('hidden_orange_introduction');
	const hidden_grape_introduction = document.getElementById('hidden_grape_introduction');
	const hidden_strawberry_introduction = document.getElementById('hidden_strawberry_introduction');
	
	hidden_orange_introduction.style.display = 'none';
	hidden_grape_introduction.style.display = 'none';
	hidden_strawberry_introduction.style.display = 'flex';
};


/*フェードイン*/

/*トップタイトル
window.addEventListener("load", function() {
	const title = document.getElementsByClassName("fadein_title");

	title[0].classList.add('fade_in');

},false);
*/

$(document).ready( function(){
    $('.fadein_title').toggleClass('fade_in');
    $(this).toggleClass('active');
});


/*健康*/

//サークル
window.addEventListener("load", function() {
	const health_circle = document.getElementsByClassName("fadein_health_circle");

	health_circle[0].classList.add('fade_in');

},false);

//本文
document.addEventListener("scroll", function () {
	const health_text = document.getElementsByClassName("fadein_health_text");
	const t = pageYOffset;

	if(t > 40){
	health_text[0].classList.add('fade_in');
    };
},false);


/*美容*/

//サークル
window.addEventListener("load", function() {
	const beauty_circle = document.getElementsByClassName("fadein_beauty_circle");

	beauty_circle[0].classList.add('fade_in');

},false);

//本文
document.addEventListener("scroll", function () {
	const beauty_text = document.getElementsByClassName("fadein_beauty_text");
	const t = pageYOffset;

	if(t > 40){
	beauty_text[0].classList.add('fade_in');
    };
},false);


/*贈品*/

//サークル
window.addEventListener("load", function() {
	const gift_circle = document.getElementsByClassName("fadein_gift_circle");

	gift_circle[0].classList.add('fade_in');

},false);

//本文
document.addEventListener("scroll", function () {
	const gift_text = document.getElementsByClassName("fadein_gift_text");
	const t = pageYOffset;

	if(t > 40){
	gift_text[0].classList.add('fade_in');
    };
},false);


function switchByWidth(){
	const header = document.getElementById('header');
	const hamburger = document.getElementById('hamburger');

    if (window.matchMedia('(max-width: 400px)').matches) {
        //スマホ
		header.style.display = 'none';
		hamburger.style.display = 'block';

    } else if (window.matchMedia('(min-width: 400px)').matches) {
        //PC
		header.style.display = 'flex';
		hamburger.style.display = 'none';
    }
}

window.onload = switchByWidth;
window.onresize = switchByWidth;

$(function() {
  $('#hamburger').click(function() {
    // メニューの開閉状態切り替え
    $('#information_div_ham').toggleClass('open');
    $(this).toggleClass('active');
	$('.open_bg_ham').toggleClass('open');
    $(this).toggleClass('active');
  });
});