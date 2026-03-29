---
last_pr: 1237
---
# JavaScript レビュー指摘事例集

JavaScript学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### ハンバーガーメニューのリンク押下時にメニューが閉じない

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

### 相対パスの書き方が冗長または間違っている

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

### imgタグにalt属性がない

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

### コメントアウトの残留・不要コードの放置

#### 修正案

不要になったコードやコメントアウトは削除する。
「○○から××に変更した」という変更履歴はコミットメッセージに残す。

#### チェックポイント

- 意味のないコメントアウトがないか
- 使われていない変数・関数がないか

---

### console.logの消し忘れ

#### 修正案

`console.log` を全て削除してから提出する。
VS Code の検索（Ctrl+F）で `console.log` を検索して漏れを確認する。

#### チェックポイント

- ファイル内に `console.log` が残っていないか

---

### ループ処理を使わず同じ処理を繰り返している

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

### スクロールイベントによるフェードインが実装できていない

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

### 健康・美容・贈品の円が時間差で表示されない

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| varの使用 | `var ` で始まる変数宣言 | 再代入しない変数は `const`、再代入する変数は `let` | スコープの扱いが異なりバグの原因になる |
| JSで直接styleを操作している | `element.style.display =`、`element.style.opacity =` 等 | CSS にクラスのスタイルを定義し、`classList.add/remove/toggle` で切り替える | 関心の分離 |
| メディアクエリの記述ミス | `@media screen and(max-width:` （andと括弧の間にスペースなし） | `@media screen and (max-width: 768px)` と正しく記述 | 構文エラーでメディアクエリが無効になる |
| 同じIDへの重複 querySelector | 同一関数内で同じ `id` を `getElementById` や `querySelector` で複数回取得している | 1回だけ取得して変数に代入し、使い回す | - |

#### ハンバーガーメニューの基本実装が未完了

**間違い方**

SP幅でハンバーガーアイコンをクリックしてもドロワーが表示されない、またはアイコン自体が存在しない。

**修正案**

実装概要（仕様書）を確認し、ハンバーガーボタンのクリックイベントとドロワーの開閉処理を実装する。Fat-Head #1「リンク押下時に閉じない」は実装がある前提の指摘のため、まず基本動作を完成させること。

---

#### レスポンシブデザインが実装されていない

**間違い方**

ブラウザ幅を430pxや768pxに縮小してもレイアウトが崩れたまま。メディアクエリが存在しない、またはCSSファイルにpushされていない。

**修正案**

実装概要に記載のブレークポイント（`1024px` など）でメディアクエリを追加し、幅ごとにレイアウトが切り替わることを確認する。未pushの場合はCSSファイルをコミットしてpushし直す。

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

### 命名規則

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| 変数名・関数名が不適切 | `ore`、`gre`、`test()` など略しすぎ・意味不明な名前 | 後から読んでわかる名前に変更（`orangeEl`、`showFruitDetail()` 等） | - |
| キャメルケースが統一されていない | `fruit_btn`（スネーク）、`FruitBtn`（パスカル）が混在 | JS の変数・関数名はキャメルケース（`fruitBtn`）に統一 | - |

### CSS・HTML連携

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| ページ内リンクのhrefに#がない | `<a href="about-section">` のように `#` なし | `<a href="#about-section">` と `#` を付け、対応する `id` 属性を要素に設置 | - |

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
