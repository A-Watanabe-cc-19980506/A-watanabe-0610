---
last_pr: 1239
---
# PHP レビュー指摘事例集

PHP学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### PHPサーバーサイドバリデーションの不備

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

### 1000文字入力時の確認画面レイアウト崩れ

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

### POST以外アクセス時のリダイレクト処理の欠落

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

### 確認画面→完了画面へのデータ送信（改ざんリスク）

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

### バリデーションエラー後のUI問題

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

### 完了後にセッションをリセットしていない

#### 修正案

```php
<?php
session_start();
$contact = $_SESSION['contact'];

// INSERT処理
// ...

// OK: 完了後はセッションを破棄する
session_unset();
session_destroy();
```

`$_SESSION = []` はスーパーグローバル変数を直接上書きするだけで、セッション API を介さない。`session_unset()` はセッション API を通じて解放する正規の手段なのでこちらを使う。
本番では Cookie の明示的な削除も必要だが、本カリキュラムでは上記2ステップで十分。

#### チェックポイント

- 完了画面表示後に入力画面へ戻っても入力値がフォームに残っていないか
- `session_unset()` → `session_destroy()` の順で呼ばれているか
- `$_SESSION = []` への直接代入を使っていないか

---

### algo_3のelseif条件が冗長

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

### 年齢・性別の選択肢をforeachで回さずベタ書きしている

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

**value に数値を使う理由**

`<option value="男性">` のように表示文字列をそのまま value にすると、表示テキストを変えるだけでバリデーションや DB のデータも壊れる。数値を value にしておけば「表示ラベル (PHP 配列) を直せばよい」「DB には数値で保存できる」と関心が分離できる。

#### チェックポイント

- 年齢・性別の選択肢がPHPの配列と `foreach` で生成されているか
- 選択肢の `value` が文字列（「20歳未満」等）でなく数値になっているか
- 再表示時（バリデーションエラー後）に入力値が `selected` で保持されているか

---

## まれな指摘（Long-Tail）

---

### セキュリティ

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| XSS対策（エスケープ）の漏れ | `<?= $name ?>`、`<?= $_POST['...'] ?>` などエスケープなしの出力 | `htmlspecialchars($var, ENT_QUOTES, 'UTF-8')` を通して出力する | ユーザー入力値を表示する箇所は全て対象 |

#### CSRFトークンの未実装

> ファイル名は実際の PR のファイル名に合わせて書き換えること。

**コメント例**

````
フォームにCSRFトークンを実装してください。

CSRF = 外部のサイトから不正な通信を送りつける攻撃
CSRF トークン = それを防ぐ、合言葉的な文字列

対応は次の 3 ステップです。

1. `work.php` でトークンを生成してセッションに保存する
2. フォーム内にトークンを埋め込む (`<input type="hidden">` でユーザーには見えなくする)
3. `confirmation.php` の先頭でトークンを照合し、不一致なら `work.php` へリダイレクトする

<details>
<summary>実装の流れ</summary>

```php
// work.php の session_start() 直後
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];
```

```html
<!-- confirmation.php の送信フォームに追加 -->
<input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
```

```php
// complete.php のPOSTチェック直後
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
```

</details>
````

---

### コード品質

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| 同じ$_POST['~~']を何度も直接使う | `$_POST['name']` が同一ファイル内に複数回 | 最初に `$name = $_POST['name'] ?? '';` と変数に代入してから使う | - |
| 変数名・関数名の命名が不適切 | `h($s)`、`ride($v)`、`$i` など意味不明・1文字変数 | キャメルケースで役割がわかる名前に変更（`escapeHtml`、`$inquiry`） | - |
| ループの非効率 | ループ内に `count($list)`、同一配列を複数回 `foreach` | `count()` はループ前に変数化。計算と出力は1ループにまとめる | - |
| PHPオンリーファイルの閉じタグ `?>` | PHPのみのファイルの末尾に `?>` がある | 閉じタグを省略する（PSR推奨）。後ろの改行がバグの原因になる | - |
| `\n` で改行してもブラウザに表示されない | `echo "文字列\n"` や `PHP_EOL` でブラウザ出力している | `<br>` タグまたは `nl2br()` を使う。`\n` はHTMLでは空白として扱われる | - |
| 配列変数を同名で上書きしている | `$list = array_map(...)` で元の `$list` が消える | 別の変数名（`$list2`、`$processedList`）に代入する | - |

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
