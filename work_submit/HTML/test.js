const paragraph = document.getElementsByClassName("disappear")[0];
paragraph.classList.add("hidden");


const btn = document.getElementById("showAlert");
btn.addEventListener('click', () => {
  alert('送信完了');
});

// 関数を定義
const changeText = (target,text) => {
  target.innerHTML = text;
}  
// 変数を定義
const targetObject = document.getElementById('target_text');
// clickイベントを付与
targetObject.addEventListener('click', () => {
  changeText(targetObject,'now')
}, false);

// 関数を定義
const changeColor = () => {
  const targetDiv = document.getElementById(`color`);
  targetDiv.style.backgroundColor ="grey"
}
// 変数を定義
const targetDiv = document.getElementById('color');
// clickイベントを付与
targetDiv.addEventListener(`click`, changeColor);