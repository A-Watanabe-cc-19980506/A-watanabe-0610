function culcNum(x,y,z){
    return x * y * z;
}
console.log(culcNum(3,5,2));


alert("alertです");　/*alertを表示する*/


const resultid = document.getElementById('sample_div');　/*idは1つだからElement単数形*/
console.log(resultid);


const result = document.getElementsByClassName('work_a');　/*classは複数可能だからElements複数形*/
console.log(result[0]);　/*classは何個もあるから[]で何個目のエレメントなのか指定*/


const sampleText = document.getElementById('sample_text');
sampleText.classList.add('red_text');　/*classList.addでclass追加*/
console.log(sampleText);


const HandsOn = document.getElementById('hands-on');
HandsOn.remove();　/*removeで指定した要素を削除（classの場合はclassList.remove）*/
console.log(HandsOn);


const btn = document.getElementById('showAlert');
btn.addEventListener('click', () => {　/*clickイベントが発火したときにアロー関数を実装*/
    alert('ボタンをクリックしました');
});


const changeText = (target,text) => {　/*changeTextという変数に関数(第一引数：targetの中身を第二引数：textの値に書き換える)を定義*/
    target.innerHTML = text;　/*innerHTML：HTML要素の中身を変更するプロパティ(【書き方】指定する要素名.innerHTML)*/
}
const targetObject = document.getElementById('target_text');　/*targetObjectという変数に関数(target_textのエレメントを引き出す)を定義*/
targetObject.addEventListener('click', () => {　/*targetObjectにclickイベントを付与*/
    changeText(targetObject, 'after');　/*第一引数(targetObject=target_textのテキスト)を第二引数(after)の値に書き換える*/
}, false);


const changeColor = (targetDiv,color) => {　/*changeColorという変数に第一引数(targetDiv)の中身を第二引数(Color)に書き換えるという関数を定義*/
    document.getElementById('target_div').style.background = color;　/*target_divのbackgroundをColorという値にするというstyleを付与*/
};
const targetDiv = document.getElementById('target_div');　/*targetDivという変数にtarget_Divを引き渡すという関数を定義*/
targetDiv.addEventListener('click', () => {
    changeColor(targetDiv, 'pink');　/*46で定義した変数にclickしたらpinkにchangeColor(43で定義)するというイベントを付与*/
}, false);


/*　簡単バージョン
const targetDiv = document.getElementById('target_div');
targetDiv.addEventListener('click',() => {
    targetDiv.style.backgroundColor = 'gray';
});
console.log(targetDiv);
*/