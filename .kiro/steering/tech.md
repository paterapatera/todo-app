# Technology Stack

## Architecture

**Full-Stack SPA with Server-Side Rendering (SSR)**
- Laravel 12（バックエンドAPI + ルーティング）
- Inertia.js（SPA体験を提供するブリッジ）
- React 19（フロントエンドUI）
- TypeScript（型安全性）
- Vite（ビルドツール）

## Core Technologies

- **Backend Language**: PHP 8.2+
- **Backend Framework**: Laravel 12
- **Frontend Language**: TypeScript 5.7+
- **Frontend Framework**: React 19.2
- **SPA Bridge**: Inertia.js 2.0
- **Authentication**: Laravel Fortify 1.30
- **Styling**: Tailwind CSS 4.0
- **Build Tool**: Vite 7.0

## Key Libraries

### Backend
- **Laravel Fortify**: 認証機能（登録、ログイン、2FA）
- **Laravel Wayfinder**: ルーティングヘルパー
- **Laravel Pail**: ログ監視
- **Laravel Nano IDs**: 主キーとしてnanoidを使用（`cbenjafield/laravel-nano-ids`）
- **Nanoid PHP**: nanoid生成ライブラリ（`hidehalo/nanoid-php`）

### Frontend
- **@inertiajs/react**: Inertia.js Reactアダプター
- **@radix-ui/react-***: アクセシブルなUIプリミティブ
- **@headlessui/react**: ヘッドレスUIコンポーネント
- **lucide-react**: アイコンライブラリ
- **class-variance-authority**: バリアント管理
- **tailwind-merge**: Tailwindクラスマージ

### Development
- **Pest**: PHPテストフレームワーク
- **Playwright**: E2Eテストフレームワーク
- **Larastan (PHPStan)**: PHP静的解析ツール（Laravel拡張）
- **ESLint**: JavaScript/TypeScriptリント
- **Prettier**: コードフォーマッター
- **TypeScript ESLint**: TypeScriptリント

## Development Standards

### Type Safety
- **PHP**: Larastan (PHPStan Level 10) - 最高レベルの静的解析
- **TypeScript**: strict mode有効
- `noImplicitAny`有効
- 型定義は`resources/js/types/`に配置

### Code Quality
- **PHP**: Larastan (PHPStan Level 10) - `phpstan.neon.dist`で設定、`app/`ディレクトリを解析
- **TypeScript**: ESLint - React推奨設定 + TypeScript推奨設定
- Prettier: 自動フォーマット（`prettier-plugin-organize-imports`、`prettier-plugin-tailwindcss`）
- React Compiler: Babelプラグインで有効化

### Testing
- Pest（PHP）: バックエンドテスト
- Playwright: E2Eテスト（ブラウザ自動化）
- テストファイルは`tests/`ディレクトリ（Pest）、`e2e/`ディレクトリ（Playwright）

## Development Environment

### Environment Setup

このプロジェクトは**devcontainer**を使用しています（`.devcontainer/devcontainer.json`）。devcontainer内では、すでにコンテナ内で実行されているため、**Sailを使う必要はありません**。直接コマンドを実行してください。

**重要**: devcontainer環境では、`vendor/bin/sail`ではなく、直接コマンドを実行します。

### Required Tools
- PHP 8.2+
- Composer
- Node.js（npm）
- Docker & Docker Compose（devcontainer使用時）

### Common Commands

#### devcontainer環境（推奨）
```bash
# 開発サーバー起動
composer dev

# SSR開発サーバー起動
composer dev:ssr

# Artisanコマンド（Sail不要）
php artisan migrate
php artisan test
php artisan key:generate

# NPMコマンド（Sail不要）
npm run build
npm run dev
npm run format
npm run types

# テスト
php artisan test

# コードフォーマット
npm run format

# 型チェック
npm run types

# PHP静的解析
vendor/bin/phpstan analyse
```

#### 通常のDocker環境（Sail使用）
```bash
# 開発サーバー起動（Sail使用）
vendor/bin/sail composer dev

# Artisanコマンド
vendor/bin/sail artisan migrate
vendor/bin/sail artisan test

# NPMコマンド
vendor/bin/sail npm run build
vendor/bin/sail npm run dev
```

**判断基準**: `.devcontainer/devcontainer.json`が存在する場合は、devcontainer環境として直接コマンドを実行。存在しない場合は、Sailを使用。

## Key Technical Decisions

1. **Inertia.js採用**: 従来のSPAとMPAのハイブリッドアプローチ。ページベースのルーティングでSEOとSPA体験を両立
2. **React 19**: 最新のReact機能（React Compiler）を活用
3. **Tailwind CSS 4.0**: 最新のTailwind CSSでモダンなスタイリング
4. **TypeScript strict**: 型安全性を最大化
5. **PHPStan Level 10**: PHP側も最高レベルの静的解析で型安全性を確保
6. **SSR対応**: `resources/js/ssr.tsx`でサーバーサイドレンダリングをサポート
7. **Wayfinder統合**: Laravelルートとフロントエンドルーティングの統合
8. **Nanoid主キー**: 一部のテーブルで主キーにnanoid（21文字の文字列）を使用。URL-safeで推測困難なIDを生成

---
_updated_at: 2025-01-27_
_Document standards and patterns, not every dependency_

