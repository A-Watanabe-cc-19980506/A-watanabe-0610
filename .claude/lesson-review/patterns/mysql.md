---
last_pr: 1240
---
# MySQL レビュー指摘事例集

MySQL学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### テーブル作成SQLファイルが提出されていない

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

### gendカラムを0/1のまま表示している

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

### JOINの主テーブル選択が逆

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

### 確認画面→完了画面へのデータ送信（データ改ざんリスク）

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

### Docker設定とPHPの接続情報の不一致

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

### SQLコメントの書き方が間違っている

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

### DB接続処理の重複・共通化されていない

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| SQLインジェクション対策（バインド変数の未使用） | `$pdo->query($sql)` に変数を文字列結合で埋め込んでいる | プリペアドステートメント（`prepare`/`bindValue`/`execute`）を使う | - |
| DB接続にrootユーザーを使用 | `new PDO(..., 'root', ...)` | `docker-compose.yml` に定義された一般ユーザーで接続する | 漏洩時の被害最大化を避ける |
| DB接続情報のハードコーディング | `new PDO('mysql:host=...', 'user', 'password123')` にパスワードが直書き | `docker-compose.yml` の `environment` に定義し `getenv()` で読み取る | - |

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| チェックボックスの未選択時のハンドリング欠落 | `$_POST['display_flg']` を直接参照（未選択時にキーが存在しない） | `isset()` または `??` 演算子で未送信時を処理（`$_POST['display_flg'] ?? 0`） | - |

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| SELECT * の使用 | `SELECT * FROM` | 必要なカラムのみ指定する | データ量増加時のパフォーマンス低下を防ぐ |
| 長いJOINクエリを1行で書いている | JOIN/GROUP BY/ORDER BY を含む1行の長いSQL | 句ごとに改行してインデントする | - |
| `INT(N)` の表示幅指定 | `INT(1)`、`TINYINT(1)` のように括弧に数値 | 表示幅指定は MySQL 8.0.17 以降非推奨。`INT`、`TINYINT` とのみ書く | - |
| テーブルの文字セット未指定 | `CREATE TABLE` に `DEFAULT CHARSET` がない | `DEFAULT CHARSET=utf8mb4` を末尾に追加。絵文字・多言語対応のため | - |
| データ型指定が小文字 | `int`、`varchar`、`datetime` など小文字 | `INT`、`VARCHAR`、`DATETIME` と大文字で統一。MySQLは区別なしだが慣例 | - |
| `AUTO_INCREMENT` 初期値が無意味な値 | `AUTO_INCREMENT=6` など1以外の固定値 | 意図がなければ `AUTO_INCREMENT=1`、または省略する | - |

### PHP品質

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| header()リダイレクト後にexitを呼んでいない | `header('Location: ...')` の直後に `exit` がない | `header()` の直後に `exit;` を追加 | headerの後も後続処理が実行されてしまう |
| 例外メッセージをそのまま画面に出力している | `catch` 内で `echo $e->getMessage()` や `var_dump` | `error_log($e->getMessage())` でログに記録し、画面には汎用メッセージを表示 | エラー詳細がユーザーに見えるとセキュリティリスク |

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| ファイル名にスペースや日本語を使っている | `CREATE TABLE MYSQL.sql`、`SQL問題1.sql` など | 英数字とアンダースコアのみで構成する（`create_table.sql` 等） | - |
| created_at・updated_atのデフォルト設定が間違っている | `DATETIME DEFAULT NULL` | `DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP`（updated_at は `ON UPDATE CURRENT_TIMESTAMP` も追加）に変更 | - |
