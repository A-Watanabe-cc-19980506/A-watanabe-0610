// ウィンドウのスクロールイベントをリスニングし、.explain_inner要素の表示を制限する
window.addEventListener("scroll", () => {
    // .explain_inner要素の位置を取得
    const triggerPosition = document.querySelector('.explain_inner').getBoundingClientRect().top;
    // ブラウザの高さ取得
    const windowHeight = window.innerHeight
    // .explain_inner要素がビューポートに入った場合
    if (triggerPosition < windowHeight) {
        // 全ての.explain_inner要素にshowクラスを追加する
        const texts = document.querySelectorAll('.explain_inner')
        for (let i = 0; i < texts.length; i++) {
            texts[i].classList.add('show')
        }
    }
})

// ボタン要素を取得
const select1 = document.querySelector('.select_1')
const select2 = document.querySelector('.select_2')
const select3 = document.querySelector('.select_3')
//各フルーツ要素を取得
const orange = document.querySelector('#orange')
const grape = document.querySelector('#grape')
const strawberry = document.querySelector('#strawberry')

const classNameHide = 'slider_div_hide'
// select1がクリックされたときの処理
select1.addEventListener('click', () => {
    // orangeを表示し、他の要素を非表示にする
    orange.classList.remove(classNameHide)

    grape.classList.add(classNameHide)
    strawberry.classList.add(classNameHide)
})
// select2がクリックされたときの処理
select2.addEventListener('click', () => {
    // grapeを表示し、他の要素を非表示にする
    grape.classList.remove(classNameHide)

    orange.classList.add(classNameHide)
    strawberry.classList.add(classNameHide)
})
// select3がクリックされたときの処理
select3.addEventListener('click', () => {
    // strawberryを表示し、他の要素を非表示にする
    strawberry.classList.remove(classNameHide)

    orange.classList.add(classNameHide)
    grape.classList.add(classNameHide)
})

const checkbox = document.querySelector('#nav-input')
const navContents = document.querySelectorAll('.link_contact')
//ナビゲーションコンテンツがクリックされたときに、関連するチェックボックスの状態を非チェックに変更する
for (let i = 0; i < navContents.length; i++) {
    navContents[i].addEventListener('click', () => {
        // チェックボックスの状態を変更する
        checkbox.checked = false
    })
}