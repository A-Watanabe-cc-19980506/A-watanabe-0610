---
last_pr: 1215
---
# CSS レビュー指摘事例集

CSS学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [インデントの乱れ](#1-インデントの乱れ)
  - [brタグをレイアウト調整に使っている](#2-brタグをレイアウト調整に使っている)
  - [画像・CSSのパスが絶対パスや見本サイトのURLになっている](#3-画像cssのパスが絶対パスや見本サイトのurlになっている)
  - [CSSクラスの冗長性（同じスタイルの繰り返し定義）](#4-cssクラスの冗長性同じスタイルの繰り返し定義)
  - [タグの閉じ忘れ](#5-タグの閉じ忘れ)
  - [hoverの色変化範囲が文字より広すぎる](#6-hoverの色変化範囲が文字より広すぎる)
  - [不要なファイル・コメントがPRに含まれている](#7-不要なファイルコメントがprに含まれている)
  - [HTMLのDOM構造が非推奨または意味的に不適切](#8-htmlのdom構造が非推奨または意味的に不適切)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [命名規則](#命名規則)
  - [レイアウト設計](#レイアウト設計)
  - [コードスタイル](#コードスタイル)
  - [ファイル管理](#ファイル管理)

---

## 頻出指摘（Fat-Head）

---

### 1. インデントの乱れ

#### 間違い方

ファイル: `work.css` など

```css
/* NG: スペース数がバラバラ */
.container {
width: 1000px;
  position: relative;
    background-color: white;
}

.title{
 font-size: 24px;
}
```

1スペース・2スペース・4スペースが混在、閉じ括弧の位置がずれているケースが最多指摘。

#### 修正案

```css
/* OK: 2スペース（または4スペース）で統一 */
.container {
  width: 1000px;
  position: relative;
  background-color: white;
}

.title {
  font-size: 24px;
}
```

VS Code の「ドキュメントのフォーマット」（右クリック）を使うと自動整形できる。

#### チェックポイント

- インデントが2スペースまたは4スペースで統一されているか
- 閉じ括弧 `}` の位置が揃っているか
- タブと半角スペースが混在していないか

---

### 2. brタグをレイアウト調整に使っている

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: セクション間の余白をbrタグで作っている -->
<div class="section-a">...</div>
<br>
<br>
<div class="section-b">...</div>
```

`<br>` タグは文字列の改行に使うタグであり、レイアウト調整には不適切。

#### 修正案

```css
/* OK: CSSのmarginでセクション間の余白を調整 */
.section-a {
  margin-bottom: 40px;
}
```

```html
<div class="section-a">...</div>
<div class="section-b">...</div>
```

#### チェックポイント

- `<br>` タグが連続して使われていないか
- 余白はCSS の `margin` / `padding` で実現できているか

---

### 3. 画像・CSSのパスが絶対パスや見本サイトのURLになっている

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: 自分のPCの絶対パス -->
<link rel="stylesheet" href="C:\Users\yamada\Desktop\work.css">
<img src="C:\Users\yamada\Desktop\img\logo.png">

<!-- NG: 見本サイトのURLをそのまま使っている -->
<link rel="stylesheet" href="https://work.code-strategy.app/work/css/work.css">
```

他者の環境では動作しない。

#### 修正案

```html
<!-- OK: 相対パスで指定 -->
<link rel="stylesheet" href="work.css">
<img src="img/logo.png" alt="ロゴ">
```

#### チェックポイント

- `href` / `src` 属性の値が `C:\` や `https://work.code-strategy.app` で始まっていないか
- 相対パスでファイルが存在しコミットされているか

---

### 4. CSSクラスの冗長性（同じスタイルの繰り返し定義）

#### 間違い方

ファイル: `work.css`

```css
/* NG: 丸・ひし形を位置ごとに個別クラスで定義、共通プロパティを何度も繰り返す */
.circle_top_left {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background-color: pink;
  position: absolute;
  top: 0;
  left: 0;
}
.circle_top_right {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background-color: pink;
  position: absolute;
  top: 0;
  right: 0;
}
```

サイズ変更時に全クラスを修正する必要があり保守性が低い。

#### 修正案

```css
/* OK: 形状クラスと配置クラスを分離 */
.circle {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background-color: pink;
  position: absolute;
}

.pos-top-left  { top: 0;    left: 0; }
.pos-top-right { top: 0;    right: 0; }
```

```html
<div class="circle pos-top-left"></div>
<div class="circle pos-top-right"></div>
```

#### チェックポイント

- 同じプロパティ・値の組み合わせが複数クラスに重複していないか
- 共通スタイルは1つのクラスにまとめて、差分のみ別クラスで定義できるか

---

### 5. タグの閉じ忘れ

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: divの閉じタグがない -->
<div class="container">
  <p>内容</p>

<!-- NG: 余分な閉じタグがある -->
</div>
</div>
```

閉じタグの漏れはレイアウト崩れの主な原因になる。

#### 修正案

開始タグと閉じタグを1対1で対応させる。VS Code では対応タグが自動ハイライトされる機能を活用する。

#### チェックポイント

- 全 `<div>` に対応する `</div>` があるか
- 開発者ツールでDOM構造を確認してネストが正しいか確認する

---

### 6. hoverの色変化範囲が文字より広すぎる

#### 間違い方

ファイル: `work.css`

```css
/* NG: liタグがblock表示になり、文字の横の空白でもhoverが反応する */
nav ul li {
  display: block;
  color: black;
}
nav ul li:hover {
  color: red;
}
```

見本では文字の上にマウスを乗せたときのみ色が変わるが、現状だと文字の横の空白部分でも反応してしまう。

#### 修正案

```css
/* OK: aタグをinlineにして文字範囲のみhoverさせる */
nav ul li a {
  display: inline;
  color: black;
}
nav ul li a:hover {
  color: red;
}
```

または `li` の幅が広がらないよう `display: inline-block` + `width: fit-content` を使う。

#### チェックポイント

- 見本サイトのホバー範囲と一致しているか（文字部分のみ反応するか）
- `li` や `a` タグの `display` プロパティを確認する

---

### 7. 不要なファイル・コメントがPRに含まれている

#### 間違い方

PRに以下が含まれているケースが多い。

- `training.html` / `training.css`（練習用ファイル）
- 別単元（HTML・JS等）の差分
- 意味のないコメントアウト

```css
/* NG: 作業メモが残っている */
/* とりあえずここはいったんコメントアウト */
/* .old-style { color: red; } */
```

#### 修正案

提出前に `git diff` でPRに含まれる差分を確認し、不要なファイルを削除してからpushする。

#### チェックポイント

- `training.*` ファイルが差分に含まれていないか
- 不要なコメントアウトが残っていないか

---

### 8. HTMLのDOM構造が非推奨または意味的に不適切

#### 間違い方

```html
<!-- NG: tableタグの非推奨属性 -->
<table border="1">

<!-- NG: idを複数要素に重複使用 -->
<div id="main-content">...</div>
<div id="main-content">...</div>  <!-- idはページ内で一意 -->

<!-- NG: theadとtbodyの区別ができていない -->
<table>
  <tbody>
    <tr><th>ヘッダー</th></tr>  <!-- NG: tbodyの中にth -->
    <tr><td>データ</td></tr>
  </tbody>
</table>
```

#### 修正案

```html
<!-- OK: borderはCSSで指定 -->
<table>
  <thead>
    <tr><th>ヘッダー</th></tr>
  </thead>
  <tbody>
    <tr><td>データ</td></tr>
  </tbody>
</table>
```

```css
table { border: 1px solid black; }
```

#### チェックポイント

- `<table>` に `border` 属性を使っていないか（CSSで代替）
- `id` 属性がページ内で重複していないか
- `<thead>` と `<tbody>` を正しく使い分けているか

---

## まれな指摘（Long-Tail）

---

### 命名規則

#### クラス名にローマ字や日本語を使っている

**間違い方**

```css
/* NG: ローマ字（日本語の読みをローマ字にした） */
.maru { border-radius: 50%; }
.hishigata { transform: rotate(45deg); }

/* NG: 日本語 */
.丸い { border-radius: 50%; }
```

**修正案**

```css
/* OK: 英語で命名 */
.circle  { border-radius: 50%; }
.diamond { transform: rotate(45deg); }
```

---

#### クラス名に連番を使っている

**間違い方**

```css
.div01 { ... }
.div02 { ... }
.div03 { ... }
```

何を意味するクラスか読んでもわからず、保守性が低い。

**修正案**

要素の役割・内容を表す名前を付ける（例: `.header-nav`、`.product-card`）。

---

### レイアウト設計

#### 固定値（px）で位置を強引に指定している

**間違い方**

```css
/* NG: 固定pxで位置を無理やり合わせている */
.button-bottom-right {
  position: absolute;
  top: 823px;
  left: 1200px;
}
```

画面サイズが変わるとレイアウトがずれる。

**修正案**

```css
/* OK: bottom/rightを使う */
.button-bottom-right {
  position: absolute;
  bottom: 0;
  right: 0;
}
```

中央配置は `flexbox` や `transform: translate(-50%, -50%)` を使う。

---

#### 図形セクションのHTML構造がフラットで冗長

**間違い方**

丸とひし形の8要素が全て兄弟要素として並んでいる（グルーピングなし）。

**修正案**

左上・右上・左下・右下のペアでグループ化し、`flexbox` を使って配置する。

```html
<div class="shapes-container">
  <div class="shape-pair">
    <div class="circle pos-left"></div>
    <div class="diamond pos-right"></div>
  </div>
  <!-- ... -->
</div>
```

---

### コードスタイル

#### デフォルト値のプロパティを明示的に書いている（冗長）

**間違い方**

```css
/* NG: divのdisplay:blockはブラウザデフォルト */
div {
  display: block;
}
```

**修正案**

ブラウザのデフォルト値と同じプロパティは省略する。本当に必要なプロパティのみ記述する。

---

#### CSS構文エラー・スペルミス

**間違い方**

```css
/* NG: スペルミス */
.box { mardin: 10px; }  /* margin の誤字 */

/* NG: 存在しないプロパティ値 */
.item { text-align: relative; }

/* NG: セミコロンとコロンの混同 */
.title { font-size; 24px }
```

**修正案**

VS Code の拡張機能（Stylelint等）でCSS構文エラーを検出する。

---

#### マジックナンバー（意図不明な数値）の使用

**間違い方**

```css
/* NG: なぜこの数値なのか意図が不明 */
.container {
  width: 843px;
}
```

**修正案**

`calc()` で計算式を明示するか、コメントで意図を説明する。

```css
/* OK: 計算式で意図を示す */
.container {
  width: calc(100% - 160px); /* 左右padding 80px ずつ */
}
```

---

### ファイル管理

#### HTMLファイルにCSSが書かれている（ファイルの役割混在）

**間違い方**

```html
<!-- NG: HTMLファイルにCSSが書かれている -->
<p style="color: red; font-size: 24px;">テキスト</p>
```

または `work.css` の中にHTMLの記述がある。

**修正案**

HTMLの記述はHTMLファイルに、CSSの記述はCSSファイルに分離する（関心の分離）。

---

#### ファイル名・ブランチ名が規則通りでない

**間違い方**

```
workcss.css     ← 指定と異なるファイル名
work-css.css    ← ケバブケース（指定外）
```

ブランチの向き先が自身の `parent` ブランチでなく `sacrifice` になっているケースも多い。

**修正案**

提出規則に従い `work.css` という名前で提出する。PRの向き先（base branch）が自身の `parent` ブランチであることを確認する。
