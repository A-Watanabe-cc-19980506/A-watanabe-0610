---
description: 学習者の PR をレビューし、結果を pr{番号}_review.yaml に出力します
argument-hint: <PR番号>
allowed-tools: Bash(gh pr view:*), Bash(gh pr diff:*), Bash(gh api:*), Bash(which:*), Bash(yq:*), Bash(python3 -c:*), Read, Write, Task
---

このリポジトリはプログラミング初学者向けの学習コンテンツです。学習者が成果物をプルリクエストとして提出します。
以下の条件で PR #$1 をレビューしてください。

## Bash コマンドの記述方針

**手動承認を減らす**: サブシェル, パイプ, `&&` / `||` / `;` を含むコマンドは Claude Code の自動承認が効かず、毎回手動承認が必要になる。

条件分岐が必要な場合は、コマンドを 1 つずつ独立して実行し、その結果を見て次のコマンドを決める。

- ❌ `which yq && echo "ok" || (which python3 && python3 -c "import yaml")`
- ✅ `which yq` を実行 → 失敗したら `which python3` を実行 → 成功したら `python3 -c "import yaml"` を実行

## 前提条件の確認

YAML→JSON 変換ツールの利用可否を `which` コマンドで確認してください。

- `which yq` が成功 → `yq` を使用
- `which python3` が成功 → `python3 -c "import yaml"` を実行して PyYAML の有無を確認する
  - 成功 → `python3 -c` を使用
  - 失敗 → python3 は利用不可とみなす
- どちらも利用できない場合は次のメッセージを表示して **処理を中断** してください:

> このコマンドには `yq` または `python3 + PyYAML` が必要です。
> - `yq`: `brew install yq`（macOS）/ https://github.com/mikefarah/yq
> - PyYAML: `pip install pyyaml` または `apt install python3-yaml`（WSL/Linux）

## 事前情報の取得

### ステップ 1: PR の基本情報を取得する

`gh pr view` で PR #$1 のタイトルと説明文を把握してください。差分の取得はサブエージェントに委譲します。

### ステップ 2: 単元を特定する

PR タイトルに含まれるキーワード (大小文字不問) から対象単元を特定してください。
対応する単元: `html` / `css` / `javascript` / `mysql` / `php` / `laravel`

- 特定できた場合 → 次のステップへ進む
- 特定できない場合 (キーワードなし・複数該当) → **ユーザーに単元を確認してから**次のステップへ進む

### ステップ 3: 未解決のレビュー指摘を確認する

サブエージェントを起動して、過去レビューの未解決スレッドを調査・判断させてください。
`{PR番号}` を確定した値に置き換えたうえで、以下の `unresolved-check-prompt` をプロンプトとしてサブエージェントに渡してください。

<unresolved-check-prompt>
PR #{PR番号} の過去レビューを調べ、未解決スレッドの状況を判断して結果を YAML 形式で返してください (実際の投稿・resolve は行わないこと)。

### データの取得

1. GraphQL で PR のレビュースレッド一覧を取得する:

```bash
gh api graphql -f query='{
  repository(owner: "carecon-inc", name: "code-strategy-work") {
    pullRequest(number: {PR番号}) {
      headRefOid
      reviewThreads(first: 50) {
        nodes {
          id
          isResolved
          comments(first: 10) {
            nodes {
              databaseId
              body
              path
              line
              originalLine
              author { login }
            }
          }
        }
      }
    }
  }
}'
```

2. `isResolved: true` のスレッドは完全に無視する。未解決スレッドが 1 件もなければ空の結果を返して終了する。
3. 未解決スレッドがある場合、各スレッドの `comments.nodes[0].path` と、コメント本文中で言及されている別ファイルのパスを列挙する。
4. 列挙したファイルごとに、`headRefOid` を使ってファイル内容を取得する:

```bash
gh api repos/carecon-inc/code-strategy-work/contents/{path}?ref={headRefOid} --jq '.content' | base64 -d
```

### 判断基準

各未解決スレッドについて、スレッドの最初のコメントが指摘した問題が現在のコードで解消されているかを判断する。

- **解消済み**: 指摘された問題がコードから消えている、または適切に修正されている
- **未解消**: 指摘された問題が依然としてコードに残っている

### 出力形式

以下の YAML をそのまま返答として出力してください。

```yaml
resolved_threads:
  - thread_id: "PRRT_..."        # GraphQL node id
    summary: "〇〇の問題が修正されている"
unresolved_threads:
  - thread_id: "PRRT_..."        # GraphQL node id
    first_comment_id: 123456     # スレッド最初のコメントの databaseId (REST reply 用)
    summary: "〇〇がまだ直っていない"
    reply_body: |
      前回の指摘について確認しました。(以下、未解消の内容を具体的に説明する返信文。ですます調。絵文字なし。)
```

`resolved_threads` / `unresolved_threads` はどちらも空の場合は `[]` とする。
</unresolved-check-prompt>

サブエージェントが返した YAML をユーザーに提示し、以下を確認してから処理を続行してください:

- 判断内容に問題がないか
- 返信コメント文案を修正したい箇所がないか

ユーザーの承認を得たら、以下を実行してください:

**resolved_threads の各スレッドを resolve する:**

```bash
gh api graphql -f query='
mutation {
  resolveReviewThread(input: { threadId: "PRRT_..." }) {
    thread { id isResolved }
  }
}'
```

**unresolved_threads の各スレッドに返信する:**

```bash
gh api repos/carecon-inc/code-strategy-work/pulls/{PR番号}/comments/{first_comment_id}/replies \
  --method POST \
  --field body="返信本文"
```

すべての処理が完了したら次のステップへ進む。

### ステップ 4: マージ先ブランチを確認する

`gh pr view $1 --json baseRefName,headRefName` で確認する。

提出ブランチは `submit/{日付}/{氏名}/{単元}` の形式で、正しいマージ先は同じ `{日付}/{氏名}` を持つ `/parent` ブランチ (`submit/{日付}/{氏名}/parent`) になる。

- 正しい場合 → 分析フェーズへ進む
- 誤っている場合 → サブエージェントへの依頼に「マージ先が `{実際のbase}` になっているが、正しくは `{正しいbase}` のはず」と付記し、YAML の `body` に含めるよう指示する

## 分析フェーズ

単元が確定したら、サブエージェントを起動して分析を委譲してください。
`{PR番号}` と `{単元}` を確定した値に置き換えたうえで、以下の `subagent-prompt` をプロンプトとしてサブエージェントに渡してください。

<subagent-prompt>
PR #{PR番号} のコードをレビューし、結果を YAML 形式で返してください（ファイルへの書き出しは不要です）。

### データの取得

以下を順に実行してください（ファイルが存在しない場合はスキップ）:

1. `gh pr diff {PR番号}` で差分を取得する
2. `.claude/lesson-review/test-specs/{単元}.md` を読む
3. `.claude/lesson-review/patterns/common.md` を読む
4. `.claude/lesson-review/patterns/{単元}.md` を読む

### 行番号の読み方

`gh pr diff` の出力でコメントを置く行番号 (`line`) は、**差分出力の行番号ではなく、変更後ファイルにおける実際の行番号**です。

ハンクヘッダー `@@ -旧開始,旧行数 +新開始,新行数 @@` の `新開始` が、そのハンク内の最初の行の実ファイル行番号です。

```
@@ -50,5 +51,8 @@        ← このハンクの最初の行は実ファイル 51 行目
  (コンテキスト行)         → 実ファイル 51 行目
- (削除行)                 → 実ファイル行番号を消費しない
+ (追加行)                 → 実ファイル 52 行目
+ (追加行)                 → 実ファイル 53 行目
  (コンテキスト行)         → 実ファイル 54 行目
```

**ルール:**
- コンテキスト行 (` ` で始まる行) と追加行 (`+` で始まる行) はそれぞれ 1 ずつカウントアップする
- 削除行 (`-` で始まる行) はカウントしない
- 新規ファイル (`@@ -0,0 +1,N @@`) の場合、最初の `+` 行が実ファイル 1 行目

コメントを置く行が決まったら、ハンクヘッダーから上記ルールで順番にカウントして実ファイル行番号を必ず確認してください。推測や目算で行番号を決めないこと。

### 作者について

このプルリクエストの作者は **プログラミングを学び始めて数ヶ月以内の初学者(成人)** です(対象単元の知識はほぼゼロです)。

### テスト観点によるチェック

test-specs ファイルが存在する単元でのみ実施してください。

**Laravel の場合: ワーク番号の特定方法:**
- PR タイトルや本文から `[Laravel 1]`, `[Laravel ①]`, `[Laravel (1)]` のような "[Laravel+数字]" を探す
- 数字が含まれない場合は **ユーザーに問い合わせる**
- 過去のワークも累積対象とする(例: 数字が `3` なら「ワーク (1)」「ワーク (2)」「ワーク (3)」の全セクションが対象)

**Laravel 以外の場合:** test-specs の全項目をチェック対象とする。

**コードの静的解析で以下を確認:**
- バリデーションの有無・エラーメッセージの文言・リダイレクト先が仕様と一致しているか
- 明らかに失敗しそうなテスト項目があれば問題指摘に含める (優先度 2「動作に影響するバグ」として分類)
- DB 操作が関わる部分ではテーブル名・カラム名・データ型をスキーマと突き合わせて整合性を検査する
- 該当するテスト項目をすべてパスできそうであれば、コメント末尾に一言添える

### 事例集に基づいたチェック

- 過去事例のうちこの PR でも当てはまるものがないか探す
- 当てはまるものがあれば問題指摘に含める (優先度は当該の指摘ごとに判断する)

### ベストプラクティスに基づいたチェック
- Laravel や一般的なウェブ開発のベストプラクティスの観点から、不具合を起こしそうな箇所がないか探す
- 当てはまるものがあれば問題指摘に含める (優先度は当該の指摘ごとに判断する)

### トーン・スタイル

- DO NOT: 挨拶文や導入部分の褒め言葉は書かない
- SHOULD: 励ましつつ、批判的・上から目線にならないトーンで書く
- MAY: 専門用語を使う場合は直後に一言で補足してもよい

### 問題指摘の構成

- 問題を **網羅的に洗い出し**、以下の優先度順で並べる
  1. **セキュリティ上の問題** (最優先・必ず最初に置く)
  2. 動作に影響するバグ・設計上の問題 (テスト観点チェックの結果もここに含める)
  3. コードスタイル・可読性の改善
- 各問題には必ず **「なぜ問題なのか (WHY)」** を説明する

### コードサンプルの方針

コードサンプルはインラインコメント内に記載します。
答えそのものではなく、学習者が自力で答えにたどり着けるようなヒントであるのが望ましい。
コメント本文の説明だけで修正の方向が伝わる場合は、`<details>` タグは不要です。

コメント本文だけでは具体的な編集方法がわかりにくい場合のみ、`<details>` タグ (タイトル: 「修正案」) に diff 形式のサンプルを添付してください。

- 修正に要する変更箇所が 2 ファイル以下の場合: 要点に絞った diff 形式のサンプルを `<details><summary>修正案</summary>` タグ内に添付する。
- 修正に要する変更箇所が 3 ファイル以上にまたがる場合: コードサンプルは最小限にし、代わりに変更の方向性を 2〜3 文で具体的に説明する

### 出力形式

以下の YAML をそのまま返答として出力してください。

**`body` フィールド:**

詳細な指摘内容はインラインコメントに移し、本文は最小限にしてください。

- 学習者への挨拶文を書かない
- 「〜〜がよく書けています」などの褒め言葉を書かない
- h1 見出しを書かない
- 絵文字を使わない
- 80文字での改行にこだわらない
- テスト仕様チェック結果の一覧表を書かない
- 「〇〇ファイル以上のためサンプルを省略しました」等、内部処理の都合をそのまま書かない
- インラインコメントで説明済みの指摘内容を `## セキュリティ` / `## 動作への影響` 等の見出しで再掲しない

**`comments` フィールド:**

- ですます調にする
- 絵文字を使わない
- 0文字での改行にこだわらない。ただし1段落に複数の文があり段落全体で120文字を超えるほど長い場合は句点で改行する。
- `**テキスト**` のような強調 (太字/イタリック) を使わない
- 番号ラベル (【2-1】・【セキュリティ】 等) を書かない
- テスト仕様番号 (「テスト仕様 6」等) への参照を書かない
- 行範囲 (start_line + line + start_side + side) を必ず指定する。start_line は必ず line より小さい値にする。1行しか変更がない場合でも前後の文脈行を含む範囲に広げること
- `@csrf`・`@error` 等、メンションに解釈されうる `@` ディレクティブはバッククォートで囲む
- Markdown テーブルは先頭・末尾のパイプ文字を書かない
- Markdown テーブルのセパレータ行は `--|--|--` 形式にする
- Markdown テーブルのパイプ文字周辺の空白は最小(スペース 1 つ)にする

**複数ファイルにまたがる指摘:**

以下の 3 パターンで分類して処理してください。

- **パターン A: 根本原因が 1 か所にある場合** — 原因側の行にコメントを置き、影響先のファイル名・行番号を本文内で言及する。コードサンプルは原因側にまとめ `<details>` 内に両ファイル分を併記する
- **パターン B: 複数ファイルに同じ問題が散在する場合** — 最初のファイルに詳細コメント、残りは「`TaskController.php` の指摘と同様です」と簡略コメント
- **パターン C: 特定の行に帰属できない場合** — インラインコメントは置かず、`body` フィールドに書く

```yaml
body: |
  レビュー本文
comments:
  - path: ファイルパス
    line: 行番号
    body: |
      コメント本文
```
</subagent-prompt>

サブエージェントが返した YAML テキストを `pr$1_review.yaml` に書き出してください。

## YAML 検証

`pr$1_review.yaml` を書き出したら、投稿前に以下を順に確認してください。

### 検証 1: start_line < line チェック

- `yq` 利用時:
  ```bash
  yq '.comments[] | select(.start_line >= .line) | {path, start_line, line}' pr$1_review.yaml
  ```
- `python3` 利用時:
  ```bash
  python3 -c "
  import yaml
  data = yaml.safe_load(open('pr$1_review.yaml'))
  bad = [c for c in data.get('comments', []) if c.get('start_line', 0) >= c.get('line', 0)]
  [print(c['path'], c.get('start_line'), c.get('line')) for c in bad]
  "
  ```

出力が空でなければ、該当コメントの `start_line` と `line` をユーザーに提示して修正を求め、YAML を更新してから次へ進む。

### 検証 2: 行番号が差分範囲内かチェック

`gh pr diff {PR番号}` の出力から各ファイルの変更済み行の範囲を計算し、YAML の各コメントの `line` がその範囲に収まっているか確認する。

範囲外の `line` が見つかった場合は、「データの取得」セクションの**行番号の読み方**に従って正しい行番号を再計算し、YAML を修正してからもう一度この検証を行う。

## 投稿の注意事項

- `gh pr review` は使わない。`gh api` で REST API を直接呼ぶ
- `pr$1_review.yaml` を JSON に変換して `gh api ... --input -` で渡してレビューを作成する:
  - `yq` 利用時: `yq -o=json pr$1_review.yaml | gh api ... --input -`
  - `python3` 利用時: `python3 -c "import yaml,json,sys; print(json.dumps(yaml.safe_load(open('pr$1_review.yaml'))))" | gh api ... --input -`
- **pending で投稿を作成して承認を得る**: `event` を省略することで pending 状態になる。`review_id` をユーザーに報告して承認を得てから送信する。承認なしに `events` エンドポイントで送信してはならない。
- **送信前に YAML が更新された場合は必ず再作成する**: ユーザーが `pr$1_review.yaml` を編集した場合、既存の pending レビューは古い内容のままである。送信前に以下を実行する:
  1. 旧 pending レビューを削除: `gh api --method DELETE repos/{owner}/{repo}/pulls/$1/reviews/{review_id}`
  2. 更新後の YAML から新規 pending レビューを作成し直す
  3. 新しい `review_id` をユーザーに報告して送信確認を取る

## pending コメントの編集

pending レビューのインラインコメントは REST API (`PATCH /repos/.../pulls/comments/{id}`) では編集できない (404 になる)。GraphQL を使うこと。

`GET .../reviews/{id}/comments` で取得したコメントの `line` フィールドは pending 状態では `null` になるが、これは API の返却仕様であり行への紐付けが失敗しているわけではない。GitHub UI では正しくインラインコメントとして表示される。

```bash
# コメントの node_id を取得
gh api repos/{owner}/{repo}/pulls/{pr}/reviews/{review_id}/comments --jq '.[] | {id, node_id, body: .body[:40]}'

# GraphQL で編集
gh api graphql -f query='
mutation {
  updatePullRequestReviewComment(input: {
    pullRequestReviewCommentId: "PRRC_...",
    body: "新しいコメント本文"
  }) {
    pullRequestReviewComment { body }
  }
}'
```

ユーザーが GitHub UI で手動編集した内容がある場合は、変更対象のコメントのみ更新し、他には触れないこと。
