---
last_pr: 1231
---
# Laravel レビュー指摘事例集

Laravel学習者のPRに対して講師が行った指摘を分析・分類したものです。
自動レビューの判定基準として活用してください。

---

## 頻出指摘（Fat-Head）

---

### 外部キーの型不一致

#### 修正案

```php
// database/migrations/****_create_users_table.php
$table->id();  // increments('id') から変更

// database/migrations/****_create_favorites_table.php
$table->unsignedBigInteger('user_id');
$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
```

#### チェックポイント

- `increments(` を含むマイグレーションファイルが存在する場合は要注意（`increments()` は UNSIGNED INT、`id()` は UNSIGNED BIGINT を生成するため、外部キー側の型と一致しているか確認する）
- `php artisan migrate:fresh` を実行してエラーがないか確認を促す

---

### 長テキストの省略表示漏れ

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

### バリデーションに FormRequest を使っていない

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

### バリデーションエラーメッセージが英語のまま

#### 修正案

FormRequest の `messages()` メソッドで日本語メッセージを定義する（上記参照）。

または `resources/lang/ja/validation.php` を作成して全体を日本語化する方法もある。その場合、`resources/lang/en/validation.php` は元の英語内容のまま残し、`ja` ディレクトリを新規作成すること（既存の `en` ファイルを書き換えるのは誤り）。

#### チェックポイント

- `messages()` メソッドが `FormRequest` に定義されているか
- `after_or_equal` `regex` など追加したルールのメッセージ定義漏れが多い
- FormRequest全ファイルを確認する

---

### バリデーションエラーの表示位置・表示方法の誤り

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

### 確認画面のセキュリティ不備（hiddenフィールド経由の入力送信）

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

### お気に入りボタンの二度押し防止未実装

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

### 税込み価格の表示漏れ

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

### DatabaseSeeder未設定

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

### ログアウト処理の不完全

#### 修正案

```php
Auth::logout();
$request->session()->invalidate();      // セッションデータを破棄
$request->session()->regenerateToken(); // CSRFトークンを再生成
return redirect('/login');
```

`invalidate()` の呼び出しで `regenerateToken()` も内部的に実行されるため、実質的には `invalidate()` のみでも問題ない。

#### チェックポイント

- `Auth::logout()` の直後に `$request->session()->invalidate()` が呼ばれているか
- `invalidate()` がない場合、セッション固定攻撃のリスクがある旨を指摘する

---

## まれな指摘（Long-Tail）

---

### ファイル・命名規則

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| コントローラーのフォルダ/ファイル名が小文字 | `controllers/admin/`、`loginController.php` | パスカルケースに統一（`Admin/`、`LoginController.php`） | Windows では通るが Linux/macOS で失敗 |
| Blade の view パスで大文字小文字を誤る | `view('auth.` でディレクトリが `Auth/` の場合など | `view()` のパスをディレクトリ名と一致させる | - |
| Blade ファイル名が規約と合わない・機能間で不統一 | `Details.blade.php`（大文字始まり）、`add.blade.php`（`create` と混在） | `index/create/show/edit/update/destroy` に統一。同一機能内でも名前を揃える | - |
| コントローラーのメソッド名が Laravel 慣習と乖離 | `showLogin()`、`showForm()` | ResourceController 命名に統一（`index/create/store/show/edit/update/destroy`） | - |

---

### ルーティング設計

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| ルーティングにビジネスロジックを直書き | `routes/web.php` 内の `if (Auth::check())` 等 | 条件分岐はコントローラーまたはミドルウェアに移す | - |
| 副作用のある操作に GET メソッドを使う | `Route::get.*delete` | `Route::delete()` に変更、フォームで `@method('DELETE')` | - |
| POST 専用ルートに GET でアクセスするとエラー画面が出る | `Route::post('/logout')` のみ定義 | GET ルートを定義してリダイレクト、またはカスタム `errors/405.blade.php` を用意 | フレームワーク素のエラー画面はセキュリティ上も NG |
| ルート名（name）が短すぎて衝突する | `.name('index')` のみ | `admin.index` 形式に。prefix グループで `name('admin.')` を一括付与できる | - |

#### 不要なルートを残す・スコープ外のルートを先行実装

**間違い方**

実装①のPRに実装②③で必要なルートを先に書いてしまっている。

**修正案:** 各実装のPRには、その実装スコープ分のルートのみを含める。

---

### マイグレーション・DB

| パターン | 検出キー | 修正方向 | 備考 |
|--|--|--|--|
| マイグレーションファイルの実行順序エラー | 外部キー参照先テーブルのタイムスタンプが参照元より後 | 依存先（例: categories）のタイムスタンプを先にする | - |
| 不要な `Schema::hasTable` チェック | `Schema::hasTable(` | 削除。`migrate:fresh` でクリーンな状態から始まる | - |
| 同一 PR 内で同テーブルへの変更マイグレーションを分割する | 同 PR 内に `create_*_table` と `add_*_to_*_table` が共存 | 本番リリース前であれば元のマイグレーションファイルを直接修正 | - |
| 論理削除を自前フラグで実装 | `tinyInteger('delete')`、`is_deleted` カラム | `$table->softDeletes()` + モデルに `use SoftDeletes` | - |
| 商品削除時に画像ファイルを物理削除する | `Storage::delete(` の直後に `$model->delete()` | 通常削除では画像を削除しない。不要ファイルの削除は別途バッチで | SoftDeletes 使用時に復元できなくなる |

---

### コントローラー・設計

| パターン | 検出キー | 修正方向 |
|--|--|--|
| FormRequest を作成したのにコントローラーの引数を差し替えていない | `StoreXxxRequest.php` が存在するのに引数が `Request $request` のまま | 引数を `StoreXxxRequest $request` に変更し `$request->validated()` で取得 |
| 管理者チェックを各アクションに直書き | コントローラーの各メソッド内に `if (Auth::user()->role !== ...)` | ルートグループに `middleware(['auth', 'admin'])` を一括適用 |
| 同じクエリを同一メソッド内で複数回発行する | 同一メソッド内に同一モデルの `::all()` 等が複数回 | 一度変数に入れて使い回す |
| API レスポンスで不要な値を返す | URL に既にある `product_id` 等をレスポンスに含む | 成功ステータスのみ返す（`['success' => true]` または `response()->noContent()`） |
| ログイン失敗時のメッセージがメールアドレス/パスワードのどちらが誤りか推測可能 | Blade で `@error('email')`・`@error('password')` をそれぞれ表示 | コントローラー側で「メールアドレスかパスワードが間違っています」と一括メッセージを返し、どちらが誤りか特定できないようにする |

#### お気に入りの detach で全削除バグ

**間違い方**

`store` の返り値に `product_id` が含まれていないため、JS 側で `btn.dataset.productId` が `undefined` になり、`detach()` が引数なしで実行されると全件削除が発生する。

```javascript
// NG: product_id が undefined の場合に全削除が起きる
const productId = btn.dataset.productId;
await fetch(`/favorites/${productId}`, { method: 'DELETE' });
```

**修正案:**
- PHP 側: `store` レスポンスに `product_id` を含める、またはJS側がURLパラメータから取得する
- JS 側: `product_id` が取得できない場合は処理を中断するガード処理を入れる

---

### フロントエンド・CSS

| パターン | 検出キー | 修正方向 |
|--|--|--|
| CSS ファイルの置き場所が混在 | `public/css/` と `resources/css/` の両方に CSS が存在 | どちらか一方に統一。`public/css/` なら `asset()`、`resources/css/` なら `vite()/mix()` |
| 修正コミットで別機能がデグレする | 共通 CSS ファイルのパス変更 | 共通ファイル変更後は全画面の動作確認を行う |
| お知らせ本文の改行が反映されない | `{{ $notification->content }}` | `{!! nl2br(e($notification->content)) !!}` または CSS で `white-space: pre-wrap` |
| `<!DOCTYPE html>` 宣言・`lang` 属性がない | `<html>` のみ、`lang="ja"` なし | `<!DOCTYPE html><html lang="ja">` に修正 |
| ヘッダーを `@include` で共通化していない | 同じヘッダー HTML が複数 Blade ファイルに存在 | `components/header.blade.php` を作成して `@include('components.header')` |
| `@csrf` と手動 `_token` フィールドが重複している | `@csrf` ディレクティブと `<input type="hidden" name="_token">` が同一フォームに共存 | `@csrf` のみ残し、手動の `_token` フィールドを削除 |
| フォームの `autocomplete` が有効なまま | ログイン・登録フォームにブラウザの自動補完が残る | `<form autocomplete="off">` を追加 |

---

### Laravelの機能活用不足

| パターン | 検出キー | 修正方向 |
|--|--|--|
| `$casts` を活用せず毎回 `Carbon::parse()` を呼ぶ | `Carbon::parse($model->xxx_at)` が Blade や Controller に直書き | モデルの `$casts` に `'xxx_at' => 'datetime'` を追加 |
| 役割判定ロジックを Blade に直書き（Gate 未使用） | `@if(Auth::user()->role === ...)` が Blade に散在 | `AuthServiceProvider` に `Gate::define()` を定義して `@can('admin')` で参照 |
| お気に入り toggle メソッド未活用 | `if ($user->favorites()->where(...)->exists())` で attach/detach を手動制御 | `$user->favorites()->toggle($productId)` |

#### お知らせ表示期間の判定ミス

**間違い方**

```php
// NG: 開始日=終了日のケースで当日表示されない
->where('start_at', '<', $now)
->where('end_at', '>', $now)

// NG: 時刻まで比較してしまい、終了日当日の0時0分以降に表示されない
->where('end_at', '>=', Carbon::now())
```

**修正案:**

```php
$today = Carbon::now('Asia/Tokyo')->toDateString();

Notification::where('start_at', '<=', $today)
            ->where('end_at',   '>=', $today)
            ->get();
```

---

### Git・PR運用

| パターン | 検出キー | 修正方向 |
|--|--|--|
| ブランチ名に日本語・記号を使う | `Laravel①` など全角文字・丸数字 | 英数字・ハイフン・アンダースコアのみ使用 |

#### 同一PRに複数ワーク分の実装を混入させる

**間違い方**

実装①のPRに、実装②③で実装すべきファイル（商品管理、お気に入りなど）が含まれている。

**修正案:** 各PRは該当ワーク（①/②/③）のスコープのみを含める。スコープ外のファイルは差分から除外する。

#### PRの概要にパス設計を記載しない

**間違い方**

`routes/web.php` の内容と意図が説明されておらず、レビュアーがルーティング設計の妥当性を判断できない。

**修正案:** PRの概要（Description）に実装したパス設計を記載する：

```
## パス設計
- GET  /           → UserController@index  (ユーザートップ)
- GET  /login      → AuthController@show   (ログイン画面)
- POST /login      → AuthController@store  (ログイン処理)
- POST /logout     → AuthController@destroy (ログアウト)
```

#### 動作確認資料をファイル添付で提出

**間違い方**

スクリーンショットや Excel ファイルをPRに添付している。

**修正案:** Googleスプレッドシートで動作確認シートを作成し、「リンクを知っている全員が閲覧可能」に設定したうえでURLをPRの概要に記載する。

#### 関係ないワークのファイル差分を含める

**間違い方**

LaravelのPRにPHPワークやMySQLワークのファイルが差分として含まれている。

**修正案:** PRを作成する前に `git diff` で差分を確認し、スコープ外のファイルが含まれていないかチェックする。

---

### コード品質全般

| パターン | 検出キー | 修正方向 |
|--|--|--|
| `use` を宣言したのにフルパスで直書きする | `use App\Http\...` があるのに同ファイル内でフルパス参照 | `use` 宣言のクラス名のみ使用 |
| デバッグコードを残したままコミット | `dd(`、`var_dump(`、`console.log(` | コミット前に全削除する |
| 変数名が意味を持たない | `$data`、`$data2`、`$data3` | 内容を表す名前（`$products`、`$categories`）、複数形/単数形を揃える |
| コミットが機能単位でなく大きすぎる | 全機能を1コミット | 機能単位でコミット分割 |
| URL を絶対パスでハードコーディング | `http://localhost:8081/`、`https://work.code-strategy.app/` | `route('xxx')` または `url('/path')` に変更 |

#### 価格表示に不要な単位を付ける・カンマ区切りがない

**間違い方**

```blade
{{ $product->price }}円   ← 管理画面では単位「円」は不要なケースがある
{{ $product->price }}     ← カンマ区切りなし（例: 1000000）
```

**修正案:**

```blade
{{ number_format($product->taxed_price) }}  ← カンマ区切り（例: 1,000,000）
```

---
