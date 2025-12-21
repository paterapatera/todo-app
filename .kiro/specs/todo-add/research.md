# Research & Design Decisions

---
**Purpose**: Capture discovery findings, architectural investigations, and rationale that inform the technical design.

**Usage**:
- Log research activities and outcomes during the discovery phase.
- Document design decision trade-offs that are too detailed for `design.md`.
- Provide references and evidence for future audits or reuse.
---

## Summary
- **Feature**: `todo-add`
- **Discovery Scope**: Simple Addition (CRUD)
- **Key Findings**:
  - Laravel 12 + Inertia.js v2の標準的なパターンに従う
  - Wayfinderを使用してルーティングの型安全性を確保
  - Inertia.js v2の`<Form>`コンポーネントを使用してフォームを実装
  - Form Requestクラスを使用してバリデーションを実装
  - 認証不要のエンドポイントとして実装
  - TodoエンティティのIDはnanoidを使用（`hidehalo/nanoid-php`パッケージ）
  - ドメイン駆動設計（DDD）アーキテクチャを採用
  - エンティティの各パラメータはイミュータブルなバリューオブジェクトとして実装

## Research Log

### Laravel 12 + Inertia.js v2 パターン
- **Context**: 既存のコードベースで使用されているパターンを確認
- **Sources Consulted**: 
  - 既存の`PasswordController`と`password.tsx`の実装
  - Inertia.js v2公式ドキュメント
  - Laravel 12公式ドキュメント
- **Findings**: 
  - Inertia.js v2の`<Form>`コンポーネントは`resetOnError`と`resetOnSuccess`プロパティをサポート
  - Wayfinderを使用してルーティングの型安全性を確保（`PasswordController.update.form()`）
  - Form Requestクラスを使用してバリデーションロジックを分離
  - コントローラーは`Inertia::render()`でページを返すか、`RedirectResponse`を返す
- **Implications**: 
  - 既存のパターンに従って実装することで、一貫性を保つ
  - Wayfinderを使用してルーティングの型安全性を確保

### 認証不要エンドポイントの実装
- **Context**: 要件では認証不要でTodoを追加できる必要がある
- **Sources Consulted**: 
  - 既存のルーティング設定（`routes/web.php`）
  - Laravel 12のミドルウェア設定
- **Findings**: 
  - `Route::middleware(['auth', 'verified'])`を使用しないことで認証不要のエンドポイントを実装可能
  - CSRF保護はLaravelのデフォルトで有効
- **Implications**: 
  - 認証ミドルウェアを適用しないルートとして定義
  - CSRFトークンはInertia.jsが自動的に処理

### データベーススキーマ設計
- **Context**: Todoテーブルの構造を設計
- **Sources Consulted**: 
  - 既存のマイグレーションファイル（`users`テーブル）
  - Laravel 12のマイグレーションガイド
  - `cbenjafield/laravel-nano-ids`パッケージのドキュメント
- **Findings**: 
  - `id`はnanoid（string型）を使用（要件により変更）
  - `hidehalo/nanoid-php`パッケージを使用してnanoidを実装
  - マイグレーションで`primaryNanoId()`メソッドを使用（`cbenjafield/laravel-nano-ids`パッケージから提供）
  - nanoidはサービスレイヤー（CreateTodoService）で明示的に生成してエンティティにセット
  - Eloquentモデルでは`HasNanoId`トレイトを使用しない（nanoidはサービスレイヤーで生成済み）
  - `title`は`string`型で最大255文字
  - `completed`は`boolean`型でデフォルト`false`
  - `created_at`と`updated_at`は`timestamps()`を使用
- **Implications**: 
  - nanoidを使用するため、Eloquentモデルで`$incrementing = false`と`$keyType = 'string'`を設定
  - Eloquentモデルで`$fillable`に`id`を含めてマスアサインメントを許可（nanoidはサービスレイヤーで生成済み）
  - CreateTodoServiceで`Hidehalo\Nanoid\Client`を使用してnanoidを明示的に生成

## Architecture Pattern Evaluation

| Option | Description | Strengths | Risks / Limitations | Notes |
|--------|-------------|-----------|---------------------|-------|
| MVC | Laravel標準のMVCパターン | シンプル、既存パターンと一致 | ビジネスロジックがコントローラーやモデルに散在 | 既存のアプリケーション構造と一致 |
| Repository Pattern | データアクセス層を抽象化 | テスト容易性、柔軟性 | 過剰設計の可能性 | シンプルなCRUD操作には不要 |
| DDD | ドメイン駆動設計 | ビジネスロジックの明確な分離、保守性、拡張性 | 実装の複雑さが増加 | ユーザー要件により採用 |

**選択**: ドメイン駆動設計（DDD） - ユーザー要件により採用。ドメイン層、アプリケーション層、インフラストラクチャ層、プレゼンテーション層に分離して実装

## Design Decisions

### Decision: nanoidをIDとして使用
- **Context**: TodoエンティティのID形式を決定
- **Alternatives Considered**:
  1. 自動インクリメント整数ID（bigint）
  2. UUID
  3. ULID
  4. nanoid
- **Selected Approach**: nanoidを使用
- **Rationale**: ユーザー要件によりnanoidを指定。URL-safeで、セキュアなランダムIDを生成し、UUIDよりも短い（デフォルト21文字）
- **Trade-offs**: 
  - 利点: URL-safe、短い、セキュア、ランダム
  - 欠点: 整数IDと比較してインデックス性能が若干低下する可能性（ただし、実用上問題なし）
- **Follow-up**: 
  - `hidehalo/nanoid-php`パッケージをインストール
  - `cbenjafield/laravel-nano-ids`パッケージをインストール（マイグレーションの`primaryNanoId()`メソッド用）
  - CreateTodoServiceでnanoidを明示的に生成

### Decision: Inertia.js v2の`<Form>`コンポーネントを使用
- **Context**: フォーム実装の方法を決定
- **Alternatives Considered**:
  1. `useForm`フックを使用したプログラム的な実装
  2. `<Form>`コンポーネントを使用した宣言的な実装
- **Selected Approach**: `<Form>`コンポーネントを使用
- **Rationale**: 既存のコードベース（`password.tsx`）で使用されているパターンと一致し、宣言的で読みやすい
- **Trade-offs**: 
  - 利点: 既存パターンとの一貫性、宣言的な構文
  - 欠点: なし
- **Follow-up**: なし

### Decision: Form Requestクラスを使用
- **Context**: バリデーションロジックの配置を決定
- **Alternatives Considered**:
  1. コントローラー内で`$request->validate()`を使用
  2. Form Requestクラスを作成
- **Selected Approach**: Form Requestクラスを作成
- **Rationale**: Laravelのベストプラクティスに従い、バリデーションロジックを分離してテスト容易性を向上
- **Trade-offs**: 
  - 利点: バリデーションロジックの分離、テスト容易性
  - 欠点: 追加のファイルが必要（ただし、これは利点でもある）
- **Follow-up**: なし

### Decision: バリューオブジェクトパターンの採用
- **Context**: エンティティの属性の実装方法を決定
- **Alternatives Considered**:
  1. プリミティブ型（string, int, bool）を直接使用
  2. バリューオブジェクトパターンを使用
- **Selected Approach**: バリューオブジェクトパターンを使用
- **Rationale**: 
  - ドメインルールをバリューオブジェクト内にカプセル化
  - イミュータブル性により、意図しない変更を防止
  - 型安全性の向上
  - DDDのベストプラクティスに準拠
- **Trade-offs**: 
  - 利点: ドメインルールの明確化、型安全性、不変性の保証、テスト容易性
  - 欠点: クラス数の増加（ただし、保守性の向上により許容可能）
- **Follow-up**: 
  - `app/Domain/Todo/ValueObjects/`ディレクトリにバリューオブジェクトを配置
  - TodoId, TodoTitle, TodoCompleted, CreatedAt, UpdatedAtを実装

### Decision: ドメイン駆動設計（DDD）アーキテクチャを採用
- **Context**: アーキテクチャパターンの選択
- **Alternatives Considered**:
  1. MVCパターン（Laravel標準）
  2. Repository Pattern
  3. ドメイン駆動設計（DDD）
- **Selected Approach**: ドメイン駆動設計（DDD）を採用
- **Rationale**: ユーザー要件によりDDDアーキテクチャを採用。ビジネスロジックを明確に分離し、保守性と拡張性を向上
- **Trade-offs**: 
  - 利点: ビジネスロジックの明確な分離、テスト容易性、保守性、拡張性
  - 欠点: 実装の複雑さが増加、ファイル数が増加
- **Follow-up**: 
  - ドメイン層: `app/Domain/Todo/Entities/Todo.php`
  - アプリケーション層: `app/Application/Todo/Services/CreateTodoService.php`
  - インフラストラクチャ層: `app/Infrastructure/Todo/Repositories/EloquentTodoRepository.php`
  - プレゼンテーション層: `app/Http/Controllers/TodoController.php`

### Decision: 依存性注入パターンの採用
- **Context**: 依存関係の管理方法を決定
- **Alternatives Considered**:
  1. サービスロケーターパターン（`app()`ヘルパーを使用）
  2. 依存性注入（コンストラクタインジェクション）
  3. ファサードパターン
- **Selected Approach**: 依存性注入（コンストラクタインジェクション）を採用
- **Rationale**: 
  - Laravelのサービスコンテナが自動的に依存関係を解決
  - テスト容易性の向上（モックの注入が容易）
  - 依存性逆転の原則に従い、インターフェースを注入することで疎結合を実現
  - コードの可読性と保守性の向上
- **Trade-offs**: 
  - 利点: テスト容易性、疎結合、保守性、Laravel標準パターン
  - 欠点: コンストラクタの引数が増える可能性（ただし、適切な設計で回避可能）
- **Follow-up**: 
  - `AppServiceProvider`でインターフェースと実装をバインディング
  - すべての依存関係をコンストラクタで注入
  - インターフェースを注入することで実装の切り替えが容易

### Decision: Wayfinderを使用したルーティング
- **Context**: ルーティングの型安全性を確保
- **Alternatives Considered**:
  1. 文字列リテラルを使用（例: `action="/todos"`）
  2. Wayfinderを使用（例: `store.form()`）
- **Selected Approach**: Wayfinderを使用
- **Rationale**: 既存のコードベースで使用されており、型安全性を提供
- **Trade-offs**: 
  - 利点: 型安全性、リファクタリング容易性
  - 欠点: なし
- **Follow-up**: コントローラー作成後に`vendor/bin/sail artisan wayfinder:generate`を実行

## Risks & Mitigations
- **リスク**: 認証不要のエンドポイントによるスパムや不正アクセス
  - **緩和策**: CSRF保護が有効、レート制限を検討（将来の拡張）
- **リスク**: データベースの整合性
  - **緩和策**: マイグレーションで`not null`制約を設定、バリデーションで必須チェック
- **リスク**: パフォーマンス（1秒以内の要件）
  - **緩和策**: シンプルなCRUD操作なので問題なし、必要に応じてインデックスを追加

## References
- [Inertia.js v2 Form Component Documentation](https://inertiajs.com/forms) - フォーム実装のベストプラクティス
- [Laravel 12 Form Request Validation](https://laravel.com/docs/12.x/validation#form-request-validation) - バリデーションの実装方法
- [Laravel Wayfinder Documentation](https://github.com/laravel/wayfinder) - ルーティングの型安全性
- [cbenjafield/laravel-nano-ids](https://packagist.org/packages/cbenjafield/laravel-nano-ids) - Laravel用nanoidパッケージ
- [hidehalo/nanoid-php](https://github.com/hidehalo/nanoid-php) - PHP用nanoidライブラリ
- [Domain-Driven Design in Laravel](https://www.youtube.com/watch?v=nzHp8KREwvo) - LaravelでのDDD実装の概要
- [Laravel DDD Example](https://github.com/mguinea/laravel-ddd-example) - LaravelでのDDD実装例
- [Laravel Service Container](https://laravel.com/docs/12.x/container) - 依存性注入とサービスコンテナ
- [Laravel Binding Interfaces to Implementations](https://laravel.com/docs/12.x/container#binding-interfaces-to-implementations) - インターフェースと実装のバインディング
