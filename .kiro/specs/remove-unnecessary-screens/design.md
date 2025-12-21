# 技術設計 - 不要な画面削除機能

## 概要

TODO機能以外の不要な画面（Welcome、Dashboard、Settings）と認証機能（Laravel Fortify）を削除し、アプリケーションをTODO機能に特化したシンプルな構成に簡素化する。

**スコープ**: 削除のみの作業。新規機能の追加は含まない。

**アプローチ**: 直接削除アプローチ - 削除対象ファイルを直接削除し、参照を更新する。

## 目標と非目標

### 目標
- Welcome、Dashboard、Settingsページ群を完全に削除
- Laravel Fortifyによる認証機能を完全に削除
- 認証関連のコンポーネントとナビゲーション要素を削除
- コードベースから認証関連の参照をすべて削除
- TODO機能（`/todos/create`）は保持し、動作に影響を与えない

### 非目標
- 新しい画面や機能の追加
- TODO機能の拡張
- データベーススキーマの変更（ユーザーテーブルの削除は任意）
- 新しい認証システムの実装
- 既存のアーキテクチャパターンの変更

## 要件トレーサビリティ

| 要件 | 概要 | コンポーネント | インターフェース | フロー |
|------|------|----------------|------------------|--------|
| FR-1 | Welcomeページの削除 | `routes/web.php`, `resources/js/pages/welcome.tsx` | - | - |
| FR-2 | Dashboardページの削除 | `routes/web.php`, `resources/js/pages/dashboard.tsx`, `app-sidebar.tsx`, `app-header.tsx` | - | - |
| FR-3 | Settingsページ群の削除 | `routes/settings.php`, Settingsコントローラー群, Settingsページ群 | - | - |
| FR-4 | ナビゲーションの簡素化 | `app-sidebar.tsx`, `app-header.tsx`, `nav-user.tsx`, `user-menu-content.tsx` | - | - |
| FR-5 | ルートのリダイレクト処理 | `routes/web.php` | - | - |
| FR-6 | 認証機能の削除 | `bootstrap/providers.php`, `FortifyServiceProvider`, Fortifyアクション群, 認証ページ群, `HandleInertiaRequests`, 型定義 | `SharedData`, `Auth`, `User` | - |
| NFR-1 | コードの整合性 | すべての削除対象ファイル | - | - |
| NFR-2 | テストの更新 | `tests/Feature/Auth/` | - | - |

## アーキテクチャ

### 現在のアーキテクチャ

```
┌─────────────────┐
│   Web Routes    │
│  (web.php)      │
└────────┬────────┘
         │
    ┌────┴────┬──────────┬──────────────┐
    │         │          │              │
┌───▼───┐ ┌──▼───┐ ┌─────▼─────┐ ┌──────▼──────┐
│Welcome│ │Dash- │ │  Settings │ │   Todos     │
│       │ │board │ │           │ │             │
└───────┘ └──────┘ └───────────┘ └─────────────┘
    │         │          │              │
    │    ┌────▼──────────▼──────┐       │
    │    │  Fortify Auth        │       │
    │    │  (削除対象)          │       │
    │    └──────────────────────┘       │
    │                                    │
    └────────────────────────────────────┘
              Inertia.js
```

### 削除後のアーキテクチャ

```
┌─────────────────┐
│   Web Routes    │
│  (web.php)      │
└────────┬────────┘
         │
    ┌────┴────────────┐
    │                │
┌───▼────────┐ ┌─────▼─────┐
│   Root     │ │   Todos   │
│ Redirect   │ │           │
│ (optional) │ │           │
└────────────┘ └───────────┘
```

**変更点**:
- Welcome、Dashboard、Settingsルートを削除
- Fortify認証機能を削除
- ルートパス（`/`）はTODOページにリダイレクト（オプション）

## 技術スタック

### バックエンド
- **Laravel 12**: フレームワーク（変更なし）
- **Laravel Fortify**: 削除対象（`laravel/fortify`パッケージは`composer.json`から削除しない - 依存関係の問題を避けるため）

### フロントエンド
- **React 19**: UIフレームワーク（変更なし）
- **Inertia.js v2**: SPAブリッジ（変更なし）
- **TypeScript**: 型安全性（変更なし）
- **Laravel Wayfinder**: ルーティングヘルパー（変更なし）

### 削除される依存関係
- Fortify関連の設定とプロバイダー
- 認証関連のページコンポーネント
- 認証関連のコントローラーとアクション

## システムフロー

本機能は削除のみの作業のため、複雑なフローは存在しない。削除作業は以下の順序で実行する：

1. **バックエンドファイルの削除**
   - ルート定義の削除
   - プロバイダーの登録削除
   - コントローラーとアクションの削除
   - 設定ファイルの削除

2. **フロントエンドファイルの削除**
   - ページコンポーネントの削除
   - 認証関連コンポーネントの削除
   - 認証関連フックの削除

3. **参照の更新**
   - ルート定義の更新
   - ミドルウェアの更新
   - コンポーネントの更新
   - 型定義の更新

4. **テストの削除**
   - 認証関連テストの削除

5. **検証**
   - Wayfinderルート生成
   - 型チェック
   - リンター実行

## コンポーネントとインターフェース

### 削除対象コンポーネント

#### バックエンド

**ルート定義** (`routes/web.php`)
- **Intent**: Welcome、Dashboardルート定義を削除、Settings読み込みを削除
- **要件**: FR-1, FR-2, FR-3, FR-5
- **変更内容**:
  - Welcomeルート（`Route::get('/', ...)`）を削除
  - Dashboardルート（`Route::middleware(['auth', 'verified'])->group(...)`）を削除
  - `require __DIR__.'/settings.php';`を削除
  - ルートパス（`/`）をTODOページ（`/todos/create`）にリダイレクト（オプション）

**プロバイダー登録** (`bootstrap/providers.php`)
- **Intent**: FortifyServiceProviderの登録を削除
- **要件**: FR-6
- **変更内容**:
  - `App\Providers\FortifyServiceProvider::class`を配列から削除

**Inertiaミドルウェア** (`app/Http/Middleware/HandleInertiaRequests.php`)
- **Intent**: 認証ユーザー情報の共有を削除
- **要件**: FR-6
- **変更内容**:
  - `share`メソッドから`'auth' => ['user' => $request->user()]`を削除

#### フロントエンド

**サイドバーコンポーネント** (`resources/js/components/app-sidebar.tsx`)
- **Intent**: DashboardリンクとNavUserコンポーネントを削除
- **要件**: FR-2, FR-4
- **変更内容**:
  - `mainNavItems`からDashboardアイテムを削除
  - `NavUser`コンポーネントのインポートと使用を削除
  - `SidebarFooter`セクション全体を削除（NavUserのみが含まれている場合）

**ヘッダーコンポーネント** (`resources/js/components/app-header.tsx`)
- **Intent**: Dashboardリンクと認証関連UIを削除
- **要件**: FR-2, FR-4
- **変更内容**:
  - Dashboardへのリンクを削除
  - 認証ユーザー情報を表示するUIを削除
  - `UserMenuContent`コンポーネントの使用を削除

**型定義** (`resources/js/types/index.d.ts`)
- **Intent**: 認証関連の型定義を削除またはオプショナル化
- **要件**: FR-6
- **変更内容**:
  - `SharedData`インターフェースから`auth: Auth`プロパティを削除
  - `Auth`インターフェースを削除（使用されなくなるため）
  - `User`インターフェースは削除（他の場所で使用される可能性があるため、削除は任意）

### 削除されるファイル

#### バックエンド
- `routes/settings.php` - Settingsルート定義（全体削除）
- `app/Providers/FortifyServiceProvider.php` - Fortifyプロバイダー
- `app/Http/Controllers/Settings/ProfileController.php`
- `app/Http/Controllers/Settings/PasswordController.php`
- `app/Http/Controllers/Settings/TwoFactorAuthenticationController.php`
- `app/Actions/Fortify/CreateNewUser.php`
- `app/Actions/Fortify/ResetUserPassword.php`
- `app/Actions/Fortify/PasswordValidationRules.php`
- `app/Http/Requests/Settings/ProfileUpdateRequest.php`
- `app/Http/Requests/Settings/PasswordUpdateRequest.php`（存在する場合）
- `config/fortify.php` - Fortify設定ファイル

#### フロントエンド
- `resources/js/pages/welcome.tsx`
- `resources/js/pages/dashboard.tsx`
- `resources/js/pages/auth/login.tsx`
- `resources/js/pages/auth/register.tsx`
- `resources/js/pages/auth/forgot-password.tsx`
- `resources/js/pages/auth/reset-password.tsx`
- `resources/js/pages/auth/verify-email.tsx`
- `resources/js/pages/auth/two-factor-challenge.tsx`
- `resources/js/pages/auth/confirm-password.tsx`
- `resources/js/pages/settings/profile.tsx`
- `resources/js/pages/settings/password.tsx`
- `resources/js/pages/settings/appearance.tsx`
- `resources/js/pages/settings/two-factor.tsx`
- `resources/js/layouts/settings/layout.tsx`
- `resources/js/components/nav-user.tsx`
- `resources/js/components/user-menu-content.tsx`
- `resources/js/components/delete-user.tsx`
- `resources/js/components/two-factor-setup-modal.tsx`
- `resources/js/components/two-factor-recovery-codes.tsx`
- `resources/js/hooks/use-two-factor-auth.ts`

#### テスト
- `tests/Feature/Auth/AuthenticationTest.php`
- `tests/Feature/Auth/RegistrationTest.php`
- `tests/Feature/Auth/PasswordResetTest.php`
- `tests/Feature/Auth/EmailVerificationTest.php`
- `tests/Feature/Auth/PasswordConfirmationTest.php`
- `tests/Feature/Auth/TwoFactorChallengeTest.php`
- `tests/Feature/Auth/VerificationNotificationTest.php`

## データモデル

### 変更なし
- データベーススキーマの変更は不要
- ユーザーテーブル（`users`）は削除しない（任意）

### 型定義の変更

**削除される型**:
- `Auth`インターフェース（`resources/js/types/index.d.ts`）

**更新される型**:
- `SharedData`インターフェースから`auth: Auth`プロパティを削除

**保持される型**:
- `User`インターフェース（他の場所で使用される可能性があるため、削除は任意）

## エラーハンドリング

### 削除されたルートへのアクセス
- Laravelのデフォルト動作により、削除されたルートへのアクセスは自動的に404エラーを返す
- 特別なエラーハンドリングは不要

### 型エラーの処理
- 削除後、Wayfinderルート生成を実行して型定義を更新
- TypeScriptの型チェックで削除されたルートへの参照を検出
- 型エラーが発生した場合は、該当する参照を削除

## テスト戦略

### 削除されるテスト
- 認証関連のすべてのFeatureテスト（`tests/Feature/Auth/`ディレクトリ）

### 更新が必要なテスト
- 認証を前提とする他のテストがないか確認
- 認証ミドルウェアを使用しているテストを更新

### 検証方法
- 削除されたルートへのアクセスが404を返すことを確認
- TODO機能が正常に動作することを確認
- 型チェックとリンターがエラーなく実行できることを確認

## セキュリティ

### 変更なし
- 認証機能を削除するため、セキュリティ関連の変更は不要
- TODO機能は認証不要で動作する（既存の動作を維持）

## パフォーマンス

### 影響
- 削除により、不要なコードが削除され、アプリケーションサイズが減少
- 認証チェックが不要になるため、パフォーマンスが向上する可能性がある

## 実装ノート

### 統合と移行
1. **削除順序**:
   - まずバックエンドファイルを削除
   - 次にフロントエンドファイルを削除
   - 最後に参照を更新

2. **Wayfinderルート生成**:
   - 削除後、`php artisan wayfinder:generate`を実行
   - 削除されたルートへの参照が型エラーとして検出される

3. **型定義の更新**:
   - `SharedData`から`auth`プロパティを削除
   - 型エラーが発生したコンポーネントを更新

4. **ルートパスの処理**:
   - ルートパス（`/`）をTODOページ（`/todos/create`）にリダイレクトすることを推奨
   - 実装: `Route::get('/', fn () => redirect('/todos/create'))->name('home');`

### 検証フック
- 削除後、`npm run types`でTypeScriptの型チェックを実行
- `vendor/bin/phpstan analyse`でPHPの静的解析を実行
- `npm run lint`でESLintを実行
- `php artisan test`でテストスイートを実行

### オープンな質問とリスク

**リスク**:
- **低リスク**: 削除のみの作業で、既存のTODO機能への影響は最小限
- **型エラー**: 削除後の型エラーは、Wayfinderルート生成と型チェックで検出可能

**未解決の決定**:
- ルートパス（`/`）のリダイレクト先（TODOページへのリダイレクトを推奨）
- `User`型の削除（他の場所で使用される可能性があるため、削除は任意）

