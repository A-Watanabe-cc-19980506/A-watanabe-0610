# Code Strategy Work - Web 開発学習カリキュラム

## 概要

このリポジトリは、Web 開発の基礎から実践的なアプリケーション開発まで段階的に学習できるカリキュラムです。HTML、CSS、JavaScript、PHP、MySQL、Laravel の技術を順次習得し、実際の開発フローを体験できます。

## 学習フロー

```
1. HTML基礎     → 基本的なマークアップ
2. CSS基礎      → スタイリングとレイアウト
3. JavaScript基礎 → インタラクティブな機能
4. PHP基礎      → サーバーサイド処理
5. MySQL基礎    → データベース操作
6. Laravel基礎  → フレームワーク開発
```

## リポジトリ構造

```
code-strategy-work/
├── README.md                       # このファイル
├── curriculum.md                   # 詳細なカリキュラム仕様
├── docs/                          # 各技術の学習仕様書・ガイド
│   ├── HTML/
│   ├── CSS/
│   ├── JavaScript/
│   ├── PHP/
│   ├── MySQL/
│   └── Laravel/
├── public/                        # Webルート
│   ├── index.html                 # HTML単元のメインページ
│   ├── styling/                   # CSS単元用ディレクトリ
│   ├── contact/                   # 問い合わせ機能（段階的に拡張）
│   ├── styles/                    # CSS ファイル
│   ├── scripts/                   # JavaScript ファイル
│   ├── images/                    # 画像ファイル
│   ├── assets/                    # 共通アセット
│   ├── config/                    # 設定ファイル
│   └── .htaccess                  # URL rewrite設定
├── database/                      # MySQL関連
│   ├── migrations/
│   ├── seeds/
│   └── init.sql                   # 初期データ作成スクリプト
├── docker/                        # 開発環境（PHP/MySQL単元で使用）
│   ├── php/
│   ├── mysql/
│   └── nginx/
├── laravel-app/                   # Laravel専用ディレクトリ
└── .gitignore
```

## 現在の進行状況

### 🎯 現在の学習段階: HTML 基礎

- ✅ リポジトリ構造設定完了
- 🔄 HTML 基本構造の学習中
- ⏳ CSS 学習準備中

## 開始方法

### Phase 1: HTML 基礎学習

1. ブラウザで `public/index.html` を開く

   ```bash
   # ファイルを直接開く
   open public/index.html

   # または Live Server等を使用
   # VS Code: public/index.html を右クリック → "Open with Live Server"
   ```

2. HTML の基本構造を学習
   - セマンティック HTML
   - フォーム要素
   - テーブル構造
   - リスト要素

### Phase 2 以降: 段階的な機能拡張

各フェーズでは、以下の Git ワークフローを実践します：

```bash
# 新機能ブランチ作成
git checkout -b feature/[unit-name]

# 作業後のコミット
git add .
git commit -m "Add [unit-name] functionality"

# メインブランチへのマージ
git checkout main
git merge feature/[unit-name]

# バージョンタグ付け
git tag v[version]-[unit-name]
```

## 技術要件

### HTML/CSS/JavaScript 単元

- モダンブラウザ（Chrome、Firefox、Safari、Edge）
- テキストエディタ（VS Code 推奨）
- Live Server 等のローカルサーバー（任意）

### PHP/MySQL 単元以降

- Docker Desktop
- Git
- テキストエディタ（VS Code 推奨）

## 学習目標

### 技術スキル

- フロントエンド: HTML5、CSS3、JavaScript（ES6+）
- バックエンド: PHP 8.x、MySQL 8.0
- フレームワーク: Laravel 10.x
- ツール: Git、Docker、Composer

### 開発スキル

- レスポンシブデザイン
- セマンティックマークアップ
- RESTful API 設計
- MVC アーキテクチャ
- データベース設計
- セキュリティ基礎

### 実践スキル

- Git によるバージョン管理
- ブランチ戦略
- コードレビュー
- Docker 環境構築
- デバッグ技法

## サポート

### ドキュメント

- [HTML 学習ガイド](docs/HTML/)
- [CSS 学習ガイド](docs/CSS/)
- [JavaScript 学習ガイド](docs/JavaScript/)
- [PHP 学習ガイド](docs/PHP/)
- [MySQL 学習ガイド](docs/MySQL/)
- [Laravel 学習ガイド](docs/Laravel/)

### 課題・演習

各単元では実践的な課題を通じて学習を進めます：

- HTML: セマンティックなページ構造の作成
- CSS: レスポンシブデザインの実装
- JavaScript: フォームバリデーションの作成
- PHP: 動的な Web ページの作成
- MySQL: データベースを使った機能実装
- Laravel: 本格的な Web アプリケーション開発

## ライセンス

MIT License

## 更新履歴

- 2024-12-XX: カリキュラム初期構造作成
- 2024-12-XX: HTML 基礎学習環境準備完了

---

**次のステップ**: `public/index.html` を開いて、HTML 基礎学習を開始してください！
