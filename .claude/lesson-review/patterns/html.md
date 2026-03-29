---
last_pr: 1242
---
# HTML レビュー指摘事例集

HTML学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### タイポ・誤字脱字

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

### labelのfor属性とinputのid属性の不一致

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

### 画像パスの絶対パス指定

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

### 不要なdivタグの混入（コピペ対策タグ）

#### 修正案

意味のない空の `<div>` は削除する。改行やスペーシングが目的なら CSS の `margin` / `padding` を使う。

#### チェックポイント

- 内容が空の `<div></div>` や `<br>` の連続使用がないか
- 各タグに明確な役割・クラス名があるか

---

### 閉じタグの漏れ・順序の誤り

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

### DOCTYPE宣言の記載漏れ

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

### lang属性の日本語設定漏れ

#### 修正案

```html
<!-- OK: 日本語ページは lang="ja" -->
<html lang="ja">
```

#### チェックポイント

- `<html>` タグに `lang="ja"` が設定されているか
- `lang` 属性の値がプログラミング言語名になっていないか

---

### imgタグにalt属性がない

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

### フォーム要素のname・value属性の漏れ

#### 修正案

```html
<select name="prefecture">
  <option value="tokyo">東京</option>
  <option value="osaka">大阪</option>
</select>

<!-- 年齢のような区分は連番の数字を使う -->
<select name="age">
  <option value="1">20歳未満</option>
  <option value="2">20代</option>
  <option value="3">30代</option>
  <option value="4">40代</option>
  <option value="5">50歳以上</option>
</select>

<textarea name="message"></textarea>

<input type="radio" name="gender" value="male"> 男性
```

年齢区分に連番の数字を使う理由: PHP 側では「どの選択肢が選ばれたか」を数字で受け取り、許可リスト (`[1, 2, 3, 4, 5]`) と照合してバリデーションします。数字にしておくと、表示テキストが変わっても送信される値を変える必要がなく、DB にも `INT` 型でそのまま保存できます。

<!-- レビュアー向け: PHP・MySQL 単元での実装パターン（$ageOptions 配列のキーが整数、DBスキーマが age INT）と value の型を統一するため。学習者はこの時点では PHP・DB をまだ学んでいないので、連番を使う理由を説明するときは PHP・DB の用語を使わず「サーバー側のプログラムが処理しやすい」程度の表現にとどめること。 -->

#### チェックポイント

- 全フォーム要素（`input`・`select`・`textarea`）に `name` 属性があるか
- `<option>` タグに `value` 属性があるか
- ラジオボタン・チェックボックスに `value` 属性があるか
- 年齢区分の `<option value>` は文字列ではなく連番の数字になっているか

---

## まれな指摘（Long-Tail）

---

### ファイル管理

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| 全角スペースの混入 | `\u3000`（正規表現検索）、`　`（全角スペース） | 半角スペースに置換 | VS Code の検索で検出可能 |
| 属性値の書き方の問題 | `src = "..."` など `=` の前後にスペース | `src="..."` とスペースなしで記述 | - |
| `>` が全角になっている | `＞`（全角 U+FF1E）を使っている | `>`（半角）に修正。タグが閉じられず文字列として表示される | - |
| `charset` が小文字 | `charset="utf-8"`（小文字） | `charset="UTF-8"`（大文字）に統一。HTMLでは区別なしだが慣例的に大文字 | - |

### HTMLセマンティクス

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| 非推奨タグ・属性の使用 | `<b>`、`<u>`、`<font>`、`<center>`、`border=` 属性 | 見た目は CSS で実装。`<b>` → `<strong>`、`<i>` → `<em>` | HTML5 非推奨 |
| h1タグの複数使用 | ページ内に `<h1>` が2つ以上 | h1 はページに1つ。次の見出しは `<h2>` を使う | - |
| ul/ol直下にli以外の要素を置く | `<ul>` や `<ol>` の直接の子が `<p>`、`<div>` 等 | `<ul>`/`<ol>` の直接の子は `<li>` のみ | - |
| headタグ内のメタ情報不足 | `<head>` に `charset`・`title`・`description` がない | `<meta charset="UTF-8">`、`<title>`、`<meta name="description">` を追加 | - |
| テキストのみのコンテンツ | 「性別」「tableタグ」などラベル・項目名がタグなしの裸テキストとして配置されている | `<p>` や `<span>` などHTMLタグで囲む。後でCSSが当てやすくなる | - |

---

### フォーム実装

#### フォーム要素が `<form>` タグで囲われていない

**間違い方**

```html
<!-- NG: form タグなしにフォーム部品を並べている -->
<input type="text" name="name" placeholder="氏名">
<input type="email" name="email" placeholder="メール">
<button type="submit">送信</button>
```

送信ボタンを押してもデータが送信されず、何も起こらない。

**修正案**

```html
<!-- OK: form タグで送信先・メソッドを指定して囲む -->
<form action="confirm.php" method="post">
  <input type="text" name="name" placeholder="氏名">
  <input type="email" name="email" placeholder="メール">
  <button type="submit">送信</button>
</form>
```

---

### 見本との差異

#### 見本と文言・レイアウトが異なる

**間違い方**

テキスト内容や画面のレイアウトが見本サイトと異なるにもかかわらずそのまま提出している。

**修正案**

ブラウザの開発者ツールで見本サイトを確認しながら実装する。文言指定があるタスクは見本と一字一句照らし合わせる。
