# 実装タスク - 不要な画面削除機能

## タスク概要

TODO機能以外の不要な画面（Welcome、Dashboard、Settings）と認証機能（Laravel Fortify）を削除し、アプリケーションをTODO機能に特化したシンプルな構成に簡素化する。

## 実装タスク

- [ ] 1. バックエンドファイルの削除
- [ ] 1.1 (P) ルート定義ファイルの削除
  - Welcomeページのルート定義を削除
  - Dashboardページのルート定義を削除
  - Settingsルートファイルの読み込みを削除
  - Settingsルート定義ファイルを削除
  - _Requirements: 1, 2, 3, 5_

- [ ] 1.2 (P) 認証プロバイダーの削除
  - FortifyServiceProviderの登録を削除
  - FortifyServiceProviderファイルを削除
  - _Requirements: 6_

- [ ] 1.3 (P) Settingsコントローラーの削除
  - ProfileControllerを削除
  - PasswordControllerを削除
  - TwoFactorAuthenticationControllerを削除
  - _Requirements: 3_

- [ ] 1.4 (P) Fortifyアクションクラスの削除
  - CreateNewUserアクションを削除
  - ResetUserPasswordアクションを削除
  - PasswordValidationRulesアクションを削除
  - _Requirements: 6_

- [ ] 1.5 (P) フォームリクエストの削除
  - ProfileUpdateRequestを削除
  - PasswordUpdateRequestを削除（存在する場合）
  - _Requirements: 3_

- [ ] 1.6 (P) 設定ファイルの削除
  - Fortify設定ファイルを削除
  - _Requirements: 6_

- [ ] 2. フロントエンドファイルの削除
- [ ] 2.1 (P) ページコンポーネントの削除
  - Welcomeページコンポーネントを削除
  - Dashboardページコンポーネントを削除
  - 認証関連ページコンポーネントをすべて削除（login, register, forgot-password, reset-password, verify-email, two-factor-challenge, confirm-password）
  - Settings関連ページコンポーネントをすべて削除（profile, password, appearance, two-factor）
  - _Requirements: 1, 2, 3, 6_

- [ ] 2.2 (P) レイアウトコンポーネントの削除
  - Settings専用レイアウトを削除
  - _Requirements: 3_

- [ ] 2.3 (P) 認証関連コンポーネントの削除
  - NavUserコンポーネントを削除
  - UserMenuContentコンポーネントを削除
  - DeleteUserコンポーネントを削除
  - TwoFactorSetupModalコンポーネントを削除
  - TwoFactorRecoveryCodesコンポーネントを削除
  - _Requirements: 4, 6_

- [ ] 2.4 (P) 認証関連フックの削除
  - useTwoFactorAuthフックを削除
  - _Requirements: 6_

- [ ] 3. バックエンド参照の更新
- [ ] 3.1 ルート定義の更新
  - ルートパスをTODOページにリダイレクトする設定を追加
  - 認証ミドルウェアの使用を削除
  - _Requirements: 5_

- [ ] 3.2 Inertiaミドルウェアの更新
  - 認証ユーザー情報の共有を削除
  - _Requirements: 6_

- [ ] 4. フロントエンド参照の更新
- [ ] 4.1 サイドバーコンポーネントの更新
  - Dashboardリンクを削除
  - NavUserコンポーネントの使用を削除
  - サイドバーフッターセクションを削除（NavUserのみが含まれている場合）
  - _Requirements: 2, 4_

- [ ] 4.2 ヘッダーコンポーネントの更新
  - Dashboardへのリンクを削除
  - 認証ユーザー情報を表示するUIを削除
  - UserMenuContentコンポーネントの使用を削除
  - _Requirements: 2, 4_

- [ ] 4.3 型定義の更新
  - SharedDataインターフェースからauthプロパティを削除
  - Authインターフェースを削除
  - _Requirements: 6_

- [ ] 5. テストファイルの削除
- [ ] 5.1 (P) 認証関連テストの削除
  - AuthenticationTestを削除
  - RegistrationTestを削除
  - PasswordResetTestを削除
  - EmailVerificationTestを削除
  - PasswordConfirmationTestを削除
  - TwoFactorChallengeTestを削除
  - VerificationNotificationTestを削除
  - _Requirements: NFR-2_

- [ ] 6. 検証とクリーンアップ
- [ ] 6.1 Wayfinderルート生成の実行
  - Wayfinderルート生成コマンドを実行
  - 削除されたルートへの参照を型エラーとして検出
  - _Requirements: NFR-1_

- [ ] 6.2 型チェックの実行
  - TypeScriptの型チェックを実行
  - 型エラーを修正
  - _Requirements: NFR-1_

- [ ] 6.3 静的解析の実行
  - PHPStanを実行
  - ESLintを実行
  - エラーを修正
  - _Requirements: NFR-1_

- [ ] 6.4 テストスイートの実行
  - テストスイートを実行
  - 認証を前提とするテストがないか確認
  - 必要に応じてテストを更新
  - _Requirements: NFR-2_

- [ ] 6.5 機能検証
  - 削除されたルートへのアクセスが404を返すことを確認
  - TODO機能が正常に動作することを確認
  - ルートパスがTODOページにリダイレクトすることを確認
  - _Requirements: 1, 2, 3, 5_

