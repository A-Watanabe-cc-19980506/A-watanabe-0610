---
last_pr: 1213
---
# HTML レビュー指摘事例集

HTML学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [インデントの乱れ](#1-インデントの乱れ)
  - [タイポ・誤字脱字](#2-タイポ誤字脱字)
  - [labelのfor属性とinputのid属性の不一致](#3-labelのfor属性とinputのid属性の不一致)
  - [画像パスの絶対パス指定](#4-画像パスの絶対パス指定)
  - [不要なdivタグの混入（コピペ対策タグ）](#5-不要なdivタグの混入コピペ対策タグ)
  - [閉じタグの漏れ・順序の誤り](#6-閉じタグの漏れ順序の誤り)
  - [DOCTYPE宣言の記載漏れ](#7-doctype宣言の記載漏れ)
  - [lang属性の日本語設定漏れ](#8-lang属性の日本語設定漏れ)
  - [imgタグにalt属性がない](#9-imgタグにalt属性がない)
  - [フォーム要素のname・value属性の漏れ](#10-フォーム要素のnamevalue属性の漏れ)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [ファイル管理](#ファイル管理)
  - [コードスタイル](#コードスタイル)
  - [HTMLセマンティクス](#htmlセマンティクス)
  - [見本との差異](#見本との差異)

---

## 頻出指摘（Fat-Head）

---

### 1. インデントの乱れ

#### 間違い方

ファイル: `training.html` など

```html
<!-- NG: スペース数がバラバラ、閉じタグの位置がずれている -->
<body>
<div class="container">
      <h1>タイトル</h1>
   <p>内容</p>
      </div>
</body>
```

スペース数の混在（2・3・4・8スペース）、タブと半角スペースの混在、閉じタグの位置ずれが多発。
pタグ内で改行すると不要なスペースができるケースも指摘対象。

#### 修正案

```html
<!-- OK: 2スペース（または4スペース）で統一 -->
<body>
  <div class="container">
    <h1>タイトル</h1>
    <p>内容</p>
  </div>
</body>
```

VS Code の「ドキュメントのフォーマット」（右クリック）を使うと自動整形できる。

#### チェックポイント

- インデントが2スペースまたは4スペースで統一されているか
- タブと半角スペースが混在していないか
- 親子関係が正しくネストされているか

---

### 2. タイポ・誤字脱字

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: 属性名のスペルミス -->
<meta charst="utf-8">         <!-- charset の誤字 -->
<input type="text" lavel="名前">  <!-- label の誤字 -->
<a hraf="index.html">トップ</a>   <!-- href の誤字 -->
<img olt="犬の画像">              <!-- alt の誤字 -->
```

英字スペルミスが多発（`charset`→`charst`、`label`→`lavel`、`female`→`felmal`、`male`→`mole` など）。
日本語テキスト内の脱字も指摘対象。

#### 修正案

```html
<meta charset="utf-8">
<label for="name">名前</label>
<a href="index.html">トップ</a>
<img alt="犬の画像">
```

VS Code の拡張機能「Code Spell Checker」を導入すると気づきやすい。

#### チェックポイント

- 属性名（`charset`、`href`、`src`、`alt`、`action`、`value`、`onclick` など）にスペルミスがないか
- 閉じタグも含めてタグ名に誤字がないか
- 見本と照らし合わせてテキスト内容に脱字・誤字がないか

---

### 3. labelのfor属性とinputのid属性の不一致

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: for と id の値が合っていない -->
<label for="sei">性別：</label>
<input type="radio" id="gender-male" name="gender" value="male"> 男性
<input type="radio" id="gender-female" name="gender" value="female"> 女性
```

ラベルテキストをクリックしても対応する入力欄にフォーカスが当たらない。
ラジオボタンの文字をクリックしてもチェックが入らない。

#### 修正案

```html
<!-- OK: for と id の値を一致させる -->
<label for="gender-male">男性</label>
<input type="radio" id="gender-male" name="gender" value="male">

<label for="gender-female">女性</label>
<input type="radio" id="gender-female" name="gender" value="female">
```

#### チェックポイント

- 全 `<label>` の `for` 属性値と、対応する入力要素の `id` 属性値が一致しているか
- ラジオボタン・チェックボックスのラベル文字をクリックして動作するか確認する

---

### 4. 画像パスの絶対パス指定

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: 自分のPCのパス（他者環境では見えない） -->
<img src="C:\Users\yamada\Desktop\images\dog.jpg">

<!-- NG: 見本サイトのURL（ローカル環境では動かない） -->
<img src="https://work.code-strategy.app/images/dog.jpg">
```

自分のPC以外では画像が表示されない。

#### 修正案

```html
<!-- OK: 相対パスで指定 -->
<img src="images/dog.jpg" alt="犬の画像">
<img src="./img/dog.jpg" alt="犬の画像">
```

#### チェックポイント

- `src` 属性の値が `C:\` や `https://` で始まっていないか
- 見本サイトのドメインがそのまま入っていないか
- 画像ファイルがリポジトリ内に存在しコミットされているか

---

### 5. 不要なdivタグの混入（コピペ対策タグ）

#### 間違い方

ファイル: `work.html`

```html
<!-- NG: 意味のない空divがそのまま残っている（見本のコピペ対策タグ） -->
<div></div>
<div class="dummy"></div>
```

見本サイトに仕込まれたコピペ防止用の空タグを理解せずそのまま残してしまう。
改行目的で `<div>` を使うケースも指摘対象。

#### 修正案

意味のない空の `<div>` は削除する。改行やスペーシングが目的なら CSS の `margin` / `padding` を使う。

#### チェックポイント

- 内容が空の `<div></div>` や `<br>` の連続使用がないか
- 各タグに明確な役割・クラス名があるか

---

### 6. 閉じタグの漏れ・順序の誤り

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: 閉じタグの順序が入れ子と逆になっている -->
<ol>
  <form>
  </ol>
</form>

<!-- NG: aタグの閉じタグがない -->
<a href="index.html">トップページ
```

ネストの順序が崩れるとレイアウト崩れや予期しない動作の原因になる。

#### 修正案

```html
<!-- OK: サンドイッチ状に正しくネスト -->
<ol>
  <form action="submit.php" method="post">
  </form>
</ol>

<a href="index.html">トップページ</a>
```

#### チェックポイント

- 開始タグと閉じタグが1対1で対応しているか
- 入れ子の順序が正しいか（後から開いたタグを先に閉じる）
- ブラウザの開発者ツール（Elements）でDOM構造を確認する

---

### 7. DOCTYPE宣言の記載漏れ

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: 1行目にDOCTYPE宣言がない -->
<html lang="ja">
<head>
  <meta charset="UTF-8">
```

DOCTYPE宣言がないとブラウザが「互換モード」で描画し、CSS単元でレイアウトが崩れる原因になる。

#### 修正案

```html
<!-- OK: 必ず1行目に記載 -->
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
```

#### チェックポイント

- ファイルの1行目が `<!DOCTYPE html>` であるか
- 大文字小文字は問わないが `<!DOCTYPE html>` が標準

---

### 8. lang属性の日本語設定漏れ

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: lang属性がない、または誤った値 -->
<html>
<html lang="Javascript">
<html lang="en">
```

スクリーンリーダーや翻訳ツールが誤った言語で処理してしまう。

#### 修正案

```html
<!-- OK: 日本語ページは lang="ja" -->
<html lang="ja">
```

#### チェックポイント

- `<html>` タグに `lang="ja"` が設定されているか
- `lang` 属性の値がプログラミング言語名になっていないか

---

### 9. imgタグにalt属性がない

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: alt属性がない -->
<img src="img/dog.jpg">

<!-- NG: 意味のないalt値 -->
<img src="img/dog.jpg" alt="text">
<img src="img/dog.jpg" alt="image">
```

画像が読み込めなかった場合に何も表示されず、アクセシビリティも損なわれる。

#### 修正案

```html
<!-- OK: 画像の内容を説明するテキスト -->
<img src="img/dog.jpg" alt="茶色い犬が走っている写真">

<!-- OK: 装飾目的の画像はalt=""（空文字） -->
<img src="img/decoration.jpg" alt="">
```

#### チェックポイント

- 全 `<img>` タグに `alt` 属性があるか
- `alt` の値が「image」「text」など意味のない文字列になっていないか

---

### 10. フォーム要素のname・value属性の漏れ

#### 間違い方

ファイル: `training.html`

```html
<!-- NG: selectにname属性がなく、optionにvalue属性がない -->
<select>
  <option>東京</option>
  <option>大阪</option>
</select>

<!-- NG: textareaにname属性がない -->
<textarea></textarea>

<!-- NG: ラジオボタンにvalue属性がない -->
<input type="radio" name="gender"> 男性
```

フォーム送信時にサーバー側でデータが取得できない。フォームとして機能しないプルダウンになる。

#### 修正案

```html
<select name="prefecture">
  <option value="tokyo">東京</option>
  <option value="osaka">大阪</option>
</select>

<textarea name="message"></textarea>

<input type="radio" name="gender" value="male"> 男性
```

#### チェックポイント

- 全フォーム要素（`input`・`select`・`textarea`）に `name` 属性があるか
- `<option>` タグに `value` 属性があるか
- ラジオボタン・チェックボックスに `value` 属性があるか

---

## まれな指摘（Long-Tail）

---

### ファイル管理

#### 不要なファイルのコミット

**間違い方**

`training.html`・`.txt` ファイル・別単元のファイルなど不要なファイルがPRに含まれている。

**修正案**

不要なファイルを削除してから再pushする。`.gitignore` に追加することも検討する。

---

#### ファイル名・配置場所の誤り

**間違い方**

```
work_html     ← 拡張子なし
work.html.txt ← 二重拡張子
```

提出ディレクトリが `work_submit/HTML/` でなく別の場所になっているケースも多い。

**修正案**

提出規則に従い `work.html` という名前で正しいディレクトリに配置する。

---

### コードスタイル

#### 全角スペースの混入

**間違い方**

日本語入力モードでスペースキーを押すと全角スペース（U+3000）が挿入される。コード中の全角スペースはレイアウト崩れやバグの原因になる。

**修正案**

コード中は半角スペースのみ使用する。VS Code では全角スペースを検索（正規表現 `　` や `\u3000`）して置換する。

---

#### styleタグの配置場所の誤り・インラインスタイルの使用

**間違い方**

```html
<!-- NG: bodyの中にstyleタグ -->
<body>
  <style> p { color: red; } </style>

<!-- NG: インラインスタイル（HTML属性に直接CSS） -->
<p style="color: red;">テキスト</p>
```

**修正案**

`<style>` タグは `<head>` 内に置く。インラインスタイルは避けCSSファイルに記述する。

---

#### 属性値の書き方の問題

**間違い方**

```html
<!-- NG: 属性名と値の間に不要なスペース -->
<img src = "dog.jpg">
```

**修正案**

```html
<img src="dog.jpg">
```

属性名と `=` の間、`=` と値の間にスペースは入れない。

---

### HTMLセマンティクス

#### 非推奨タグ・属性の使用

**間違い方**

```html
<!-- NG: HTML5で非推奨 -->
<b>太字</b>
<u>下線</u>
<font color="red">赤文字</font>
<center>中央</center>
<table border="1">
```

**修正案**

太字・下線・色などの見た目はCSSで実装する。`<b>` の代わりに `<strong>`（強調）、`<i>` の代わりに `<em>`（強調）を使う。

---

#### h1タグの複数使用

**間違い方**

```html
<h1>メインタイトル</h1>
<!-- ... -->
<h1>別のタイトル</h1>  <!-- NG: h1を複数使う -->
```

**修正案**

h1はページ内に1つ。次の見出しレベルには h2 を使う。

---

#### ulまたはolタグ直下にli以外の要素を置く

**間違い方**

```html
<!-- NG: ul直下にpタグ -->
<ul>
  <p>項目の説明</p>
  <li>項目1</li>
</ul>
```

**修正案**

```html
<ul>
  <li><p>項目の説明</p></li>
  <li>項目1</li>
</ul>
```

`<ul>`・`<ol>` の直接の子要素は `<li>` のみ。

---

#### headタグ内のメタ情報不足

**間違い方**

`<head>` の中に title・charset・description が記述されていない。

**修正案**

```html
<head>
  <meta charset="UTF-8">
  <meta name="description" content="ページの説明">
  <title>ページタイトル</title>
</head>
```

---

### 見本との差異

#### 見本と文言・レイアウトが異なる

**間違い方**

テキスト内容や画面のレイアウトが見本サイトと異なるにもかかわらずそのまま提出している。

**修正案**

ブラウザの開発者ツールで見本サイトを確認しながら実装する。文言指定があるタスクは見本と一字一句照らし合わせる。
