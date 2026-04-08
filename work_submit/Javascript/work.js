//単元2//
window.addEventListener("load", () => {
  textAppear();
  circleAppear();

});

const top_text = document.getElementsByClassName("top_text");

function textAppear() {
  top_text[0].classList.add("top_text_after");
}

const circleAppear1 = document.getElementsByClassName("title_bg");
const titleAppear1 = document.getElementsByClassName("circle_title");

function circleAppear() {
  circleAppear1[0].classList.add("bg_color_1");
  circleAppear1[1].classList.add("bg_color_2");
  circleAppear1[2].classList.add("bg_color_3");
  titleAppear1[0].classList.add("circle_title_after1");
  titleAppear1[1].classList.add("circle_title_after2");
  titleAppear1[2].classList.add("circle_title_after3");
}

window.addEventListener("scroll", () => {
  explainAppear();
});

const explainAppear1 = document.querySelectorAll(".content_text");

function explainAppear() {
  explainAppear1[0].classList.add("content_text_after");
  explainAppear1[1].classList.add("content_text_after");
  explainAppear1[2].classList.add("content_text_after");
  explainAppear1[3].classList.add("content_text_after");
  explainAppear1[4].classList.add("content_text_after");
  explainAppear1[5].classList.add("content_text_after");
  explainAppear1[6].classList.add("content_text_after");
  explainAppear1[7].classList.add("content_text_after");
  explainAppear1[8].classList.add("content_text_after");
  explainAppear1[9].classList.add("content_text_after");
  explainAppear1[10].classList.add("content_text_after");
  explainAppear1[11].classList.add("content_text_after");
  explainAppear1[12].classList.add("content_text_after");
  explainAppear1[13].classList.add("content_text_after");
  
}

//単元5//
//クリックするとスライドの非表示を切り替える1をクリックすると1を表示、2,3を非表示//
//select1を宣言右

const btn1 =document.getElementsByClassName("select_1")[0];

const btn2 =document.getElementsByClassName("select_2")[0];

const btn3 =document.getElementsByClassName("select_3")[0]

//const btn3 =document.getElementsByClassName(".select_button")[2];

const slider1 =document.getElementsByClassName("slider_div")[0];

console.log(slider1);

const slider2 =document.getElementsByClassName("slider_div")[1];

const slider3 =document.getElementsByClassName("slider_div")[2];

//非表示用のclassを追加するのか削除するのか、表示用classを追加するのか削除するのか//
//オレンジを表示する場合、hideクラスをオレンジの場合は削除、グレープの場合は追加//
btn1.addEventListener("click" ,function(){
  slider1.classList.remove("slider_div_hide");
  slider2.classList.add("slider_div_hide");
  slider3.classList.add("slider_div_hide");
});

btn2.addEventListener("click" ,function(){
  slider1.classList.add("slider_div_hide");
  slider2.classList.remove("slider_div_hide");
  slider3.classList.add("slider_div_hide");
});

btn3.addEventListener("click" ,function(){
  slider1.classList.add("slider_div_hide");
  slider2.classList.add("slider_div_hide");
  slider3.classList.remove("slider_div_hide");
});

//ハンバーガー　1 2 3のいずれかをクリックしたらマスクを消す挙動を作成//

//const return1 = document=.getElementsByClassName("");

  //return1.addEventListener("click" ,function(){
    //(ハンバーガーにあるメニュー欄1,2,3).remove(黒マスク);
//});
//クリックした際にチェックボックスのチェックがfalseになるように挙動を操作する
//document.getElementById("nav-input").checked = false


const return1 =document.getElementsByClassName("grobal_link")[0];

const return2 =document.getElementsByClassName("grobal_link")[1];

const return3 =document.getElementsByClassName("grobal_link")[2];

//console.log(return2);

const blackf =document.getElementById("nav-input");

//console.log(blackf);

return1.addEventListener("click" ,function(){
  blackf.checked=false;
})

return2.addEventListener("click" ,function(){
  blackf.checked=false;
})

return3.addEventListener("click" ,function(){
  blackf.checked=false;
})