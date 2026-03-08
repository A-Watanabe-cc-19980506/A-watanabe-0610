---
last_pr: 1207
---
# MySQL レビュー指摘事例集

MySQL学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [テーブル作成SQLファイルが提出されていない](#1-テーブル作成sqlファイルが提出されていない)
  - [インデントの乱れ](#2-インデントの乱れ)
  - [gendカラムを0/1のまま表示している](#3-gendカラムを01のまま表示している)
  - [JOINの主テーブル選択が逆](#4-joinの主テーブル選択が逆)
  - [インラインCSSの使用](#5-インラインcssの使用)
  - [確認画面→完了画面へのデータ送信（データ改ざんリスク）](#6-確認画面完了画面へのデータ送信データ改ざんリスク)
  - [Docker設定とPHPの接続情報の不一致](#7-docker設定とphpの接続情報の不一致)
  - [SQLコメントの書き方が間違っている](#8-sqlコメントの書き方が間違っている)
  - [不要なファイルがPRに含まれている](#9-不要なファイルがprに含まれている)
  - [DB接続処理の重複・共通化されていない](#10-db接続処理の重複共通化されていない)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [セキュリティ](#セキュリティ)
  - [バリデーション](#バリデーション)
  - [SQL品質](#sql品質)
  - [PHP品質](#php品質)
  - [ファイル管理・命名](#ファイル管理命名)

---

## 頻出指摘（Fat-Head）

---

### 1. テーブル作成SQLファイルが提出されていない

#### 間違い方

`contact_info` テーブルを作成するSQLファイルがPRに含まれておらず、レビュアーが `docker compose up` しても画面が動作しない。

#### 修正案

テーブル定義SQLファイル（例: `contact_info.sql`）を作成してPRに含める。

```sql
CREATE TABLE contact_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  gender TINYINT NOT NULL,
  inquiry TEXT NOT NULL,
  display_flg TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### チェックポイント

- `contact_info` テーブルを作成するSQLファイルがPRに含まれているか
- SQLファイルを実行するとエラーなくテーブルが作成されるか

---

### 2. インデントの乱れ

#### 間違い方

ファイル: PHP・SQLファイル全般

```php
<?php
// NG: インデントがバラバラ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$name = $_POST['name'];
  $age = $_POST['age'];
      $gender = $_POST['gender'];
}
```

```sql
-- NG: SELECT句とFROM句のインデントが揃っていない
SELECT students.name,
AVG(scores.score)
FROM students
JOIN scores ON students.id = scores.student_id
GROUP BY students.id;
```

#### 修正案

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'];
    $age    = $_POST['age'];
    $gender = $_POST['gender'];
}
```

```sql
SELECT
    students.name,
    AVG(scores.score) AS avg_score
FROM
    students
    JOIN scores ON students.id = scores.student_id
GROUP BY
    students.id;
```

#### チェックポイント

- PHPファイルのインデントが2スペースまたは4スペースで統一されているか
- SQLの句（SELECT・FROM・WHERE・JOIN・GROUP BY）ごとに改行・インデントされているか

---

### 3. gendカラムを0/1のまま表示している

#### 間違い方

ファイル: `work.php`（問4・問5相当）

```sql
-- NG: 0/1のまま出力
SELECT gend, COUNT(*) AS amount
FROM users
GROUP BY gend;
```

出力結果：

| gend | amount |
|------|--------|
| 0    | 17     |
| 1    | 16     |

数値だけでは男性・女性どちらか判別できない。

#### 修正案

```sql
-- OK: CASEで文字列に変換して表示
SELECT
    CASE gend
        WHEN 0 THEN '女性'
        WHEN 1 THEN '男性'
    END AS gend,
    COUNT(*) AS amount
FROM users
GROUP BY gend;
```

出力結果：

| gend | amount |
|------|--------|
| 女性  | 17     |
| 男性  | 16     |

#### チェックポイント

- 性別を集計する問題で `gend` が `0` / `1` のまま出力されていないか
- 「男性」「女性」の文字列で表示されているか

---

### 4. JOINの主テーブル選択が逆

#### 間違い方

ファイル: SQLファイル（問6・問7相当）

```sql
-- NG: scoresが主テーブルになっている
SELECT students.name, scores.score
FROM scores
JOIN students ON scores.student_id = students.id;
```

主体は「生徒」なので `students` が主テーブル（FROM）であるべき。

#### 修正案

```sql
-- OK: studentsを主テーブルに
SELECT students.name, scores.score
FROM students
JOIN scores ON students.id = scores.student_id;
```

読み手が「生徒ごとの成績を見ている」と直感的に理解できる構造になる。

#### チェックポイント

- 生徒の情報を扱うクエリで `FROM students` から始まっているか
- JOINの方向が主従関係を正しく表しているか

---

### 5. インラインCSSの使用

#### 間違い方

ファイル: `confirm.php`・`complete.php` など

```html
<!-- NG: style属性に直接CSSを書いている -->
<p style="color: red; font-size: 18px;">エラーメッセージ</p>
<table style="border-collapse: collapse; width: 100%;">
```

保守性が下がり、公式でも非推奨の書き方。

#### 修正案

```css
/* work.css */
.error-message { color: red; font-size: 18px; }
.data-table    { border-collapse: collapse; width: 100%; }
```

```html
<p class="error-message">エラーメッセージ</p>
<table class="data-table">
```

#### チェックポイント

- HTML属性に `style="..."` が使われていないか
- スタイルはCSSファイルに定義してクラスで適用しているか

---

### 6. 確認画面→完了画面へのデータ送信（データ改ざんリスク）

#### 間違い方

ファイル: `confirm.php`

```html
<!-- NG: 確認画面のhiddenフィールドで入力値を完了画面に送信 -->
<form action="complete.php" method="post">
  <input type="hidden" name="name"    value="<?= $name ?>">
  <input type="hidden" name="age"     value="<?= $age ?>">
  <input type="hidden" name="gender"  value="<?= $gender ?>">
  <input type="hidden" name="inquiry" value="<?= $inquiry ?>">
  <button type="submit">送信する</button>
</form>
```

ブラウザの開発者ツールでhiddenフィールドの値を書き換えて送信できてしまう（バリデーション済みの値が改ざんされるリスク）。

#### 修正案

入力値はセッションに保存し、完了画面ではセッションの値を使ってDB登録する。

```php
// input.php: バリデーション後にセッション保存
session_start();
$_SESSION['contact'] = [
    'name'    => $name,
    'age'     => $age,
    'gender'  => $gender,
    'inquiry' => $inquiry,
];
header('Location: confirm.php');
exit;
```

```php
// complete.php: セッションからDB登録
session_start();
$contact = $_SESSION['contact'];
// $contact['name'] などを使ってINSERT
session_destroy();
```

#### チェックポイント

- 確認画面のフォームに入力値をhiddenで含めていないか
- 入力値がセッションを経由して完了画面に渡されているか
- 完了後にセッションがリセットされているか

---

### 7. Docker設定とPHPの接続情報の不一致

#### 間違い方

ファイル: PHP接続ファイル

```php
// NG: docker-compose.ymlのDB名と異なる
$dsn = 'mysql:host=localhost;dbname=work;charset=utf8';

// NG: ポートが異なる
$dsn = 'mysql:host=localhost;port=3307;dbname=database;charset=utf8';
```

`docker-compose.yml` では `MYSQL_DATABASE: database` と定義されているにもかかわらず、PHPで異なるDB名を指定するとエラーになる。

#### 修正案

```php
// OK: docker-compose.ymlの定義と一致させる
$dsn = 'mysql:host=mysql;dbname=database;charset=utf8';
$user = getenv('MYSQL_USER');
$pass = getenv('MYSQL_PASSWORD');
```

`docker-compose.yml` の `environment` と `services` の `host` 名を確認して一致させる。

#### チェックポイント

- PHPの接続情報（`dbname`・`host`・`port`）が `docker-compose.yml` の定義と一致しているか
- `docker compose up` 後にDB接続エラーが発生しないか

---

### 8. SQLコメントの書き方が間違っている

#### 間違い方

ファイル: SQLファイル

```sql
問題１
SELECT * FROM students;

問題２
SELECT * FROM scores;
```

SQL文以外のテキストをそのまま書いており、一括実行するとエラーになる。

```sql
-- NG: --のすぐ後ろにスペースなし（コメント扱いされない場合がある）
--問題１
SELECT * FROM students;
```

#### 修正案

```sql
-- 問題１（--の後ろにスペースを入れる）
SELECT * FROM students;

/* 問題２（ブロックコメントも使用可） */
SELECT * FROM scores;
```

#### チェックポイント

- 問題番号や説明文がSQLコメント構文（`--` または `/* */`）になっているか
- `--` の後にスペースが入っているか
- ファイル全体を一括実行してもエラーが出ないか

---

### 9. 不要なファイルがPRに含まれている

#### 間違い方

以下のようなファイルがPRに含まれているケースが多い。

- `debug.php`・テスト用PHPファイル
- 別単元のファイル（CSS・PHP・JS等）の差分
- スクリーンショット画像
- 不要なスクリプトファイル

#### 修正案

提出前に `git diff` でPRに含まれる差分を確認し、不要なファイルを削除してからpushする。

#### チェックポイント

- `debug.*`・`test*` ファイルが差分に含まれていないか
- 無関係な単元のファイルが含まれていないか

---

### 10. DB接続処理の重複・共通化されていない

#### 間違い方

ファイル: `complete.php`・`list.php`

```php
// NG: complete.phpとlist.phpでそれぞれ独立してDB接続を書いている
// complete.php
$pdo = new PDO('mysql:host=mysql;dbname=database', 'user', 'pass');

// list.php（別の接続方法で書いており不統一）
$link = mysqli_connect('mysql', 'user', 'pass', 'database');
```

接続方法が統一されておらず、変更時に複数箇所を修正する必要がある。

#### 修正案

接続専用ファイルを作成して各ファイルから `require_once` で呼び出す。

```php
// db.php（接続専用ファイル）
<?php
$dsn = 'mysql:host=mysql;dbname=database;charset=utf8';
$pdo = new PDO($dsn, getenv('MYSQL_USER'), getenv('MYSQL_PASSWORD'));
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

```php
// complete.php・list.phpから呼び出す
<?php
require_once 'db.php';
// $pdo が使える
```

#### チェックポイント

- DB接続処理がDB接続専用ファイルに集約されているか
- 全ファイルで同じ接続方式（PDO）が使われているか

---

## まれな指摘（Long-Tail）

---

### セキュリティ

#### SQLインジェクション対策（バインド変数の未使用）

**間違い方**

```php
// NG: 変数を文字列結合でSQL文に直接埋め込んでいる
$sql = "SELECT * FROM users WHERE name = '" . $name . "'";
$pdo->query($sql);
```

悪意のある文字列（`' OR '1'='1` など）を入力するとSQLが改ざんされる。

**修正案**

```php
// OK: プリペアドステートメントを使う
$stmt = $pdo->prepare('SELECT * FROM users WHERE name = :name');
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->execute();
```

---

#### DB接続にrootユーザーを使用

**間違い方**

```php
$pdo = new PDO('mysql:host=mysql;dbname=database', 'root', 'rootpass');
```

`root` は全権限を持つため、漏洩時の被害が最大になる。

**修正案**

`docker-compose.yml` に定義された一般ユーザー（通常は `user`）で接続する。

---

#### DB接続情報のハードコーディング

**間違い方**

```php
// NG: 接続情報をコードに直書き
$pdo = new PDO('mysql:host=mysql;dbname=database', 'user', 'password123');
```

コードが漏洩すると認証情報が流出する。

**修正案**

`docker-compose.yml` の `environment` に接続情報を定義し、PHPから `getenv()` で読み取る。

---

### バリデーション

#### 年齢・性別の選択肢外の値に対するバリデーションが未実装

**間違い方**

```php
// NG: 必須チェックしかない
if (empty($_POST['age'])) {
    $errors['age'] = '年齢を選択してください';
}
// 選択肢外の値（例: age=999）が送信されても通ってしまう
```

開発者ツールで `option` の `value` を書き換えると任意の値を送信できてしまう。

**修正案**

```php
// OK: 許可する値のリストと照合する
$allowedAges = [1, 2, 3, 4, 5]; // 実際の選択肢のvalue値
if (!in_array((int)$_POST['age'], $allowedAges, true)) {
    $errors['age'] = '年齢の値が不正です';
}
```

---

#### チェックボックスの未選択時のハンドリング欠落

**間違い方**

```php
// NG: チェックボックスが未選択の場合$_POSTにキーが存在せずエラー
$displayFlg = $_POST['display_flg'];  // Undefined array key
```

**修正案**

```php
// OK: isset()または??演算子で未送信時を処理
$displayFlg = isset($_POST['display_flg']) ? 1 : 0;
// または
$displayFlg = $_POST['display_flg'] ?? 0;
```

---

### SQL品質

#### 問7で分類判定にsubject_idを使っている

**間違い方**

```sql
-- NG: 科目IDを列挙して文系・理系を判定（科目が増えると対応できない）
SELECT
    CASE
        WHEN subject_id IN (1, 2, 3) THEN '文系'
        WHEN subject_id IN (4, 5, 6) THEN '理系'
    END AS category_name
FROM scores;
```

**修正案**

```sql
-- OK: categoryカラムを使って判定（汎用性が高い）
SELECT
    CASE category
        WHEN 1 THEN '文系'
        WHEN 2 THEN '理系'
    END AS category_name
FROM subjects;
```

---

#### SELECT * の使用

**間違い方**

```sql
-- NG: 全カラムを取得している
SELECT * FROM contact_info;
```

**修正案**

```sql
-- OK: 必要なカラムのみ取得する
SELECT id, name, age, gender, inquiry, created_at
FROM contact_info
WHERE display_flg = 1;
```

データ量が増えた際のパフォーマンス低下を防ぐ。

---

#### 長いJOINクエリを1行で書いている

**間違い方**

```sql
-- NG: 句が長く可読性が低い
SELECT students.name, AVG(scores.score) AS avg FROM students JOIN scores ON students.id = scores.student_id GROUP BY students.id ORDER BY avg DESC;
```

**修正案**

```sql
-- OK: 句ごとに改行してインデント
SELECT
    students.name,
    AVG(scores.score) AS avg
FROM
    students
    JOIN scores ON students.id = scores.student_id
GROUP BY
    students.id
ORDER BY
    avg DESC;
```

---

### PHP品質

#### header()リダイレクト後にexitを呼んでいない

**間違い方**

```php
// NG: headerの後も後続処理が実行されてしまう
header('Location: input.php');
// この下の処理も実行されてしまう
$pdo->query('INSERT INTO ...');
```

**修正案**

```php
// OK: headerの後は必ずexit
header('Location: input.php');
exit;
```

---

#### アプリ内でCREATE TABLEを実行している

**間違い方**

```php
// NG: db.phpの中でテーブル作成を実行
$pdo->exec('CREATE TABLE IF NOT EXISTS contact_info (...)');
```

ページを開くたびに `CREATE TABLE` が実行され無駄な処理が走る。

**修正案**

テーブル作成は `.sql` ファイルに切り出し、初回セットアップ時に手動で実行する。`db.php` はDB接続のみを担当する。

---

#### 一覧画面のNo.表示にDB idを使っている

**間違い方**

```php
// NG: 非公開レコード（display_flg=0）が存在すると番号が飛ぶ
foreach ($rows as $row) {
    echo '<td>' . $row['id'] . '</td>';
}
```

**修正案**

```php
// OK: ループカウンターで連番を生成
$no = 1;
foreach ($rows as $row) {
    echo '<td>' . $no++ . '</td>';
}
```

---

### ファイル管理・命名

#### ファイル名にスペースや日本語を使っている

**間違い方**

```
CREATE TABLE MYSQL.sql   ← スペース入り
SQL問題1.sql             ← 日本語
```

**修正案**

```
create_table.sql
problem_01.sql
```

ファイル名は英数字とアンダースコアのみで構成する。

---

#### created_at・updated_atのデフォルト設定が間違っている

**間違い方**

```sql
-- NG: DEFAULT NULLはほぼあり得ない
created_at DATETIME DEFAULT NULL,
updated_at DATETIME DEFAULT NULL
```

**修正案**

```sql
-- OK: 自動で現在時刻をセット
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
```
