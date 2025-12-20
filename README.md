# Laravel React Starter Kit

Laravel 12とReact 19を使用したモダンなWebアプリケーションのスターターキットです。Inertia.jsを使用してSPA体験を提供し、Tailwind CSS v4でスタイリングされています。

## 技術スタック

### バックエンド
- **Laravel 12** - PHP フレームワーク
- **PHP 8.2+** - プログラミング言語
- **Laravel Fortify** - 認証機能
- **Laravel Wayfinder** - ルート生成と型安全性

### フロントエンド
- **React 19** - UIライブラリ
- **Inertia.js v2** - SPA体験を提供
- **TypeScript** - 型安全性
- **Tailwind CSS v4** - ユーティリティファーストCSS
- **Radix UI** - アクセシブルなUIコンポーネント
- **Vite** - ビルドツール

### 開発ツール
- **Laravel Sail** - Docker開発環境
- **Pest 4** - テストフレームワーク
- **Playwright** - E2Eテスト
- **Laravel Pint** - コードフォーマッター
- **ESLint & Prettier** - コード品質ツール

## 前提条件

- Docker Desktop または Docker Engine
- Git

## セットアップ

### 1. リポジトリのクローン

```bash
git clone <repository-url>
cd <project-directory>
```

### 2. 環境変数の設定

`.env.example`をコピーして`.env`ファイルを作成します：

```bash
cp .env.example .env
```

必要に応じて`.env`ファイルを編集してください。

### 3. 依存関係のインストール

Sailを使用してコンテナを起動し、依存関係をインストールします：

```bash
# Composerパッケージのインストール
vendor/bin/sail composer install

# NPMパッケージのインストール
vendor/bin/sail npm install
```

### 4. アプリケーションキーの生成

```bash
vendor/bin/sail artisan key:generate
```

### 5. データベースのマイグレーション

```bash
vendor/bin/sail artisan migrate
```

### 6. フロントエンドアセットのビルド

```bash
vendor/bin/sail npm run build
```

## 開発環境の起動

### Sailを使用した起動

```bash
# コンテナの起動
vendor/bin/sail up -d

# ブラウザでアプリケーションを開く
vendor/bin/sail open
```

### 開発モードでの実行

開発モードでは、PHPサーバー、キュー、ログ、Viteが同時に起動します：

```bash
vendor/bin/sail composer run dev
```

SSR（Server-Side Rendering）を使用する場合：

```bash
vendor/bin/sail composer run dev:ssr
```

### 個別のコマンド

```bash
# PHPサーバーの起動
vendor/bin/sail artisan serve

# Vite開発サーバーの起動
vendor/bin/sail npm run dev

# キューワーカーの起動
vendor/bin/sail artisan queue:work
```

## コマンドリファレンス

### Artisanコマンド

```bash
# マイグレーションの実行
vendor/bin/sail artisan migrate

# マイグレーションのロールバック
vendor/bin/sail artisan migrate:rollback

# データベースのリフレッシュ
vendor/bin/sail artisan migrate:fresh

# シーダーの実行
vendor/bin/sail artisan db:seed

# キャッシュのクリア
vendor/bin/sail artisan cache:clear
vendor/bin/sail artisan config:clear
vendor/bin/sail artisan route:clear
vendor/bin/sail artisan view:clear

# Wayfinderの生成（ルート変更後）
vendor/bin/sail artisan wayfinder:generate
```

### NPMコマンド

```bash
# 開発サーバーの起動
vendor/bin/sail npm run dev

# プロダクションビルド
vendor/bin/sail npm run build

# SSRビルド
vendor/bin/sail npm run build:ssr

# コードフォーマット
vendor/bin/sail npm run format

# リンターの実行
vendor/bin/sail npm run lint

# 型チェック
vendor/bin/sail npm run types
```

### コードフォーマット

```bash
# Laravel Pint（PHPコードフォーマッター）
vendor/bin/sail bin pint --dirty
```

## テスト

### Pestテストの実行

```bash
# すべてのテストを実行
vendor/bin/sail artisan test

# 特定のテストファイルを実行
vendor/bin/sail artisan test tests/Feature/ExampleTest.php

# フィルターを使用してテストを実行
vendor/bin/sail artisan test --filter=testName
```

### E2Eテスト（Playwright）

```bash
# Playwrightテストの実行
vendor/bin/sail npm exec playwright test

# UIモードでテストを実行
vendor/bin/sail npm exec playwright test --ui

# 特定のテストファイルを実行
vendor/bin/sail npm exec playwright test e2e/todos-create.spec.ts
```

## プロジェクト構造

```
app/
├── Application/        # アプリケーション層（ユースケース）
├── Domain/            # ドメイン層（ビジネスロジック）
├── Infrastructure/    # インフラストラクチャ層（実装）
├── Presentation/      # プレゼンテーション層（コントローラー）
└── Models/            # Eloquentモデル

resources/
├── js/
│   ├── components/    # Reactコンポーネント
│   ├── layouts/       # レイアウトコンポーネント
│   ├── pages/         # Inertiaページコンポーネント
│   └── routes/        # Wayfinder生成ルート

routes/
├── web.php           # Webルート
└── settings.php      # 設定ルート

tests/
├── Feature/          # 機能テスト
└── Unit/             # ユニットテスト

e2e/                  # E2Eテスト（Playwright）
```

## 認証機能

このアプリケーションはLaravel Fortifyを使用して認証機能を提供しています：

- ユーザー登録
- ログイン/ログアウト
- パスワードリセット
- メール認証
- 二要素認証（2FA）
- パスワード確認

## 主要機能

- ✅ Todo管理機能
- 🔐 認証・認可システム
- 📱 レスポンシブデザイン
- 🌙 ダークモード対応
- 🎨 モダンなUIコンポーネント

## トラブルシューティング

### Viteマニフェストエラー

フロントエンドの変更が反映されない場合：

```bash
vendor/bin/sail npm run build
# または
vendor/bin/sail npm run dev
```

### データベース接続エラー

`.env`ファイルのデータベース設定を確認してください：

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### コンテナの再起動

問題が発生した場合、コンテナを再起動してください：

```bash
vendor/bin/sail down
vendor/bin/sail up -d
```

## ライセンス

MIT License

## 参考リンク

- [Laravel公式ドキュメント](https://laravel.com/docs)
- [Inertia.js公式ドキュメント](https://inertiajs.com)
- [React公式ドキュメント](https://react.dev)
- [Tailwind CSS公式ドキュメント](https://tailwindcss.com/docs)
