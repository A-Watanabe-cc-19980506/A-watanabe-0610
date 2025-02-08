





const changeText = (target,text) => {
    target.innerHTML = text;
}
const targetObject =document.getElementById('target_text');
targetObject.addEventListener('click', () =>{
    changeText(targetObject,'after')
}, false);
