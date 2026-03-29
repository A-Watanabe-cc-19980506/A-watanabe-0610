---
last_pr: 1235
---
# CSS レビュー指摘事例集

CSS学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### brタグをレイアウト調整に使っている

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

### 画像・CSSのパスが絶対パスや見本サイトのURLになっている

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

### CSSクラスの冗長性（同じスタイルの繰り返し定義）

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

### タグの閉じ忘れ

#### 修正案

開始タグと閉じタグを1対1で対応させる。VS Code では対応タグが自動ハイライトされる機能を活用する。

#### チェックポイント

- 全 `<div>` に対応する `</div>` があるか
- 開発者ツールでDOM構造を確認してネストが正しいか確認する

---

### hoverの色変化範囲が文字より広すぎる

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

### HTMLのDOM構造が非推奨または意味的に不適切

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| クラス名にローマ字や日本語を使っている | `.maru`、`.hishigata`、`.丸い` などのクラス名 | 英語で役割を表す名前に変更（`.circle`、`.diamond`） | - |
| クラス名に連番を使っている | `.div01`、`.div02` などの連番クラス | 要素の役割・内容を表す名前に変更（`.header-nav`、`.product-card`） | - |

### レイアウト設計

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| 固定値（px）で位置を強引に指定している | `position: absolute` + `top: 823px` など大きな固定値 | `bottom`/`right` を使うか、flexbox で配置。中央は `transform: translate(-50%, -50%)` | 画面幅が変わるとずれる |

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

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| デフォルト値のプロパティを明示的に書いている（冗長） | `display: block` を `div` に指定など | ブラウザのデフォルト値と同じプロパティは省略する | - |
| CSS構文エラー・スペルミス | `mardin`、`text-align: relative` など存在しないプロパティ/値 | Stylelint などで検出して修正 | - |
| 空の `<div>` で余白を取っている | `<div></div>` や `<br>` が連続 | CSSの `margin` / `padding` で余白を実現する | - |
| ホバー時の色変化が実装されていない | ナビゲーション `a` タグに `:hover` 擬似クラスが定義されていない | `a:hover { color: xxx; }` を追加 | 見本サイトのホバー動作と一致させる |
| `<html>` タグに `lang="ja"` がない | `<html>` のみで `lang` 属性なし | `<html lang="ja">` に修正 | HTML単元でも同様の指摘あり |

### ファイル管理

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
