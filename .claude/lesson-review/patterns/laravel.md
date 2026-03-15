---
last_pr: 1197
---
# Laravel レビュー指摘事例集

Laravel学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 目次

- [頻出指摘（Fat-Head）](#頻出指摘fat-head)
  - [マジックナンバー](#1-マジックナンバー)
  - [外部キーの型不一致](#2-外部キーの型不一致)
  - [長テキストの省略表示漏れ](#3-長テキストの省略表示漏れ)
  - [FormRequestを使わないバリデーション](#4-formrequestを使わないバリデーション)
  - [バリデーションエラーメッセージが英語のまま](#5-バリデーションエラーメッセージが英語のまま)
  - [バリデーションエラーの表示位置・表示方法の誤り](#6-バリデーションエラーの表示位置表示方法の誤り)
  - [確認画面のセキュリティ不備（hiddenフィールド経由の入力送信）](#7-確認画面のセキュリティ不備hiddenフィールド経由の入力送信)
  - [インラインスタイル（style属性）の多用](#8-インラインスタイルstyle属性の多用)
  - [お気に入りボタンの二度押し防止未実装](#9-お気に入りボタンの二度押し防止未実装)
  - [税込み価格の表示漏れ](#10-税込み価格の表示漏れ)
  - [DatabaseSeeder未設定](#11-databaseseeder未設定)
  - [ログアウト処理の不完全](#12-ログアウト処理の不完全)
- [まれな指摘（Long-Tail）](#まれな指摘long-tail)
  - [ファイル・命名規則](#ファイル命名規則)
  - [ルーティング設計](#ルーティング設計)
  - [マイグレーション・DB](#マイグレーションdb)
  - [コントローラー・設計](#コントローラー設計)
  - [フロントエンド・CSS](#フロントエンドcss)
  - [Laravelの機能活用不足](#laravelの機能活用不足)
  - [Git・PR運用](#gitpr運用)
  - [コード品質全般](#コード品質全般)

---

## 頻出指摘（Fat-Head）

---

### 1. マジックナンバー

#### 間違い方

ファイル: `app/Http/Controllers/Auth/LoginController.php` など複数

```php
// NG: 1 が何を意味するか読んだ人にはわからない
if ($user->role === 1) {
    return redirect('/admin');
}
```

ロール判定に生の数値 `0` / `1` を直接コードに書いている。
ミドルウェア、コントローラー、Blade など複数箇所に散在するケースが多い。

#### 修正案

Userモデルに定数を宣言し、各所で参照する。

```php
// app/Models/User.php
class User extends Authenticatable
{
    public const ROLE_USER  = 0;
    public const ROLE_ADMIN = 1;
}
```

```php
// app/Http/Controllers/Auth/LoginController.php
use App\Models\User;

if ($user->role === User::ROLE_ADMIN) {
    return redirect('/admin');
}
```

#### チェックポイント

- `role === 1` `role == 1` `role != 1` を含むファイルをすべて確認する
- Blade ファイル（`@if($user->role === 1)`）も対象
- `tax * 1.1` のように税率を直書きするケースも同様（`TAX_RATE` 定数化を推奨）

---

### 2. 外部キーの型不一致

#### 間違い方

ファイル: `database/migrations/****_create_favorites_table.php`

```php
// NG: increments() は UNSIGNED INT を生成する
$table->increments('id');           // users テーブル

// 一方 favorites テーブルで unsignedBigInteger を指定すると型が合わない
$table->unsignedBigInteger('user_id');
$table->foreign('user_id')->references('id')->on('users');
```

`migrate:fresh` を実行すると以下のエラーが発生する：

```
SQLSTATE[HY000]: General error: 3780 Referencing column 'user_id' and referenced
column 'id' in foreign key constraint are incompatible.
```

#### 原因

| 生成メソッド | 型 | 外部キー側の指定 |
|---|---|---|
| `$table->id()` | UNSIGNED BIGINT | `unsignedBigInteger()` |
| `$table->increments('id')` | UNSIGNED INT | `unsignedInteger()` |

2022年以前のテンプレートには `increments()` が含まれていることがあり、現在の Laravel では `id()` が標準。既存の `create_users_table.php` が古い記法のまま残っているケースで発生しやすい。

#### 修正案

```php
// database/migrations/****_create_users_table.php
$table->id();  // increments('id') から変更

// database/migrations/****_create_favorites_table.php
$table->unsignedBigInteger('user_id');
$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
```

#### チェックポイント

- `increments(` を含むマイグレーションファイルが存在する場合は要注意
- `php artisan migrate:fresh` を実行してエラーがないか確認を促す

---

### 3. 長テキストの省略表示漏れ

#### 間違い方

ファイル: `resources/views/admin/product/index.blade.php` など多数

商品名・お知らせタイトルが長い場合に折り返し表示され、テーブルレイアウトが崩れる。

#### 修正案

CSS で `text-overflow: ellipsis` を適用する。

```css
.product-name {
    max-width: 200px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}
```

```html
<td><span class="product-name">{{ $product->name }}</span></td>
```

#### チェックポイント

- 商品名（一覧・お気に入り・カテゴリ別）
- お知らせタイトル（一覧）
- 上記はすべて省略表示が必要
- 商品詳細画面・お知らせ詳細画面は逆に **折り返し表示**（省略しない）が正しい

---

### 4. バリデーションに FormRequest を使っていない

#### 間違い方

ファイル: `app/Http/Controllers/admin/ProductController.php` など

```php
// NG: コントローラーに直書き
public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|max:255',
        'price' => 'required|integer',
    ]);
    // ...
}
```

#### 修正案

```bash
php artisan make:request StoreProductRequest
```

```php
// app/Http/Requests/StoreProductRequest.php
class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'max:255'],
            'price'       => ['required', 'integer', 'digits_between:1,9', 'regex:/^[1-9]/'],
            'category_id' => ['required', 'exists:categories,id'],
            'image_path'  => ['nullable', 'image'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => '商品名は必須です。',
            'price.required'    => '価格は必須です。',
            'price.regex'       => '価格の先頭に0は使えません。',
            'category_id.required' => 'カテゴリは必須です。',
        ];
    }
}
```

```php
// コントローラー側はタイプヒントを変えるだけ
public function store(StoreProductRequest $request)
{
    // $request->validated() でバリデーション済みの値を取得できる
}
```

#### チェックポイント

- FormRequestファイルを作成したのに **コントローラーの引数を差し替えていない** ミスが頻出（バリデーションが実際には効いていない）
- `$request->validate()` がコントローラー内に残っていれば指摘対象

---

### 5. バリデーションエラーメッセージが英語のまま

#### 間違い方

ファイル: `app/Http/Requests/RegisterRequest.php` など

`messages()` メソッドを定義しておらず、エラー表示が `The name field is required.` など英語になる。

#### 修正案

FormRequest の `messages()` メソッドで日本語メッセージを定義する（上記参照）。

または `resources/lang/ja/validation.php` を作成して全体を日本語化する方法もある。その場合、`resources/lang/en/validation.php` は元の英語内容のまま残し、`ja` ディレクトリを新規作成すること（既存の `en` ファイルを書き換えるのは誤り）。

#### チェックポイント

- `messages()` メソッドが `FormRequest` に定義されているか
- `after_or_equal` `regex` など追加したルールのメッセージ定義漏れが多い
- FormRequest全ファイルを確認する

---

### 6. バリデーションエラーの表示位置・表示方法の誤り

#### 間違い方 ① `@error` ディレクティブがない（表示漏れ）

ファイル: `resources/views/admin/product/create.blade.php` など

バリデーションエラーが発生しても画面に表示されない。入力欄の近くに `@error` ディレクティブが書かれていない。

---

#### 間違い方 ② フォーム上部にまとめてエラーを表示する

ファイル: `resources/views/admin/product/create.blade.php` など

```blade
{{-- NG: フォームの先頭にまとめて出している --}}
@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<label for="name">商品名</label>
<input type="text" id="name" name="name">
{{-- 各入力欄の下には何もない --}}
```

見本デザインでは各入力欄のすぐ下にエラーを表示する仕様のため、フォーム上部へのまとめ表示は仕様違反となる。

---

#### 間違い方 ③ 複数エラーが起きているのに最初の1件しか表示しない

ファイル: `resources/views/admin/product/create.blade.php` など

```blade
{{-- NG: $errors->first() でフォーム全体の先頭1件だけ取得 --}}
@if ($errors->any())
    <span class="error">{{ $errors->first() }}</span>
@endif
```

「商品名が未入力」「価格が範囲外」のように複数フィールドにエラーがあっても、先頭の1件しか表示されない。利用者はひとつ修正するたびに次のエラーを知ることになり、使い勝手が悪い。

各入力欄に `@error` を配置しても、同一フィールドに複数ルールが重なる場合は `@error` も先頭1件のみ返す（これは許容範囲）。問題はフィールドをまたいだエラーの取りこぼしである。

---

#### 間違い方 ④ HTML ではなく `alert()` でエラーを表示する

ファイル: `resources/views/admin/product/create.blade.php`、`public/js/` など

```blade
{{-- NG: Bladeでフラッシュメッセージをalertで出す --}}
@if ($errors->any())
    <script>alert('{{ $errors->first() }}')</script>
@endif
```

```javascript
// NG: Ajax送信後のエラーをalertで出す
if (data.errors) {
    alert(Object.values(data.errors).flat().join('\n'));
}
```

`alert()` はブラウザのダイアログを割り込ませるため、見本デザインの「各入力欄の下に表示」という仕様を満たさない。また、ページのデザインと無関係な見た目になる。

---

#### 修正案（共通）

各入力欄のすぐ下に `@error` ディレクティブを配置する。

```blade
<label for="name">商品名</label>
<input type="text" id="name" name="name" value="{{ old('name') }}">
@error('name')
    <span class="error">{{ $message }}</span>
@enderror

<label for="price">価格</label>
<input type="number" id="price" name="price" value="{{ old('price') }}">
@error('price')
    <span class="error">{{ $message }}</span>
@enderror
```

#### チェックポイント

- `@error` の有無を全フォームページ・全フィールドで確認
- フォーム上部に `$errors->any()` や `$errors->all()` でまとめ表示していないか確認
- `$errors->first()`（引数なし）でフォーム全体の1件だけ出していないか確認
- `alert()` でエラーを出力している箇所がないか Blade・JS 両方を確認
- エラーメッセージの **色が黒のまま**（赤にすべき）のケースも散見される
- バリデーションエラー後に **`old()` で入力値を復元していない**（フォームが空になる）ケースも合わせて確認

---

### 7. 確認画面のセキュリティ不備（hiddenフィールド経由の入力送信）

#### 間違い方

ファイル: `resources/views/auth/register_confirm.blade.php` など

```html
<!-- NG: hiddenフィールドで入力値を次画面に渡している -->
<form method="POST" action="/register/complete">
    @csrf
    <input type="hidden" name="name"     value="{{ $data['name'] }}">
    <input type="hidden" name="email"    value="{{ $data['email'] }}">
    <input type="hidden" name="password" value="{{ $data['password'] }}">
    <button type="submit">登録する</button>
</form>
```

ブラウザの開発者ツールで値を書き換えてから送信できるため、データ改ざんが可能。

#### 修正案

確認画面でセッションに保存し、完了画面ではセッションから取り出して登録する。

```php
// RegisterController@confirm（POST: 入力画面 → 確認画面）
public function confirm(RegisterRequest $request)
{
    $data = $request->validated();
    $request->session()->put('register_data', $data);
    return view('auth.confirm', ['data' => $data]);
}
```

```php
// RegisterController@store（POST: 確認画面 → 完了画面）
public function store(Request $request)
{
    $data = $request->session()->pull('register_data');
    if (!$data) {
        return redirect()->route('register');
    }
    User::create([
        'name'     => $data['name'],
        'email'    => $data['email'],
        'password' => Hash::make($data['password']),
        'role'     => User::ROLE_USER,
    ]);
    return view('auth.complete');
}
```

```blade
{{-- 確認画面のフォームには入力値を入れない --}}
<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <button type="submit">登録する</button>
</form>
```

#### チェックポイント

- 確認画面から完了画面への `<form>` に `<input type="hidden">` で入力値が含まれていないか
- 戻るボタンで入力画面に戻ったとき、パスワード以外の入力値が保持されているか（`old()` またはセッションから復元）
- パスワードは確認画面・完了画面では表示・送信しない

---

### 8. インラインスタイル（style属性）の多用

#### 間違い方

ファイル: `resources/views/auth/login.blade.php` など

```html
<!-- NG: style属性を直接記述 -->
<div style="margin-top: 20px; color: red;">
    エラーメッセージ
</div>
```

#### 修正案

```css
/* public/css/login.css または resources/css/login.css */
.error-message {
    margin-top: 20px;
    color: red;
}
```

```html
<div class="error-message">エラーメッセージ</div>
```

#### チェックポイント

- `style="` を含む Blade ファイルを検索して全件確認する
- 指摘後に一部だけ修正して他に残っているケースが多い（横展開の確認を促す）

---

### 9. お気に入りボタンの二度押し防止未実装

#### 間違い方

ファイル: `public/js/favorite.js`

連打すると押した回数だけリクエストが送信される。

```javascript
// NG: ガード処理なし
document.getElementById('favorite-btn').addEventListener('click', () => {
    fetch('/favorites', { method: 'POST', body: ... });
});
```

#### 修正案

```javascript
let isProcessing = false;

document.getElementById('favorite-btn').addEventListener('click', async () => {
    if (isProcessing) return;    // ガード
    isProcessing = true;

    try {
        const response = await fetch(`/favorites/${productId}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        });
        // レスポンス処理
    } catch (e) {
        alert('エラーが発生しました。');
    } finally {
        isProcessing = false;    // 必ずフラグを戻す
    }
});
```

#### チェックポイント

- `favorite.js` に `isProcessing` 相当のフラグがあるか
- `finally` でフラグをリセットしているか

---

### 10. 税込み価格の表示漏れ

#### 間違い方

ファイル: `resources/views/user/index.blade.php` など

```blade
{{-- NG: 税抜き価格をそのまま表示 --}}
{{ $product->price }}円
```

#### 修正案

Productモデルに税込み計算メソッドを定義し、表示側で呼び出す。

```php
// app/Models/Product.php
const TAX_RATE = 1.1;

public function getTaxedPriceAttribute(): int
{
    return (int)($this->price * self::TAX_RATE);
}
```

```blade
{{-- Blade側 --}}
{{ number_format($product->taxed_price) }}円
```

#### チェックポイント

- ユーザー向けの全画面（商品一覧・カテゴリ別・お気に入り・商品詳細）で税込み表示になっているか
- 管理者画面では税込み表示は **不要**
- `1.1` を直書きしている場合はモデルの定数化を促す

---

### 11. DatabaseSeeder未設定

#### 間違い方

ファイル: `database/seeders/DatabaseSeeder.php`

```php
// NG: run() が空のまま、または UserSeeder が呼ばれていない
public function run()
{
    // 何も書かれていない
}
```

`php artisan db:seed` を実行してもシーダーが動かない。

#### 修正案

```php
public function run(): void
{
    $this->call([
        UserSeeder::class,
        CategorySeeder::class,   // 実装②以降で追加
    ]);
}
```

#### チェックポイント

- `php artisan db:seed` だけで全シーダーが動くか
- UserSeeder に管理者ユーザーだけでなく **一般ユーザー** も登録されているか（動作確認が楽になる）
- シーダー内で `use App\Models\User;` などの `use` 宣言が抜けていてエラーになるケースも確認

---

### 12. ログアウト処理の不完全

#### 間違い方

ファイル: `app/Http/Controllers/Auth/LoginController.php`

```php
// NG: セッションが残りセッション固定攻撃のリスク
Auth::logout();
return redirect('/login');
```

#### 修正案

```php
Auth::logout();
$request->session()->invalidate();      // セッションデータを破棄
$request->session()->regenerateToken(); // CSRFトークンを再生成
return redirect('/login');
```

`invalidate()` の呼び出しで `regenerateToken()` も内部的に実行されるため、実質的には `invalidate()` のみでも問題ない。

---

## まれな指摘（Long-Tail）

---

### ファイル・命名規則

#### コントローラーのファイル名・フォルダ名の大文字小文字ミス

**間違い方**

```
app/Http/Controllers/admin/ProductController.php   ← フォルダが小文字
app/Http/Controllers/loginController.php           ← ファイルが小文字始まり
```

Windowsは大文字小文字を区別しないため開発中はエラーにならないが、Linux/macOS環境（本番・レビュー環境）でエラーになる。

**修正案**

```
app/Http/Controllers/Admin/ProductController.php   ← Admin を大文字に
app/Http/Controllers/LoginController.php           ← LoginController を大文字に
```

Laravelのコントローラーはパスカルケースが規約。

---

#### Bladeのviewパスで大文字小文字を誤る

**間違い方**

```php
// NG: ディレクトリ名が Auth（大文字）なのに auth（小文字）で参照
return view('auth.login');   // resources/views/Auth/login.blade.php が見つからない
```

**修正案**

```php
return view('Auth.login');   // ディレクトリ名と一致させる
```

---

#### Bladeファイル名がLaravel規約と合わない

**間違い方**

```
resources/views/admin/product/Details.blade.php   ← 大文字始まり
resources/views/admin/notice/add.blade.php        ← 商品側は create なのに不統一
```

**修正案**

同一機能では命名を統一する。Laravelの ResourceController規約に合わせると `index` / `create` / `show` / `edit` が標準。

---

#### コントローラーのメソッド名がLaravel慣習と乖離

**間違い方**

```php
AuthController::showLogin()   // 慣習では show()
RegisterController::showForm() // 慣習では show() または index()
```

**修正案**

ResourceController の命名に合わせる: `index` `create` `store` `show` `edit` `update` `destroy`

---

### ルーティング設計

#### ルーティングにビジネスロジックを直書き

**間違い方**

```php
// NG: routes/web.php にログイン判定や条件分岐を書く
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 1) {
            return redirect('/admin');
        }
        return view('user.top');
    }
    return view('auth.login');
});
```

**修正案**

条件分岐はコントローラーまたはミドルウェアに移す。`web.php` は URL とコントローラーのマッピングのみに留める。

---

#### 副作用のある操作にGETメソッドを使う

**間違い方**

```php
Route::get('/products/{id}/delete', [ProductController::class, 'destroy']);
```

URLを直打ちするだけで削除が実行できてしまう。

**修正案**

```php
Route::delete('/products/{product}', [ProductController::class, 'destroy']);
```

フォームからは `@method('DELETE')` を使う。

---

#### POST専用ルートにGETでアクセスしたときにLaravelのエラー画面が出る

**間違い方**

`/logout` は `Route::post()` のみ定義されているため、ブラウザのアドレスバーから直接アクセスすると以下のエラーが表示される。

```
Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException
The GET method is not supported for this route. Supported methods: POST.
http://localhost:8081/logout
```

フレームワークの素のエラー画面が出ることはセキュリティ上（サーバー情報の露出）・UX上（ユーザーが混乱する）どちらも望ましくない。

**修正案**

GETルートを別途定義し、適切な画面にリダイレクトする。

```php
// POST /logout → ログアウト処理（既存）
Route::post('/logout', [LoginController::class, 'logout']);

// GET /logout → トップにリダイレクト
Route::get('/logout', fn() => redirect()->route('user.top'));
```

**チェックポイント**

- ログアウト以外にも、POST/DELETE専用のルートにGETで直アクセスしたときのふるまいを確認する
- カスタムエラービュー（`resources/views/errors/405.blade.php`）を用意してアプリ全体の405エラーを統一的に処理する方法もある

---

#### 不要なルートを残す・スコープ外のルートを先行実装

**間違い方**

実装①のPRに実装②③で必要なルートを先に書いてしまっている。

**修正案**

各実装のPRには、その実装スコープ分のルートのみを含める。

---

#### ルート名（name）が不自然

**間違い方**

```php
Route::get('/admin', [AdminController::class, 'index'])->name('index');
// NG: name が短すぎて他ルートと区別できない
```

**修正案**

```php
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
```

prefix + グルーピングを使うとルート名を一括で付与できる：

```php
Route::prefix('admin')->name('admin.')->middleware('auth', 'admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::resources([
        'products'      => ProductController::class,
        'notifications' => NotificationController::class,
    ]);
});
```

---

### マイグレーション・DB

#### マイグレーションファイルの実行順序エラー

**間違い方**

```
2025_08_10_create_products_table.php   ← products は categories を参照する外部キーを持つ
2025_08_11_create_categories_table.php ← categories が後から作られるためエラー
```

外部キー参照先テーブルが参照元より後に作られるとマイグレーションエラーになる。

**修正案**

ファイル名のタイムスタンプで依存関係の順序を制御する。参照先（categories）を参照元（products）より前に作成する。

---

#### マイグレーションに不要な `Schema::hasTable` チェックを入れる

**間違い方**

```php
// NG: マイグレーションの実行順序で自明なので不要
if (!Schema::hasTable('products')) {
    Schema::create('products', function (Blueprint $table) {
        // ...
    });
}
```

**修正案**

チェックは不要。`migrate:fresh` で全テーブルを作り直せば常にクリーンな状態から始まる。

---

#### 同一PR内で同テーブルへの変更マイグレーションを分割する

**間違い方**

```
2025_08_10_create_notifications_table.php
2025_08_11_add_soft_deletes_to_notifications_table.php  ← 同一PR内で追加
```

**修正案**

同一PRの作業中に変更が必要になった場合は、元のマイグレーションファイルを直接修正する（本番リリース前であれば問題ない）。

---

#### 論理削除を自前フラグで実装

**間違い方**

```php
// NG: 独自の delete カラムでフラグ管理
$table->tinyInteger('delete')->default(0);
```

**修正案**

LaravelのSoftDeletesを使う：

```php
// マイグレーション
$table->softDeletes();  // deleted_at カラムを追加

// モデル
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
}
```

---

#### 商品削除時に画像ファイルを物理削除する

**間違い方**

```php
// NG: 商品削除時に画像ファイルも削除
Storage::delete($product->image_path);
$product->delete();
```

誤削除した商品を復元したとき、画像が失われて使い物にならなくなる。

**修正案**

通常の削除処理では画像ファイルを削除しない。
不要になった画像ファイルの削除は、定期バッチなど別途の仕組みで行う。

---

### コントローラー・設計

#### FormRequestを作成したのにコントローラーの引数を差し替えていない

**間違い方**

```php
// FormRequest ファイルは作ったが、コントローラーの引数が変わっていない
public function store(Request $request)   // NG: StoreProductRequest にすべき
{
    // バリデーションが一切効いていない
}
```

**修正案**

```php
use App\Http\Requests\StoreProductRequest;

public function store(StoreProductRequest $request)
{
    $data = $request->validated();
}
```

---

#### 管理者チェックを各アクションに直書き

**間違い方**

```php
// NG: コントローラーの各メソッドで毎回チェック
public function index()
{
    if (Auth::user()->role !== User::ROLE_ADMIN) {
        abort(403);
    }
    // ...
}
```

**修正案**

ルートグループにミドルウェアを一括適用する：

```php
// routes/web.php
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // このグループ内は全て管理者チェック済み
});
```

---

#### 同じクエリを同一メソッド内で複数回発行する

**間違い方**

```php
// NG: 同じクエリが何度も走る
$products = Product::all();
$categories = Category::all();
// ...
$products = Product::all(); // また全件取得
```

**修正案**

```php
// 一度変数に入れて使い回す
$products   = Product::with('category')->get();
$categories = Category::all();
```

---

#### APIレスポンスで不要な値を返す

**間違い方**

```php
// NG: お気に入りAPIで不要な product_id や favorited を返している
return response()->json([
    'success'    => true,
    'product_id' => $productId,    // URL に既にある
    'favorited'  => true,
]);
```

**修正案**

```php
// 成功/失敗のステータスのみ返せば十分
return response()->json(['success' => true]);
// またはHTTPステータスコードのみ
return response()->noContent();
```

---

#### お気に入りの detach で全削除バグ

**間違い方**

store の返り値に `product_id` が含まれていないため、JS側で `dataset.productId` が `undefined` になり、`detach()` の引数なしで全削除が発生する。

```javascript
// NG: product_id が undefined の場合に全削除が起きる
const productId = btn.dataset.productId;
await fetch(`/favorites/${productId}`, { method: 'DELETE' });
```

**修正案**

PHP側: store レスポンスに `product_id` を含める、またはJS側が URLパラメータから product_id を取得する。
JS側: `product_id` が取得できない場合は処理を中断するガード処理を入れる。

---

### フロントエンド・CSS

#### CSSファイルの置き場所が混在

**間違い方**

```
public/css/login.css
resources/css/app.css   ← 両方に存在
```

**修正案**

`public/css/` 配下に統一する（`asset()` ヘルパーで参照できる方）か、`resources/css/` 配下に統一して `vite()` / `mix()` でコンパイルするかどちらかに揃える。プロジェクトの既存の方針に合わせること。

---

#### 修正コミットで別機能がデグレする

**間違い方**

レビュー指摘の修正中に、CSSファイルのパスを変更したことで別画面のスタイルが崩れる。

**修正案**

修正後は必ず全画面の動作確認を行う。CSS等の共通ファイルを変更した場合は特に注意。

---

#### お知らせ本文の改行が反映されない

**間違い方**

```blade
{{-- NG: 改行コードがHTMLに反映されない --}}
{{ $notification->content }}
```

**修正案**

```blade
{!! nl2br(e($notification->content)) !!}
```

または CSS で対応：

```css
.notification-content {
    white-space: pre-wrap;
}
```

---

#### HTMLに `<!DOCTYPE html>` 宣言・`lang` 属性がない

**間違い方**

```html
<html>
<head>
```

**修正案**

```html
<!DOCTYPE html>
<html lang="ja">
<head>
```

---

#### ヘッダーをBladeの `@include` で共通化していない

**間違い方**

同じヘッダーのHTMLが複数のBladeファイルにコピペされている。

**修正案**

```blade
{{-- resources/views/components/header.blade.php を作成 --}}

{{-- 各ページで呼び出す --}}
@include('components.header')
```

修正が1箇所で済むようになり保守性が上がる。

---

### Laravelの機能活用不足

#### Eloquentの `$casts` を活用せず毎回 `Carbon::parse()` を呼ぶ

**間違い方**

```blade
{{-- NG: Bladeで毎回パース --}}
{{ \Carbon\Carbon::parse($notice->start_at)->format('Y/m/d') }}
```

**修正案**

```php
// app/Models/Notification.php
protected $casts = [
    'start_at' => 'datetime',
    'end_at'   => 'datetime',
];
```

```blade
{{ $notice->start_at->format('Y/m/d') }}
```

---

#### 役割判定ロジックをBladeに直書き（Gate未使用）

**間違い方**

```blade
{{-- NG: 判定ロジックがBladeに散在 --}}
@if(Auth::user()->role === User::ROLE_ADMIN)
    <a href="/admin">管理画面</a>
@endif
```

**修正案**

`AuthServiceProvider` に Gate を定義：

```php
Gate::define('admin', fn(User $user) => $user->role === User::ROLE_ADMIN);
```

```blade
@can('admin')
    <a href="/admin">管理画面</a>
@endcan
```

---

#### お気に入り登録の toggle メソッド未活用

**間違い方**

```php
// NG: 登録・削除を自前で判定
if ($user->favorites()->where('product_id', $productId)->exists()) {
    $user->favorites()->detach($productId);
} else {
    $user->favorites()->attach($productId);
}
```

**修正案**

```php
$user->favorites()->toggle($productId);
```

---

#### お知らせ表示期間の判定ミス

**間違い方**

```php
// NG: 開始日=終了日のケースで当日表示されない
->where('start_at', '<', $now)
->where('end_at', '>', $now)

// NG: 時刻まで比較してしまい、終了日当日の0時0分以降に表示されない
->where('end_at', '>=', Carbon::now())
```

**修正案**

```php
$today = Carbon::now('Asia/Tokyo')->toDateString();

Notification::where('start_at', '<=', $today)
            ->where('end_at',   '>=', $today)
            ->get();
```

---

### Git・PR運用

#### ブランチ名に日本語・記号を使う

**間違い方**

```
submit/20250917/Y_Kawashima/Laravel①   ← 「①」が含まれる
```

一部ツールで文字化けやエラーの原因になる。

**修正案**

```
submit/20250917/Y_Kawashima/Laravel
```

英数字・ハイフン・アンダースコアのみを使う。

---

#### 同一PRに複数ワーク分の実装を混入させる

**間違い方**

実装①のPRに、実装②③で実装すべきファイル（商品管理、お気に入りなど）が含まれている。

**修正案**

各PRは該当ワーク（①/②/③）のスコープのみを含める。スコープ外のファイルは差分から除外する。

---

#### PRの概要にパス設計を記載しない

**間違い方**

`routes/web.php` の内容と意図が説明されておらず、レビュアーがルーティング設計の妥当性を判断できない。

**修正案**

PRの概要（Description）に実装したパス設計を記載する：

```
## パス設計
- GET  /           → UserController@index  (ユーザートップ)
- GET  /login      → AuthController@show   (ログイン画面)
- POST /login      → AuthController@store  (ログイン処理)
- POST /logout     → AuthController@destroy (ログアウト)
```

---

#### 動作確認資料をファイル添付で提出

**間違い方**

スクリーンショットや Excel ファイルをPRに添付している。

**修正案**

Googleスプレッドシートで動作確認シートを作成し、「リンクを知っている全員が閲覧可能」に設定したうえでURLをPRの概要に記載する。

---

#### 関係ないワークのファイル差分を含める

**間違い方**

LaravelのPRにPHPワークやMySQLワークのファイルが差分として含まれている。

**修正案**

PRを作成する前に `git diff` で差分を確認し、スコープ外のファイルが含まれていないかチェックする。

---

### コード品質全般

#### `use` を宣言したのにフルパスで直書きする

**間違い方**

```php
use App\Http\Controllers\Admin\ProductController;

// NG: use しているのにフルパスで書いている
Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index']);
```

**修正案**

```php
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

Route::get('/', [AdminController::class, 'index']);
```

---

#### デバッグコードを残したままコミット

**間違い方**

```php
// NG: コントローラーに dd() や var_dump() が残っている
dd($request->all());
```

```javascript
// NG: JS に console.log が残っている
console.log('favorite response:', response);
```

**修正案**

コミット前にデバッグコードを全削除する。コードに `dd(` `var_dump(` `console.log(` を検索して確認する。

---

#### 変数名が意味を持たない

**間違い方**

```php
// NG: data, data2, data3 では何が入っているかわからない
$data  = Product::all();
$data2 = Category::all();
$data3 = Notification::all();
```

**修正案**

```php
$products      = Product::all();
$categories    = Category::all();
$notifications = Notification::all();
```

複数のデータを扱う変数は複数形、foreachのvalueは単数形にする：

```php
foreach ($products as $product) { ... }
```

---

#### コミットが機能単位でなく大きすぎる

**間違い方**

全機能の実装を1つのコミットにまとめている。

**修正案**

機能単位でコミットを分割する：

```
feat: ユーザー登録フォームの実装
feat: ログイン/ログアウト機能の実装
feat: 管理者ミドルウェアの追加
```

---

#### URLを絶対パスでハードコーディング

**間違い方**

```html
<!-- NG: ローカル環境の URL を直書き -->
<a href="http://localhost:8081/login">ログイン</a>
<!-- NG: Code Strategy (「見本サイト」のURL) -->
<link rel="stylesheet" href="https://work.code-strategy.app/CSS/laravel/registration.css">
```

**修正案**

```blade
<a href="{{ route('login') }}">ログイン</a>
{{-- または --}}
<a href="{{ url('/login') }}">ログイン</a>
```

---

#### 価格表示に不要な単位を付ける・カンマ区切りがない

**間違い方**

```blade
{{ $product->price }}円   ← 管理画面では単位「円」は不要なケースがある
{{ $product->price }}     ← カンマ区切りなし（例: 1000000）
```

**修正案**

```blade
{{ number_format($product->taxed_price) }}  ← カンマ区切り（例: 1,000,000）
```

---
