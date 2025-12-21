# 実装ギャップ分析 - 不要な画面削除機能

## 分析サマリー

- **スコープ**: Welcome、Dashboard、Settingsページ群、認証機能（Fortify）の完全削除
- **主要な課題**: 
  - 認証状態に依存するコンポーネント（`NavUser`、`app-header`）の更新が必要
  - Inertia共有データ（`auth.user`）の削除または更新が必要
  - Wayfinder生成ルートの参照削除が必要
  - 認証関連のテストファイルの削除が必要
- **推奨アプローチ**: 直接削除アプローチ（新規作成不要、既存ファイルの削除と更新のみ）
- **複雑度**: 中（M）- 複数ファイルの削除と参照の更新が必要だが、パターンは明確
- **リスク**: 低（Low）- 削除のみの作業で、既存のTODO機能への影響は最小限

## 現在の状態調査

### 削除対象ファイル一覧

#### バックエンド

**ルート定義**:
- `routes/web.php` - Welcome、Dashboardルート、Settings読み込み
- `routes/settings.php` - Settings関連ルート（全体削除）

**プロバイダー**:
- `app/Providers/FortifyServiceProvider.php` - Fortify設定

**コントローラー**:
- `app/Http/Controllers/Settings/ProfileController.php`
- `app/Http/Controllers/Settings/PasswordController.php`
- `app/Http/Controllers/Settings/TwoFactorAuthenticationController.php`

**アクションクラス**:
- `app/Actions/Fortify/CreateNewUser.php`
- `app/Actions/Fortify/ResetUserPassword.php`
- `app/Actions/Fortify/PasswordValidationRules.php`

**設定ファイル**:
- `config/fortify.php`

**フォームリクエスト**:
- `app/Http/Requests/Settings/ProfileUpdateRequest.php`
- `app/Http/Requests/Settings/PasswordUpdateRequest.php`（存在する場合）

#### フロントエンド

**ページコンポーネント**:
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

**レイアウト**:
- `resources/js/layouts/settings/layout.tsx`（Settings専用レイアウト）

**コンポーネント**:
- `resources/js/components/nav-user.tsx` - 削除または大幅に簡素化
- `resources/js/components/user-menu-content.tsx` - 削除または大幅に簡素化
- `resources/js/components/delete-user.tsx` - 削除
- `resources/js/components/two-factor-setup-modal.tsx` - 削除
- `resources/js/components/two-factor-recovery-codes.tsx` - 削除

**フック**:
- `resources/js/hooks/use-two-factor-auth.ts` - 削除

#### テスト

**認証関連テスト**:
- `tests/Feature/Auth/AuthenticationTest.php`
- `tests/Feature/Auth/RegistrationTest.php`
- `tests/Feature/Auth/PasswordResetTest.php`
- `tests/Feature/Auth/EmailVerificationTest.php`
- `tests/Feature/Auth/PasswordConfirmationTest.php`
- `tests/Feature/Auth/TwoFactorChallengeTest.php`
- `tests/Feature/Auth/VerificationNotificationTest.php`

### 更新が必要なファイル

#### バックエンド

**ルート定義**:
- `routes/web.php` - Welcome、Dashboard、Settings読み込みを削除、認証ミドルウェアを削除

**プロバイダー登録**:
- `bootstrap/providers.php` - `FortifyServiceProvider`の登録を削除

**ミドルウェア**:
- `app/Http/Middleware/HandleInertiaRequests.php` - `auth.user`の共有を削除または`null`固定

#### フロントエンド

**コンポーネント**:
- `resources/js/components/app-sidebar.tsx` - Dashboardリンクと`NavUser`の削除
- `resources/js/components/app-header.tsx` - Dashboardリンクと認証関連UIの削除

**型定義**:
- `resources/js/types/` - `User`型と`SharedData`型から`auth`プロパティを削除またはオプショナル化

### 既存パターンと規約

#### アーキテクチャパターン
- **バックエンド**: Laravel標準構造 + DDD（Todo機能のみ）
- **フロントエンド**: Inertia.jsページベース + React 19
- **ルーティング**: Laravel Wayfinder（型安全なルート生成）

#### 命名規約
- **PHP**: PascalCase（コントローラー、モデル）
- **TypeScript**: kebab-case（ファイル）、PascalCase（コンポーネント）

#### インポートパターン
- 絶対パス（`@/`エイリアス）を優先
- 相対パスは同一ディレクトリ内のみ

## 要件実現可能性分析

### 技術的要件

#### FR-1: Welcomeページの削除
- **現状**: `routes/web.php`にルート定義、`resources/js/pages/welcome.tsx`が存在
- **ギャップ**: なし（直接削除可能）
- **参照**: `welcome.tsx`内で`dashboard`、`login`、`register`ルートを参照（削除対象）

#### FR-2: Dashboardページの削除
- **現状**: `routes/web.php`に認証ミドルウェア付きルート、`resources/js/pages/dashboard.tsx`が存在
- **ギャップ**: なし（直接削除可能）
- **参照**: 
  - `app-sidebar.tsx`、`app-header.tsx`で`dashboard`ルートを参照
  - `config/fortify.php`で`home`パスが`/dashboard`に設定

#### FR-3: Settingsページ群の削除
- **現状**: `routes/settings.php`にルート定義、4つのページコンポーネント、3つのコントローラーが存在
- **ギャップ**: なし（直接削除可能）
- **参照**: 
  - `user-menu-content.tsx`で`edit`（profile）ルートを参照
  - `settings/layout.tsx`で複数のSettingsルートを参照

#### FR-4: ナビゲーションの簡素化
- **現状**: `app-sidebar.tsx`にDashboardリンク、`NavUser`コンポーネントが存在
- **ギャップ**: `NavUser`の削除または大幅な簡素化が必要
- **参照**: `app-sidebar.tsx`、`app-header.tsx`で`NavUser`を使用

#### FR-5: ルートのリダイレクト処理
- **現状**: 削除されたルートへのアクセスは自動的に404になる
- **ギャップ**: なし（Laravelのデフォルト動作で対応可能）
- **オプション**: ルートパス（`/`）をTODOページにリダイレクトする設定を追加

#### FR-6: 認証機能の削除
- **現状**: Fortifyが完全に統合されている
- **ギャップ**: 
  - `HandleInertiaRequests`で`auth.user`を共有している
  - `SharedData`型に`auth`プロパティが定義されている
  - 複数のコンポーネントで`auth.user`を参照している
- **参照**: 
  - `nav-user.tsx`、`app-header.tsx`で`auth.user`を使用
  - `welcome.tsx`で`auth.user`を参照

### 非機能要件

#### NFR-1: コードの整合性
- **課題**: 削除後の未使用インポート、型エラーの発生
- **対策**: リンターと型チェッカーの実行で検出可能

#### NFR-2: テストの更新
- **課題**: 認証関連テストの削除、認証を前提とするテストの更新
- **対策**: テストファイルの直接削除で対応可能

### データ要件

#### DR-1: ユーザーテーブルの扱い
- **現状**: `users`テーブルが存在（マイグレーションで作成）
- **ギャップ**: なし（削除は任意、アプリケーションは依存しない）

## 実装アプローチの選択肢

### オプションA: 直接削除アプローチ（推奨）

**概要**: 削除対象ファイルを直接削除し、参照を更新する

**実装内容**:
1. 削除対象ファイルをすべて削除
2. `routes/web.php`から不要なルート定義を削除
3. `bootstrap/providers.php`から`FortifyServiceProvider`を削除
4. `HandleInertiaRequests`から`auth.user`の共有を削除
5. `app-sidebar.tsx`、`app-header.tsx`から認証関連UIを削除
6. `SharedData`型から`auth`プロパティを削除またはオプショナル化
7. Wayfinderルート生成を実行して型定義を更新

**メリット**:
- ✅ シンプルで明確な実装
- ✅ 不要なコードが完全に削除される
- ✅ 保守性が向上する
- ✅ 実装時間が短い

**デメリット**:
- ❌ 一度に多くのファイルを削除する必要がある
- ❌ 削除漏れのリスクがある

**複雑度**: 中（M）
**リスク**: 低（Low）

### オプションB: 段階的削除アプローチ

**概要**: 機能ごとに段階的に削除する

**実装内容**:
1. フェーズ1: Welcome、Dashboardページの削除
2. フェーズ2: Settingsページ群の削除
3. フェーズ3: 認証機能の削除

**メリット**:
- ✅ 段階的な検証が可能
- ✅ 問題発生時の影響範囲が限定的

**デメリット**:
- ❌ 実装時間が長い
- ❌ 中間状態でコードベースが不整合になる可能性

**複雑度**: 中（M）
**リスク**: 低（Low）

### オプションC: 無効化アプローチ（非推奨）

**概要**: ファイルを削除せず、ルートを無効化するだけ

**メリット**:
- ✅ 後で復元しやすい

**デメリット**:
- ❌ 不要なコードが残る
- ❌ 保守性が低下する
- ❌ 要件を満たさない

**複雑度**: 低（S）
**リスク**: 中（Medium）- 要件違反のリスク

## 推奨アプローチ

**オプションA: 直接削除アプローチ**を推奨します。

**理由**:
1. 要件が明確で、削除対象が特定されている
2. 既存のTODO機能への影響が最小限
3. 実装がシンプルで、保守性が向上する
4. テストで検証可能

## 実装時の注意点

### 1. Inertia共有データの更新
- `HandleInertiaRequests`の`share`メソッドから`auth.user`を削除
- `SharedData`型から`auth`プロパティを削除またはオプショナル化
- 型エラーが発生する場合は、段階的に修正

### 2. Wayfinderルート生成
- 削除後、`php artisan wayfinder:generate`を実行して型定義を更新
- 削除されたルートへの参照が型エラーとして検出される

### 3. コンポーネントの条件分岐
- `NavUser`コンポーネントは`auth.user`の存在チェックを行っている
- 認証機能削除後は、このコンポーネント自体を削除するか、常に非表示にする

### 4. ルートパスの処理
- ルートパス（`/`）をTODOページ（`/todos/create`）にリダイレクトすることを検討
- または、TODO一覧ページ（存在する場合）にリダイレクト

### 5. テストの削除
- 認証関連テストを削除
- 認証を前提とする他のテストがないか確認

## 研究が必要な項目

### 1. Wayfinderの動作確認
- **内容**: 削除されたルートへの参照が型エラーとして検出されるか
- **優先度**: 中
- **設計フェーズで確認**: はい

### 2. Inertia共有データの型安全性
- **内容**: `auth`プロパティを削除した場合の型エラーの影響範囲
- **優先度**: 高
- **設計フェーズで確認**: はい

### 3. ルートパスのリダイレクト
- **内容**: ルートパス（`/`）をTODOページにリダイレクトする最適な方法
- **優先度**: 低
- **設計フェーズで確認**: はい

## 制約事項

1. **TODO機能の保持**: 既存のTODO機能（`/todos/create`）は削除しない
2. **型安全性の維持**: TypeScript strict modeとPHPStan Level 10を維持
3. **既存のアーキテクチャパターン**: DDDパターンやInertia.jsのページベースアプローチを維持

## 次のステップ

1. **設計フェーズ**: `/kiro/spec-design remove-unnecessary-screens`を実行
2. **設計内容の確認**:
   - 削除対象ファイルの完全なリスト
   - 更新が必要なファイルの詳細
   - 型定義の更新方法
   - ルートパスのリダイレクト方法
3. **実装準備**: 設計承認後、タスク生成フェーズに進む

