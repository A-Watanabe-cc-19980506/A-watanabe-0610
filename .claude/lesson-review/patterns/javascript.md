---
last_pr: 1200
---
# JavaScript レビュー指摘事例集

JavaScript学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [ハンバーガーメニューのリンク押下時にメニューが閉じない](#1-ハンバーガーメニューのリンク押下時にメニューが閉じない)
  - [インデントの乱れ](#2-インデントの乱れ)
  - [不要なファイルがPRに混入している](#3-不要なファイルがprに混入している)
  - [相対パスの書き方が冗長または間違っている](#4-相対パスの書き方が冗長または間違っている)
  - [imgタグにalt属性がない](#5-imgタグにalt属性がない)
  - [コメントアウトの残留・不要コードの放置](#6-コメントアウトの残留不要コードの放置)
  - [console.logの消し忘れ](#7-consolelogの消し忘れ)
  - [ループ処理を使わず同じ処理を繰り返している](#8-ループ処理を使わず同じ処理を繰り返している)
  - [スクロールイベントによるフェードインが実装できていない](#9-スクロールイベントによるフェードインが実装できていない)
  - [健康・美容・贈品の円が時間差で表示されない](#10-健康美容贈品の円が時間差で表示されない)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [JavaScript品質](#javascript品質)
  - [命名規則](#命名規則)
  - [CSS・HTML連携](#csshtml連携)
  - [ファイル管理・提出](#ファイル管理提出)

---

## 頻出指摘（Fat-Head）

---

### 1. ハンバーガーメニューのリンク押下時にメニューが閉じない

#### 間違い方

ファイル: `work.js`

```javascript
// NG: ハンバーガーボタンのクリックでメニューの開閉はできているが、
// メニュー項目（「果物のある生活」「果物紹介」「お問い合わせ」）を
// クリックしてもドロワーが閉じない
const hamburger = document.querySelector('.hamburger');
hamburger.addEventListener('click', () => {
  document.querySelector('.drawer').classList.toggle('open');
});
// メニュー項目のクリックイベントが未実装
```

SP画面でメニューを開いてリンクをタップしても画面遷移後もメニューが開いたままになる。

#### 修正案

```javascript
// OK: メニュー項目にもクリックイベントを追加してメニューを閉じる
const hamburger = document.querySelector('.hamburger');
const drawer = document.querySelector('.drawer');
const navLinks = document.querySelectorAll('.drawer a');

hamburger.addEventListener('click', () => {
  drawer.classList.toggle('open');
});

navLinks.forEach(link => {
  link.addEventListener('click', () => {
    drawer.classList.remove('open');
  });
});
```

#### チェックポイント

- SP幅（ドロワーが表示される幅）でハンバーガーアイコンをクリックしてメニューが開くか
- メニュー内の各リンク（「果物のある生活」「果物紹介」「お問い合わせ」）をクリックしてメニューが閉じるか
- 見本サイトと同じ挙動になっているか

---

### 2. インデントの乱れ

#### 間違い方

ファイル: `work.js`

```javascript
// NG: ファイル全体が余分にインデントされている
    const hamburger = document.querySelector('.hamburger');
    hamburger.addEventListener('click', () => {
      // ...
    });

// NG: 不要な空行が多い


const title = document.querySelector('h1');


```

#### 修正案

```javascript
// OK: 左端から始まり、ブロック内は2スペースでインデント
const hamburger = document.querySelector('.hamburger');
hamburger.addEventListener('click', () => {
  // ...
});
```

VS Code の「ドキュメントのフォーマット」で自動整形する。

#### チェックポイント

- ファイル先頭行が不要にインデントされていないか
- 2スペースまたは4スペースで統一されているか
- 意味のない連続空行がないか

---

### 3. 不要なファイルがPRに混入している

#### 間違い方

以下のようなファイルがPRに含まれているケースが多い。

- `training.js` / `training.html` / `training.css`
- 別単元（CSS・Laravel等）の差分
- 空ファイル

#### 修正案

提出前に `git diff` や GitHub のPRプレビューで差分を確認し、不要なファイルを削除してからpushする。

#### チェックポイント

- `training.*` ファイルが差分に含まれていないか
- 別単元のファイルが誤って含まれていないか

---

### 4. 相対パスの書き方が冗長または間違っている

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: 不要なディレクトリが含まれている -->
<link rel="stylesheet" href="../Javascript/work.css">
<img src="../Javascript/img/orange.jpg">

<!-- NG: 見本サイトのURLになっている -->
<img src="https://work.code-strategy.app/img/orange.jpg">
```

#### 修正案

```html
<!-- OK: 同じディレクトリなので相対パスは短く -->
<link rel="stylesheet" href="work.css">
<img src="img/orange.jpg" alt="オレンジの画像">
```

#### チェックポイント

- `href` / `src` が見本サイトのURLや自分のPC内のパスになっていないか
- 同じディレクトリ内のファイルを参照する場合に不要なパスが含まれていないか

---

### 5. imgタグにalt属性がない

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: alt属性がない -->
<img src="img/orange.jpg">
<img src="img/grape.jpg">
```

#### 修正案

```html
<!-- OK: 画像の内容を説明するテキスト -->
<img src="img/orange.jpg" alt="オレンジ">
<img src="img/grape.jpg" alt="ぶどう">
```

#### チェックポイント

- 全 `<img>` タグに `alt` 属性があるか
- `alt` の値が「image」など意味のない文字列になっていないか

---

### 6. コメントアウトの残留・不要コードの放置

#### 間違い方

ファイル: `work.js`

```javascript
// NG: 作業中のコメントアウトが残っている
// const old_implementation = document.querySelector('.old');
// old_implementation.addEventListener('click', () => {
//   // 古い実装
// });

function unusedFunction() {
  // 使われていない関数
}
```

#### 修正案

不要になったコードやコメントアウトは削除する。
「○○から××に変更した」という変更履歴はコミットメッセージに残す。

#### チェックポイント

- 意味のないコメントアウトがないか
- 使われていない変数・関数がないか

---

### 7. console.logの消し忘れ

#### 間違い方

ファイル: `work.js`

```javascript
// NG: デバッグ用のconsole.logが残っている
document.querySelector('.hamburger').addEventListener('click', () => {
  console.log('ハンバーガーがクリックされた');
  console.log(drawer);
  drawer.classList.toggle('open');
});
```

開発中にデバッグ目的で使うのは良いが、提出時には削除する。

#### 修正案

`console.log` を全て削除してから提出する。
VS Code の検索（Ctrl+F）で `console.log` を検索して漏れを確認する。

#### チェックポイント

- ファイル内に `console.log` が残っていないか

---

### 8. ループ処理を使わず同じ処理を繰り返している

#### 間違い方

ファイル: `work.js`

```javascript
// NG: ボタンごとに同じaddEventListenerを3回書いている
const btn0 = document.querySelectorAll('.fruit-btn')[0];
const btn1 = document.querySelectorAll('.fruit-btn')[1];
const btn2 = document.querySelectorAll('.fruit-btn')[2];

btn0.addEventListener('click', () => { showFruit(0); });
btn1.addEventListener('click', () => { showFruit(1); });
btn2.addEventListener('click', () => { showFruit(2); });
```

ボタンの数が固定されており、増減に対応できない。DRY原則（Don't Repeat Yourself）に違反している。

#### 修正案

```javascript
// OK: forEachでまとめて処理
const fruitBtns = document.querySelectorAll('.fruit-btn');

fruitBtns.forEach((btn, index) => {
  btn.addEventListener('click', () => {
    showFruit(index);
  });
});
```

#### チェックポイント

- 同じ構造の `addEventListener` が複数回書かれていないか
- `querySelectorAll` で取得した要素は `forEach` でループできているか

---

### 9. スクロールイベントによるフェードインが実装できていない

#### 間違い方

ファイル: `work.js`

```javascript
// NG: ページ読み込み時に即表示されてしまう（スクロールイベントなし）
document.querySelector('.about-section').style.opacity = '1';
```

「果物のある生活」の説明文がスクロールして表示領域に入ったタイミングでフェードインされるべきところ、ページ読み込み時に即表示されてしまう。

#### 修正案

```javascript
// OK: IntersectionObserverでスクロール位置を検知
const target = document.querySelector('.about-section');

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('fade-in');
    }
  });
});

observer.observe(target);
```

```css
.about-section {
  opacity: 0;
  transition: opacity 0.8s ease;
}
.about-section.fade-in {
  opacity: 1;
}
```

#### チェックポイント

- ページ読み込み直後は「果物のある生活」セクションが非表示（透明）になっているか
- スクロールして当該セクションが画面に入ったタイミングでフェードインされるか
- 見本サイトと同じ挙動になっているか

---

### 10. 健康・美容・贈品の円が時間差で表示されない

#### 間違い方

ファイル: `work.css` / `work.js`

```css
/* NG: 3つの丸が同時に表示される（delayがない） */
.circle-health,
.circle-beauty,
.circle-gift {
  animation: fadeIn 1s forwards;
}
```

見本では3つの丸背景が順番に（時間差で）表示されるが、同時に表示されてしまっている。

#### 修正案

```css
/* OK: animation-delayで時間差を設定 */
.circle-health {
  animation: fadeIn 1s forwards;
  animation-delay: 0s;
}
.circle-beauty {
  animation: fadeIn 1s forwards;
  animation-delay: 0.5s;
}
.circle-gift {
  animation: fadeIn 1s forwards;
  animation-delay: 1s;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}
```

#### チェックポイント

- 健康・美容・贈品の3つの丸が時間差で順番に表示されるか
- 見本サイトと同じ遅延タイミングになっているか

---

## まれな指摘（Long-Tail）

---

### JavaScript品質

#### varの使用（const/letを使うべき）

**間違い方**

```javascript
var hamburger = document.querySelector('.hamburger');
var isOpen = false;
```

**修正案**

```javascript
// 再代入しない: const
const hamburger = document.querySelector('.hamburger');
// 再代入する: let
let isOpen = false;
```

現代のJavaScriptでは `var` は使わない。スコープの扱いが異なりバグの原因になる。

---

#### jQueryの使用（バニラJSで書くべき）

**間違い方**

```javascript
// NG: jQueryの記法
$('.hamburger').on('click', function() {
  $('.drawer').toggleClass('open');
});
```

**修正案**

```javascript
// OK: バニラJS
document.querySelector('.hamburger').addEventListener('click', () => {
  document.querySelector('.drawer').classList.toggle('open');
});
```

このカリキュラムではjQueryを使わずに実装する。

---

#### JSで直接styleを操作している（classListで切り替えるべき）

**間違い方**

```javascript
// NG: JSでstyleを直接変更
element.style.display = 'none';
element.style.opacity = '0';
element.style.animation = 'fadeIn 1s';
```

**修正案**

```javascript
// OK: CSSクラスを付け替える
element.classList.add('hidden');
element.classList.remove('visible');
element.classList.toggle('active');
```

CSS にクラスのスタイルを定義し、JS はクラスの付け替えのみ行う（関心の分離）。

---

#### マジックナンバーの使用

**間違い方**

```javascript
// NG: なぜ3なのかわからない
for (let i = 0; i < 3; i++) { ... }

// NG: インデックスをハードコーディング
showFruit(2);
```

**修正案**

```javascript
// OK: 要素数をコードから取得
const items = document.querySelectorAll('.fruit-item');
for (let i = 0; i < items.length; i++) { ... }
```

---

#### メディアクエリの記述ミス

**間違い方**

```css
/* NG: andと括弧の間にスペースがない */
@media screen and(max-width: 768px) {
  ...
}
```

構文エラーでメディアクエリが全く効かない。

**修正案**

```css
/* OK: andの後ろにスペース */
@media screen and (max-width: 768px) {
  ...
}
```

---

### 命名規則

#### 変数名・関数名が不適切

**間違い方**

```javascript
const ore = document.querySelector('.orange');   // 略しすぎ
const gre = document.querySelector('.grape');    // 略しすぎ
function test() { ... }                          // 何をする関数か不明
```

**修正案**

```javascript
const orangeEl = document.querySelector('.orange');
const grapeEl  = document.querySelector('.grape');
function showFruitDetail() { ... }
```

「後から読む人（未来の自分を含む）がすぐ理解できるか？」を基準に命名する。

---

#### 命名規則（キャメルケース）が統一されていない

**間違い方**

```javascript
const fruit_btn = document.querySelector('.btn');  // スネークケース
const FruitBtn  = document.querySelector('.btn');  // パスカルケース
const fruitBtn  = document.querySelector('.btn');  // キャメルケース
```

**修正案**

JavaScriptの変数・関数名はキャメルケース（`fruitBtn`）で統一する。

---

### CSS・HTML連携

#### ページ内リンクのhrefに#がない、またはIDの設置位置が間違っている

**間違い方**

```html
<!-- NG: #なしでもブラウザが動作させてしまうことがあるが仕様外 -->
<a href="about-section">果物のある生活</a>
```

**修正案**

```html
<!-- OK: #でページ内IDを指定 -->
<a href="#about-section">果物のある生活</a>

<!-- 対応するIDがある要素 -->
<section id="about-section">...</section>
```

---

### ファイル管理・提出

#### ファイル名が提出規定と異なる

**間違い方**

```
JSwork.html    ← 指定と異なる
work2.html     ← 連番
```

**修正案**

提出規則に従い `work.html` / `work.css` / `work.js` の名前で提出する。

---

#### PRタイトルやコミットメッセージがガイドライン違反

**間違い方**

コミットメッセージが「update」「fix」などの曖昧な言葉のみ、またはガイドラインのフォーマットに沿っていない。

**修正案**

Slackで共有されているコミットガイドラインに従い、何を・なぜ変更したかがわかるメッセージを書く。
