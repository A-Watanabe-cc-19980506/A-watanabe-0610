const sampleText = document.getElementById('sample_text');
sampleText.classList.add('red_text');

const test = document.getElementById('invisible');

test.style.display = "none";
test.style.visibility = "hidden";

const btn = document.getElementById("showAlert");
btn.addEventListener('click', () => {
  alert('ボタンをクリックしました');
});

// 関数を定義
const changeText = (target,text) => {
    target.innerHTML = text;
  }  
  // 変数を定義
  const targetObject = document.getElementById('target_text');
  // clickイベントを付与
  targetObject.addEventListener('click', () => {
    changeText(targetObject,'after')
  }, false);

  
//イベントを指定する-実践編 hands-on  
  // 関数を定義
const changeColor = (target,color) => {
  target.style.backgroundColor = color;
}
// 変数を定義
const targetDiv = document.getElementById('target_div');
// clickイベントを付与
targetDiv.addEventListener('click', () => {
  changeColor(targetDiv,'red')
}, false);