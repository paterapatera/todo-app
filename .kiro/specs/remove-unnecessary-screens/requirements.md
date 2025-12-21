# 不要な画面削除機能 - 要件定義

## 概要

TODO機能以外の不要な画面（Welcome、Dashboard、Settings）と認証機能を削除し、アプリケーションのUIを簡素化する。これにより、アプリケーションはTODO機能に特化したシンプルな構成となる。

## 背景・目的

現在のアプリケーションには、TODO機能以外に以下の画面と機能が存在している：
- Welcomeページ（認証前のランディングページ）
- Dashboardページ（認証後のダッシュボード）
- Settingsページ群（プロフィール、パスワード、外観、二要素認証）
- 認証機能（Laravel Fortifyによるログイン、登録、パスワードリセット、メール認証、二要素認証）

これらの画面と認証機能はTODOアプリケーションの本質的な機能ではないため、削除してUIを簡素化する。これにより、ユーザーは認証なしでTODO機能に直接アクセスでき、アプリケーションの保守性も向上する。

## 機能要件

### FR-1: Welcomeページの削除

**優先度**: 高

**説明**: ルートパス（`/`）で表示されるWelcomeページを削除する。

**詳細要件**:
- `routes/web.php`からWelcomeページのルート定義を削除する
- `resources/js/pages/welcome.tsx`ファイルを削除する
- Welcomeページへの参照を削除する（他のコンポーネントやリンクなど）

**受入基準**:
- ルートパス（`/`）にアクセスしてもWelcomeページが表示されない
- Welcomeページのコンポーネントファイルが存在しない
- Welcomeページへの参照がコードベースに存在しない

### FR-2: Dashboardページの削除

**優先度**: 高

**説明**: 認証後のダッシュボードページを削除する。

**詳細要件**:
- `routes/web.php`からDashboardページのルート定義を削除する
- `resources/js/pages/dashboard.tsx`ファイルを削除する
- サイドバーのナビゲーションからDashboardへのリンクを削除する
- Dashboardページへの参照を削除する（他のコンポーネントやリンクなど）

**受入基準**:
- `/dashboard`にアクセスしてもDashboardページが表示されない（404エラーまたはリダイレクト）
- Dashboardページのコンポーネントファイルが存在しない
- サイドバーにDashboardへのリンクが表示されない
- Dashboardページへの参照がコードベースに存在しない

### FR-3: Settingsページ群の削除

**優先度**: 高

**説明**: 設定関連のページ（プロフィール、パスワード、外観、二要素認証）を削除する。

**詳細要件**:
- `routes/settings.php`ファイルを削除する、または`routes/web.php`からSettingsルートの読み込みを削除する
- Settings関連のコントローラーを削除する：
  - `App\Http\Controllers\Settings\ProfileController`
  - `App\Http\Controllers\Settings\PasswordController`
  - `App\Http\Controllers\Settings\TwoFactorAuthenticationController`
- Settings関連のページコンポーネントを削除する：
  - `resources/js/pages/settings/profile.tsx`
  - `resources/js/pages/settings/password.tsx`
  - `resources/js/pages/settings/appearance.tsx`
  - `resources/js/pages/settings/two-factor.tsx`
- ナビゲーションやUIからSettingsへのリンクを削除する

**受入基準**:
- `/settings/*`のすべてのルートにアクセスしても設定ページが表示されない（404エラーまたはリダイレクト）
- Settings関連のコントローラーファイルが存在しない
- Settings関連のページコンポーネントファイルが存在しない
- SettingsへのリンクがUIに表示されない
- Settingsページへの参照がコードベースに存在しない

### FR-4: ナビゲーションの簡素化

**優先度**: 中

**説明**: サイドバーやヘッダーなどのナビゲーションから削除対象の画面へのリンクを削除する。

**詳細要件**:
- `resources/js/components/app-sidebar.tsx`からDashboardへのリンクを削除する
- 認証関連のナビゲーション要素（`NavUser`コンポーネントなど）を削除または更新する
- その他のナビゲーションコンポーネントから削除対象画面へのリンクを削除する
- ナビゲーションはTODO機能へのリンクのみを表示する

**受入基準**:
- サイドバーにDashboardやSettingsへのリンクが表示されない
- 認証関連のナビゲーション要素（ログイン/ログアウトボタンなど）が表示されない
- ナビゲーションはTODO機能に関連するリンクのみを表示する

### FR-5: ルートのリダイレクト処理

**優先度**: 中

**説明**: 削除されたページへのアクセスを適切に処理する。

**詳細要件**:
- 削除されたページへのアクセスは404エラーを返す、またはTODOページにリダイレクトする
- 認証が必要だったページ（Dashboard、Settings）へのアクセスは、認証状態に関係なく適切に処理する

**受入基準**:
- 削除されたページのルートにアクセスした場合、404エラーが返される、またはTODOページにリダイレクトされる
- エラーメッセージが適切に表示される

### FR-6: 認証機能の削除

**優先度**: 高

**説明**: Laravel Fortifyによる認証機能を完全に削除する。

**詳細要件**:
- `bootstrap/providers.php`から`FortifyServiceProvider`の登録を削除する
- `app/Providers/FortifyServiceProvider.php`ファイルを削除する
- `app/Actions/Fortify/`ディレクトリ内のすべてのファイルを削除する：
  - `CreateNewUser.php`
  - `ResetUserPassword.php`
  - `PasswordValidationRules.php`
- 認証関連のページコンポーネントを削除する：
  - `resources/js/pages/auth/login.tsx`
  - `resources/js/pages/auth/register.tsx`
  - `resources/js/pages/auth/forgot-password.tsx`
  - `resources/js/pages/auth/reset-password.tsx`
  - `resources/js/pages/auth/verify-email.tsx`
  - `resources/js/pages/auth/two-factor-challenge.tsx`
  - `resources/js/pages/auth/confirm-password.tsx`
- `routes/web.php`から認証ミドルウェア（`auth`、`verified`）の使用を削除する
- 認証関連のルート（Fortifyが自動生成するルート）への参照を削除する
- 認証状態を参照しているコンポーネント（例：`app-sidebar.tsx`の`NavUser`など）を更新または削除する
- `config/fortify.php`ファイルを削除する（または無効化する）

**受入基準**:
- 認証関連のプロバイダーファイルが存在しない
- 認証関連のアクションクラスが存在しない
- 認証関連のページコンポーネントが存在しない
- ルート定義に認証ミドルウェアが使用されていない
- 認証関連の設定ファイルが存在しない、または無効化されている
- 認証機能への参照がコードベースに存在しない

## 非機能要件

### NFR-1: コードの整合性

**説明**: 削除後もアプリケーションのコードベースは整合性が保たれる。

**受入基準**:
- 削除されたページやコントローラーへの参照がコードベースに残っていない
- 未使用のインポートや依存関係が存在しない
- リンターエラーや型エラーが発生しない

### NFR-2: テストの更新

**説明**: 削除された機能に関連するテストを削除または更新する。

**詳細要件**:
- 認証関連のテストファイルを削除する：
  - `tests/Feature/Auth/`ディレクトリ内のテストファイル
- 認証を前提とするテストを更新または削除する
- 認証ミドルウェアを使用しているテストを更新する

**受入基準**:
- 削除されたページやコントローラーに関連するテストが削除される、または適切に更新される
- 認証関連のテストが存在しない
- テストスイートが正常に実行できる

## データ要件

### DR-1: ユーザーテーブルの扱い

**説明**: 認証機能を削除するため、ユーザーテーブル（`users`）は不要となるが、データベーススキーマの変更は任意とする。

**詳細要件**:
- ユーザーテーブル（`users`）は削除してもよいが、必須ではない
- 既存のユーザーデータは保持しても削除してもよい
- マイグレーションのロールバックは考慮しない（本機能は削除のみを対象とする）

**受入基準**:
- アプリケーションがユーザーテーブルに依存していない
- 認証機能が動作しない状態である

## UI要件

### UI-1: 簡素化されたナビゲーション

**説明**: ナビゲーションはTODO機能に特化した構成となる。

**詳細要件**:
- サイドバーやヘッダーから不要なリンクが削除される
- TODO機能へのアクセスが容易になる

**受入基準**:
- ナビゲーションにTODO機能へのリンクのみが表示される
- ユーザーが迷わずTODO機能にアクセスできる

## API要件

### API-1: 認証関連エンドポイントの削除

**説明**: Fortifyが自動生成する認証関連のAPIエンドポイントを無効化または削除する。

**詳細要件**:
- ログインエンドポイント（`POST /login`）を無効化する
- 登録エンドポイント（`POST /register`）を無効化する
- パスワードリセット関連エンドポイントを無効化する
- メール認証関連エンドポイントを無効化する
- 二要素認証関連エンドポイントを無効化する
- Settings関連のAPIエンドポイントを削除する

**受入基準**:
- 認証関連のAPIエンドポイントにアクセスできない
- Settings関連のAPIエンドポイントにアクセスできない

## 技術的制約

### TC-1: フレームワーク・技術スタック

- バックエンド: Laravel 12
- フロントエンド: React (TypeScript) + Inertia.js
- ルーティング: Laravel Wayfinder

### TC-2: コーディング規約

- PHP: PSR-12準拠（Laravel Pint）
- TypeScript/React: ESLint設定に準拠
- 既存のコード規約に従う

## 制約事項・前提条件

- TODO機能（`/todos/create`）は削除しない
- 既存のTODO機能の動作に影響を与えない
- 認証なしでTODO機能にアクセスできる状態を維持する

## 除外事項

以下の機能は本フェーズでは実装しない:
- 新しい画面の追加
- TODO機能の拡張
- データベーススキーマの変更（ユーザーテーブルの削除は任意）
- 新しい認証システムの実装

## 関連する既存機能

- TODO作成ページ（`/todos/create`）- **保持する**
- 認証機能（Laravel Fortify）- **削除する**
- サイドバーナビゲーション（`resources/js/components/app-sidebar.tsx`）- **更新する**
- 認証関連のコンポーネント（`NavUser`など）- **削除または更新する**

## 用語定義

- **Welcomeページ**: ルートパス（`/`）で表示される認証前のランディングページ
- **Dashboardページ**: 認証後に表示されるダッシュボードページ（`/dashboard`）
- **Settingsページ群**: ユーザー設定を管理するページ群（`/settings/*`）
- **認証機能**: Laravel Fortifyによるログイン、登録、パスワードリセット、メール認証、二要素認証などの認証関連機能
