---
last_pr: 1209
---
# PHP レビュー指摘事例集

PHP学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [インデントの乱れ](#1-インデントの乱れ)
  - [PHPサーバーサイドバリデーションの不備](#2-phpサーバーサイドバリデーションの不備)
  - [1000文字入力時の確認画面レイアウト崩れ](#3-1000文字入力時の確認画面レイアウト崩れ)
  - [POST以外アクセス時のリダイレクト処理の欠落](#4-post以外アクセス時のリダイレクト処理の欠落)
  - [確認画面→完了画面へのデータ送信（改ざんリスク）](#5-確認画面完了画面へのデータ送信改ざんリスク)
  - [バリデーションエラー後のUI問題](#6-バリデーションエラー後のui問題)
  - [完了後にセッションをリセットしていない](#7-完了後にセッションをリセットしていない)
  - [インラインCSSの使用](#8-インラインcssの使用)
  - [algo_3のelseif条件が冗長](#9-algo_3のelseif条件が冗長)
  - [年齢・性別の選択肢をforeachで回さずベタ書きしている](#10-年齢性別の選択肢をforeachで回さずベタ書きしている)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [セキュリティ](#セキュリティ)
  - [コード品質](#コード品質)
  - [ファイル管理・命名](#ファイル管理命名)
  - [algo問題固有](#algo問題固有)
  - [提出・確認作業](#提出確認作業)

---

## 頻出指摘（Fat-Head）

---

### 1. インデントの乱れ

#### 間違い方

ファイル: `input.php`・`confirm.php`・`complete.php` など

```php
<?php
// NG: インデントがバラバラ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$name = $_POST['name'];
  $age = $_POST['age'];
      $gender = $_POST['gender'];
    $errors = [];
if (empty($name)) {
$errors['name'] = 'お名前を入力してください';
  }
}
```

2スペースと4スペースが混在、または全くインデントされていないケースが最多指摘。

#### 修正案

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'];
    $age    = $_POST['age'];
    $gender = $_POST['gender'];
    $errors = [];

    if (empty($name)) {
        $errors['name'] = 'お名前を入力してください';
    }
}
```

VS Code の「ドキュメントのフォーマット」で自動整形する。

#### チェックポイント

- PHPコードが2スペースまたは4スペースで統一されているか
- HTMLとPHPが混在するファイルで、PHPのインデントも統一されているか
- 不要な改行・空行が多すぎないか

---

### 2. PHPサーバーサイドバリデーションの不備

#### 間違い方

ファイル: `input.php`

```php
// NG1: PHPのバリデーションが全くない（HTML属性だけでチェック）
$name = $_POST['name'];
// バリデーションなしで確認画面へ遷移

// NG2: 必須チェックしかない（文字数・選択肢のチェックなし）
if (empty($name)) {
    $errors['name'] = 'お名前を入力してください';
}
// 文字数制限なし → 開発者ツールでmaxlengthを書き換えると制限を突破できる
```

HTML の `required`・`maxlength` 属性はブラウザ側のチェックであり、開発者ツールで削除・変更できる。サーバーサイドでも必ず検証が必要。

#### 修正案

```php
// OK: PHP側でも文字数・選択肢をチェック
$name    = $_POST['name']    ?? '';
$age     = (int)($_POST['age'] ?? 0);
$gender  = (int)($_POST['gender'] ?? -1);
$inquiry = $_POST['inquiry'] ?? '';
$errors  = [];

// お名前: 必須 + 1〜100文字
if (empty($name)) {
    $errors['name'] = 'お名前を入力してください';
} elseif (mb_strlen($name) > 100) {
    $errors['name'] = 'お名前は100文字以内で入力してください';
}

// 年齢: 定義済みの選択肢のみ許可
$allowedAges = [1, 2, 3, 4, 5]; // 実際の選択肢value値
if (!in_array($age, $allowedAges, true)) {
    $errors['age'] = '年齢を正しく選択してください';
}

// 性別: 定義済みの選択肢のみ許可
$allowedGenders = [0, 1]; // 0=女性, 1=男性 など
if (!in_array($gender, $allowedGenders, true)) {
    $errors['gender'] = '性別を正しく選択してください';
}

// お問い合わせ内容: 必須 + 1〜1000文字
if (empty($inquiry)) {
    $errors['inquiry'] = 'お問い合わせ内容を入力してください';
} elseif (mb_strlen($inquiry) > 1000) {
    $errors['inquiry'] = 'お問い合わせ内容は1000文字以内で入力してください';
}
```

#### チェックポイント

- PHP側で全項目にバリデーションが実装されているか
- 年齢・性別は許可リストと照合しているか（`in_array`）
- 名前・お問い合わせ内容の文字数は `mb_strlen` でチェックしているか
- エラー時に全項目をチェックし、複数エラーをまとめて表示できるか

---

### 3. 1000文字入力時の確認画面レイアウト崩れ

#### 間違い方

ファイル: `confirm.php`

```html
<!-- NG: 長いアルファベット文字列が折り返されずレイアウトが崩れる -->
<td><?= htmlspecialchars($inquiry) ?></td>
```

お問い合わせ内容に `aaa...` を1000文字入力すると、確認画面でテーブルが横に広がりレイアウトが崩れる。

#### 修正案

```css
/* CSS側でword-breakを指定 */
.inquiry-cell {
  word-break: break-all;
}
```

```html
<td class="inquiry-cell"><?= htmlspecialchars($inquiry) ?></td>
```

#### チェックポイント

- お問い合わせ内容に1000文字（アルファベット連続）を入力して確認画面に遷移した際にレイアウトが崩れないか
- `word-break: break-all` または `overflow-wrap: break-word` が適用されているか

---

### 4. POST以外アクセス時のリダイレクト処理の欠落

#### 間違い方

ファイル: `confirm.php`・`complete.php`

```php
<?php
// NG: GETで確認画面URLに直アクセスできてしまう
// POSTチェックなし → バリデーションエラーが表示されたりDBエラーになる
$name    = $_POST['name'];
$age     = $_POST['age'];
```

確認画面・完了画面のURLをブラウザで直接入力するとエラーや空白の画面が表示される。

#### 修正案

```php
<?php
session_start();

// OK: POST以外ならすぐ入力画面へリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}

// POST時のみ以下の処理を実行
$name    = $_POST['name']    ?? '';
$age     = (int)($_POST['age'] ?? 0);
```

#### チェックポイント

- 確認画面・完了画面のURLに直接GETアクセスしたとき、入力画面へリダイレクトされるか
- リダイレクト時にバリデーションエラーメッセージが表示されないか
- `header()` の後に `exit` があるか

---

### 5. 確認画面→完了画面へのデータ送信（改ざんリスク）

#### 間違い方

ファイル: `confirm.php`

```html
<!-- NG: hiddenフィールドで入力値を完了画面に送信 -->
<form action="complete.php" method="post">
  <input type="hidden" name="name"    value="<?= htmlspecialchars($name) ?>">
  <input type="hidden" name="age"     value="<?= $age ?>">
  <input type="hidden" name="gender"  value="<?= $gender ?>">
  <input type="hidden" name="inquiry" value="<?= htmlspecialchars($inquiry) ?>">
  <button type="submit">送信する</button>
</form>
```

開発者ツールでhiddenフィールドの値を書き換えて送信すると、バリデーション済みの値を改ざんできてしまう。

#### 修正案

入力値はセッションに保存し、完了画面ではセッションから読み出してDB登録する。

```php
// input.php: バリデーション後にセッションへ保存
session_start();
if (empty($errors)) {
    $_SESSION['contact'] = [
        'name'    => $name,
        'age'     => $age,
        'gender'  => $gender,
        'inquiry' => $inquiry,
    ];
    header('Location: confirm.php');
    exit;
}
```

```php
// confirm.php: セッションから表示（hiddenフィールドなし）
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}
$contact = $_SESSION['contact'];
```

```php
// complete.php: セッションからDB登録
session_start();
$contact = $_SESSION['contact'];
// INSERT処理
session_destroy();
```

#### チェックポイント

- 確認画面のフォームに入力値をhiddenで含めていないか
- 入力値がセッションを経由して渡されているか
- 完了後にセッションがリセット（`session_destroy()`）されているか

---

### 6. バリデーションエラー後のUI問題

#### 間違い方

ファイル: `input.php`

```php
// NG: エラー時に「#お問い合わせ」位置へ移動しない
header('Location: input.php');
exit;
```

```html
<!-- NG: エラーがない場合も空のpタグが表示される -->
<p class="error"><?= $errors['name'] ?? '' ?></p>
```

エラーが発生して入力画面に戻っても「お問い合わせ」フォームが画面外にあり気づきにくい。
エラーがないのに空の `<p>` タグが表示されてレイアウトが崩れる。

#### 修正案

```php
// OK: エラーがある場合はフォームのアンカーに遷移
header('Location: input.php#contact');
exit;
```

```html
<!-- OK: エラーがある場合のみ表示 -->
<?php if (isset($errors['name'])): ?>
  <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
<?php endif; ?>
```

#### チェックポイント

- バリデーションエラー後に入力画面の「お問い合わせ」フォーム位置（`#contact` など）にスクロールされるか
- エラーがない場合に空のエラー要素が表示されていないか
- エラーメッセージの文言が見本と一致しているか

---

### 7. 完了後にセッションをリセットしていない

#### 間違い方

ファイル: `complete.php`

```php
<?php
// NG: セッションをリセットしていない
session_start();
$contact = $_SESSION['contact'];
// INSERT処理のみでセッションを削除しない
```

完了画面を表示した後に入力画面に戻ると、前回の入力値がフォームに残っている。

#### 修正案

```php
<?php
session_start();
$contact = $_SESSION['contact'];

// INSERT処理
// ...

// OK: 完了後はセッションをリセット
session_destroy();
```

`session_destroy()` で全セッションデータを破棄する（`$_SESSION = []` への空配列代入は非推奨）。

#### チェックポイント

- 完了画面表示後に入力画面へ戻っても入力値がフォームに残っていないか
- `session_destroy()` が呼ばれているか
- セッションのリセット方法が正しいか（`$_SESSION = []` への代入は避ける）

---

### 8. インラインCSSの使用

#### 間違い方

ファイル: `input.php`・`confirm.php` など

```html
<!-- NG: style属性に直接CSSを書いている -->
<p style="color: red; margin-top: 10px;">エラーメッセージ</p>
<table style="width: 100%; border-collapse: collapse;">
```

保守性が下がり、公式でも非推奨の書き方。

#### 修正案

```css
/* work.css */
.error-message { color: red; margin-top: 10px; }
.data-table    { width: 100%; border-collapse: collapse; }
```

```html
<p class="error-message">エラーメッセージ</p>
<table class="data-table">
```

#### チェックポイント

- HTML属性に `style="..."` が使われていないか
- スタイルはCSSファイルに定義してクラスで適用しているか

---

### 9. algo_3のelseif条件が冗長

#### 間違い方

ファイル: `algo_3.php`

```php
// NG: 前のif文でチェック済みの条件を重ねて書いている
if ($point >= 80) {
    echo '優';
} elseif ($point >= 60 && $point < 80) {  // ← && $point < 80 は不要
    echo '良';
} elseif ($point >= 40 && $point < 60) {  // ← && $point < 60 は不要
    echo '可';
} else {
    echo '不可';
}
```

`if ($point >= 80)` でfalseになった時点で `$point < 80` は確定しているため、次の `elseif` に `&& $point < 80` を書くのは冗長。

#### 修正案

```php
// OK: 前のif/elseifで上限が確定しているので上限条件は省略できる
if ($point >= 80) {
    echo '優';
} elseif ($point >= 60) {
    echo '良';
} elseif ($point >= 40) {
    echo '可';
} else {
    echo '不可';
}
```

#### チェックポイント

- `elseif` の条件に前のif文で確定している上限・下限が重複して書かれていないか
- `if/elseif/else` のいずれかで必ず条件に入るようになっているか

---

### 10. 年齢・性別の選択肢をforeachで回さずベタ書きしている

#### 間違い方

ファイル: `input.php`

```html
<!-- NG: optionタグを1行ずつ手書きしている -->
<select name="age">
  <option value="1">20歳未満</option>
  <option value="2">20代</option>
  <option value="3">30代</option>
  <option value="4">40代</option>
  <option value="5">50歳以上</option>
</select>
```

選択肢が増えた場合にHTMLを直接修正する必要があり保守性が低い。

#### 修正案

```php
<?php
$ageOptions = [
    1 => '20歳未満',
    2 => '20代',
    3 => '30代',
    4 => '40代',
    5 => '50歳以上',
];
?>

<select name="age">
  <?php foreach ($ageOptions as $value => $label): ?>
    <option value="<?= $value ?>"
      <?= (int)($contact['age'] ?? 0) === $value ? 'selected' : '' ?>>
      <?= htmlspecialchars($label) ?>
    </option>
  <?php endforeach; ?>
</select>
```

配列で管理することでバリデーションのallowedリストとも共用できる。

#### チェックポイント

- 年齢・性別の選択肢がPHPの配列と `foreach` で生成されているか
- 選択肢の `value` が文字列（「20歳未満」等）でなく数値になっているか
- 再表示時（バリデーションエラー後）に入力値が `selected` で保持されているか

---

## まれな指摘（Long-Tail）

---

### セキュリティ

#### XSS対策（エスケープ）の漏れ

**間違い方**

```html
<!-- NG: ユーザー入力をそのまま出力している -->
<td><?= $name ?></td>
<td><?= $_POST['inquiry'] ?></td>
```

名前欄に `<script>alert("XSS")</script>` を入力すると実行される。

**修正案**

```html
<!-- OK: htmlspecialcharsでエスケープ -->
<td><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></td>
```

ユーザーからの入力値を画面に表示する箇所は全て `htmlspecialchars()` を通す。

---

#### CSRFトークンの未実装

**間違い方**

```html
<!-- NG: トークンなしのフォーム -->
<form action="confirm.php" method="post">
  ...
</form>

<!-- NG: トークンのhiddenフィールドはあるが値が空 -->
<input type="hidden" name="token" value="">
```

**修正案**

```php
// input.php: トークンを生成してセッションとフォームに設定
session_start();
$token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $token;
```

```html
<input type="hidden" name="token" value="<?= $token ?>">
```

```php
// confirm.php: トークンを検証
if ($_POST['token'] !== $_SESSION['csrf_token']) {
    header('Location: input.php');
    exit;
}
```

---

### コード品質

#### 同じ$_POST['~~']を何度も直接使う

**間違い方**

```php
// NG: $_POSTを何度も参照している
if (empty($_POST['name'])) { ... }
$_SESSION['name'] = $_POST['name'];
echo htmlspecialchars($_POST['name']);
```

**修正案**

```php
// OK: 最初に変数に代入してから使う
$name = $_POST['name'] ?? '';

if (empty($name)) { ... }
$_SESSION['name'] = $name;
echo htmlspecialchars($name);
```

---

#### 変数名・関数名の命名が不適切

**間違い方**

```php
function h($s) { ... }   // 何をする関数か不明
function ride($v) { ... } // 意味不明
$i = $_POST['inquiry'];   // 1文字変数
```

**修正案**

```php
function escapeHtml(string $str): string { ... }
function validateInput(array $data): array { ... }
$inquiry = $_POST['inquiry'] ?? '';
```

関数名・変数名はキャメルケース（`camelCase`）で統一し、何をするものか読んでわかる名前を付ける。

---

#### ループの非効率

**間違い方**

```php
// NG: ループ内でcount()を毎回実行している
for ($i = 0; $i < count($list); $i++) { ... }

// NG: 配列を複数回ループしている
foreach ($list as $item) { /* 計算 */ }
foreach ($list as $item) { /* 出力 */ }
```

**修正案**

```php
// OK: ループ前にcount()を変数に保存
$count = count($list);
for ($i = 0; $i < $count; $i++) { ... }

// OK: 1つのループにまとめる
foreach ($list as $item) {
    // 計算と出力をまとめて処理
}
```

---

#### PHPオンリーファイルの閉じタグ ?>

**間違い方**

```php
<?php
// PHPのみのファイル（HTMLなし）

function getConnection() { ... }

?>  // NG: 閉じタグがあり、後ろに改行が入るとバグになる
```

**修正案**

PHPのみのファイルでは閉じタグ `?>` を省略する（PSR推奨）。

---

### ファイル管理・命名

#### ファイル名のタイポ

**間違い方**

```
confirn.php   ← confirm のタイポ
comfirm.php   ← confirm のタイポ
conform.php   ← confirm のタイポ
comfirm.css   ← confirm のタイポ
```

**修正案**

```
confirm.php
confirm.css
```

ファイル作成時にスペルを確認する。

---

#### 完了画面のファイル名が不適切

**間違い方**

```
send.php     ← 送信であり「完了」の意味が伝わらない
submit.php   ← 同上
```

**修正案**

```
complete.php  ← 一般的な「完了画面」のファイル名
```

---

#### ファイル配置・ディレクトリ構成が不適切

**間違い方**

- 入力・確認・完了のPHPファイルが異なるディレクトリに散在している
- 全ファイルが `src/Javascript/` などの別単元のディレクトリに置かれている

**修正案**

入力画面・確認画面・完了画面のPHPファイルは同じディレクトリにまとめる。

---

### algo問題固有

#### algo_1でfor/while/foreachの3関数要件を守っていない

**間違い方**

```php
// NG: ループ1種類だけを使い、関数化していない
for ($i = 1; $i <= 100; $i++) {
    echo $i . PHP_EOL;
}
```

要件は「for文を使う関数」「while文を使う関数」「foreach文を使う関数」の3つをそれぞれ `function` で定義し、呼び出すこと。

**修正案**

```php
// OK: 3種類のループをそれぞれ関数化する
function countUpWithFor(int $max): void {
    for ($i = 1; $i <= $max; $i++) {
        echo $i . PHP_EOL;
    }
}

function countUpWithWhile(int $max): void {
    $i = 1;
    while ($i <= $max) {
        echo $i++ . PHP_EOL;
    }
}

function countUpWithForeach(int $max): void {
    foreach (range(1, $max) as $i) {
        echo $i . PHP_EOL;
    }
}

countUpWithFor(100);
countUpWithWhile(100);
countUpWithForeach(100);
```

---

### 提出・確認作業

#### 指摘修正後に他の箇所が壊れていないか確認していない

**間違い方**

修正を加えた後、修正箇所だけを確認して再提出し、別の箇所でデグレが発生している。

**修正案**

修正後は以下を確認してから提出する。

1. 修正した箇所が正しく動作するか
2. 関連する画面の動作が壊れていないか
3. 新たなバリデーションエラーが出ていないか
4. `htmlspecialchars` や `alt` 属性などが消えていないか

---

#### PRの説明文・スクリーンショットが不足している

**間違い方**

PRの説明文が空白または「提出します」のみ。画面実装のPRにスクリーンショットが添付されていない。

**修正案**

- PRの説明文には「何を実装したか」「対応した指摘内容」を記載する
- 画面の実装を含むPRには実装した画面のスクリーンショット、または動作録画を添付する
