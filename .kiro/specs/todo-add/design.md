# Todo追加機能 - 技術設計書

## Overview

この機能は、認証不要で誰でも新しいTodoアイテムを追加できる機能を提供する。ユーザーはタイトルを入力してTodoアイテムを作成でき、バリデーションエラーが適切に表示される。追加成功時にはフィードバックが表示され、フォームがリセットされる。

**目的**: 認証なしで誰でもアプリケーション内でタスクを追加できるようにする。

**ユーザー**: 認証されていないユーザーを含むすべてのユーザーがこの機能を利用できる。

**影響**: 新しいTodoエンティティとその作成機能を追加し、ダッシュボードまたは専用ページにTodo追加フォームを配置する。

### Goals
- 認証不要でTodoアイテムを追加できる
- タイトルのバリデーション（必須、最大255文字）を実装
- 追加成功時に適切なフィードバックを表示
- 1秒以内にTodo追加操作が完了する

### Non-Goals
- Todoアイテムの編集機能
- Todoアイテムの削除機能
- Todoアイテムの完了/未完了の切り替え機能
- Todoアイテムの一覧表示機能
- Todoアイテムの検索・フィルタリング機能
- Todoアイテムの並び替え機能
- Todoアイテムの期限設定機能
- Todoアイテムの優先度設定機能

## Architecture

### Existing Architecture Analysis

既存のアプリケーションはLaravel 12 + Inertia.js v2 + React 19の構成で、以下のパターンに従っている:

- **バックエンド**: Laravel 12の標準的なMVC構造（一部`app/Actions/`にアクションクラスが存在）
- **フロントエンド**: Inertia.jsのページベースアプローチ
- **ルーティング**: Wayfinderを使用した型安全なルーティング
- **フォーム**: Inertia.js v2の`<Form>`コンポーネントを使用
- **バリデーション**: Form Requestクラスを使用

Todo機能はドメイン駆動設計（DDD）アーキテクチャを採用し、ドメイン層、アプリケーション層、インフラストラクチャ層、プレゼンテーション層に分離して実装する。

### Architecture Pattern & Boundary Map

```mermaid
graph TB
    User[ユーザー] --> Browser[ブラウザ]
    Browser --> InertiaPage[Inertia.js ページ]
    InertiaPage --> TodoForm[Todo追加フォーム]
    TodoForm --> InertiaRequest[Inertia.js リクエスト]
    InertiaRequest --> LaravelRoute[Laravel ルート]
    LaravelRoute --> TodoController[TodoController<br/>プレゼンテーション層]
    TodoController --> StoreTodoRequest[StoreTodoRequest<br/>プレゼンテーション層]
    StoreTodoRequest --> CreateTodoService[CreateTodoService<br/>アプリケーション層]
    CreateTodoService --> TodoRepository[TodoRepository<br/>インフラストラクチャ層]
    CreateTodoService --> TodoEntity[Todo Entity<br/>ドメイン層]
    TodoRepository --> TodoEntity
    TodoRepository --> Database[(データベース)]
    TodoController --> InertiaResponse[Inertia.js レスポンス]
    InertiaResponse --> Browser
```

**Architecture Integration**:
- 選択パターン: ドメイン駆動設計（DDD） - ドメイン層、アプリケーション層、インフラストラクチャ層、プレゼンテーション層に分離
- ドメイン/機能境界: Todo機能は独立した境界コンテキストとして実装され、既存の認証機能とは分離
- 既存パターンの維持: Inertia.js v2の`<Form>`コンポーネント、Form Requestクラス、Wayfinderを使用
- ディレクトリ構造:
  - **ドメイン層**: 
    - `app/Domain/Todo/Entities/Todo.php` - 純粋なドメインエンティティ
    - `app/Domain/Todo/ValueObjects/` - バリューオブジェクト（TodoId, TodoTitle, TodoCompleted, CreatedAt, UpdatedAt）
  - **アプリケーション層**: `app/Application/Todo/Services/CreateTodoService.php` - ユースケース実装
  - **インフラストラクチャ層**: 
    - `app/Infrastructure/Todo/Repositories/EloquentTodoRepository.php` - リポジトリ実装
    - `app/Models/Todo.php` - Eloquentモデル（データベースアクセス用）
  - **プレゼンテーション層**: 
    - `app/Presentation/Todo/TodoController.php` - コントローラー
    - `app/Presentation/Todo/StoreTodoRequest.php` - フォームリクエスト
    - `resources/js/pages/todos/create.tsx` - Todo追加ページ（または既存ページに統合）
- Steering準拠: Laravel 12 + Inertia.js v2 + React 19の標準パターンに従い、DDDアーキテクチャを適用
- エンティティマッピング: EloquentTodoRepositoryが純粋なドメインエンティティとEloquentモデルの間の変換を担当

### Technology Stack

| Layer | Choice / Version | Role in Feature | Notes |
|-------|------------------|-----------------|-------|
| Frontend | React 19.2 | Todo追加フォームのUIコンポーネント | 既存のReactコンポーネントパターンに従う |
| Frontend | Inertia.js v2.0.16 | SPA体験を提供するブリッジ | `<Form>`コンポーネントを使用 |
| Frontend | TypeScript 5.7+ | 型安全性 | 型定義を`resources/js/types/`に配置 |
| Backend | Laravel 12.43.1 | バックエンドAPI + ルーティング | DDDアーキテクチャ（ドメイン層、アプリケーション層、インフラストラクチャ層、プレゼンテーション層） |
| Backend | Wayfinder 0.1.12 | ルーティングの型安全性 | コントローラーメソッドから型安全なルートを生成 |
| Backend | hidehalo/nanoid-php | NanoID生成 | サービスレイヤーで明示的に生成 |
| Data | PostgreSQL | Todoデータの永続化 | 既存のデータベースエンジン |

## System Flows

シンプルなCRUD操作のため、フローダイアグラムは省略。

## Requirements Traceability

| Requirement | Summary | Components | Interfaces | Flows |
|-------------|---------|------------|------------|-------|
| FR-1 | Todoアイテムの追加 | TodoController, TodoForm, StoreTodoRequest, CreateTodoService, TodoRepository, Todo Entity | API Contract, Service Interface, Repository Interface | POST /todos → バリデーション → アプリケーションサービス → リポジトリ → エンティティ → 保存 → レスポンス |
| NFR-1 | パフォーマンス（1秒以内） | CreateTodoService, TodoRepository, Database | - | シンプルなCRUD操作で達成 |
| NFR-2 | セキュリティ | StoreTodoRequest, Laravel CSRF | - | CSRF保護、入力サニタイゼーション |
| NFR-3 | データ整合性 | Todo Entity, TodoRepository, Migration | - | データベース制約、バリデーション、ドメインルール |
| DR-1 | Todoテーブル | Migration | - | マイグレーションファイル |
| DR-2 | Todoモデル | Todo Entity | - | ドメインエンティティ |
| UI-1 | Todo追加フォーム | TodoForm | - | Inertia.js `<Form>`コンポーネント |
| API-1 | Todo作成エンドポイント | TodoController, StoreTodoRequest, CreateTodoService | API Contract | POST /todos |

## Dependency Injection Strategy

### Service Container Bindings

Laravelのサービスコンテナを使用して依存性を注入する。インターフェースと実装を分離し、依存性逆転の原則に従う。

**バインディング設定** (`AppServiceProvider::register()`):
```php
use App\Domain\Todo\Repositories\TodoRepository;
use App\Infrastructure\Todo\Repositories\EloquentTodoRepository;

$this->app->bind(
    TodoRepository::class,
    EloquentTodoRepository::class
);
```

### Dependency Injection Pattern

- **コンストラクタインジェクション**: すべての依存関係はコンストラクタで注入
- **インターフェース注入**: 具象クラスではなくインターフェースを注入（依存性逆転の原則）
- **自動解決**: Laravelのサービスコンテナが自動的に依存関係を解決

### Injection Points

| Component | Injected Dependencies | Injection Method |
|-----------|---------------------|------------------|
| TodoController | CreateTodoService | Constructor |
| CreateTodoService | TodoRepository, Hidehalo\Nanoid\Client | Constructor |
| EloquentTodoRepository | Eloquent Model (App\Models\Todo) | Internal |

## Components and Interfaces

| Component | Domain/Layer | Location | Intent | Req Coverage | Key Dependencies (P0/P1) | Contracts |
|-----------|--------------|----------|--------|--------------|--------------------------|-----------|
| TodoController | Presentation/Controller | `app/Presentation/Todo/TodoController.php` | Todo作成リクエストを処理 | FR-1, API-1 | StoreTodoRequest (P0), CreateTodoService (P0) | API Contract |
| StoreTodoRequest | Presentation/Validation | `app/Presentation/Todo/StoreTodoRequest.php` | Todo作成リクエストのバリデーション | FR-1, NFR-2, NFR-3 | - | Service Interface |
| CreateTodoService | Application/Service | `app/Application/Todo/Services/CreateTodoService.php` | Todo作成のユースケースを実装 | FR-1 | TodoRepository (P0), Todo Entity (P0) | Service Interface |
| TodoRepository | Infrastructure/Repository | `app/Infrastructure/Todo/Repositories/EloquentTodoRepository.php` | Todoデータの永続化、エンティティマッピング | FR-1, NFR-3 | Database (P0), Todo Entity (P0), Eloquent Model (P0) | Repository Interface |
| Todo Entity | Domain/Entity | `app/Domain/Todo/Entities/Todo.php` | Todoドメインエンティティ（純粋なドメインエンティティ） | DR-2, NFR-3 | Value Objects (P0) | - |
| TodoId | Domain/ValueObject | `app/Domain/Todo/ValueObjects/TodoId.php` | Todo IDのバリューオブジェクト（nanoid） | DR-2, NFR-3 | - | - |
| TodoTitle | Domain/ValueObject | `app/Domain/Todo/ValueObjects/TodoTitle.php` | Todoタイトルのバリューオブジェクト | DR-2, NFR-3 | - | - |
| TodoCompleted | Domain/ValueObject | `app/Domain/Todo/ValueObjects/TodoCompleted.php` | Todo完了状態のバリューオブジェクト | DR-2, NFR-3 | - | - |
| Eloquent Model | Infrastructure/Model | `app/Models/Todo.php` | データベースアクセスのためのEloquentモデル | DR-1, DR-2 | Database (P0) | - |
| TodoForm | Frontend/UI | `resources/js/pages/todos/create.tsx` (または既存ページ) | Todo追加フォームのUI | UI-1 | Inertia.js Form (P0), Wayfinder (P0) | - |
| Migration | Infrastructure/Schema | `database/migrations/YYYY_MM_DD_HHMMSS_create_todos_table.php` | Todoテーブルの定義 | DR-1 | Database (P0) | - |

### Backend

#### TodoController

| Field | Detail |
|-------|--------|
| Intent | Todo作成リクエストを処理し、バリデーション後にアプリケーションサービスを呼び出してレスポンスを返す |
| Requirements | FR-1, API-1 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- POSTリクエストを受け取り、StoreTodoRequestでバリデーション
- バリデーション成功後、CreateTodoServiceを呼び出してTodoを作成
- 成功時は`back()`でリダイレクト（Inertia.jsが自動的にエラーハンドリング）
- 認証不要のエンドポイントとして実装
- ドメインロジックは含めず、アプリケーションサービスに委譲

**Dependencies**
- Inbound: StoreTodoRequest — バリデーション済みリクエストデータ (Criticality: P0)
- Outbound: CreateTodoService — Todo作成のユースケース実行 (Criticality: P0) - **コンストラクタで注入**
- External: Inertia.js — レスポンスの返却 (Criticality: P0)

**Contracts**: Service [ ] / API [X] / Event [ ] / Batch [ ] / State [ ]

##### API Contract
| Method | Endpoint | Request | Response | Errors |
|--------|----------|---------|----------|--------|
| POST | /todos | `{ title: string }` | 302 Redirect (成功時) | 422 (バリデーションエラー), 500 (サーバーエラー) |

**Implementation Notes**
- Location: `app/Presentation/Todo/TodoController.php`
- Integration: Wayfinderを使用してルーティングを定義し、`wayfinder:generate`で型定義を生成
- Validation: StoreTodoRequestでバリデーションを実行
- Dependency Injection: CreateTodoServiceをコンストラクタで注入（Laravelのサービスコンテナが自動解決）
- Risks: 認証不要のため、スパム対策として将来的にレート制限を検討

#### StoreTodoRequest

| Field | Detail |
|-------|--------|
| Intent | Todo作成リクエストのバリデーションルールを定義 |
| Requirements | FR-1, NFR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- `title`フィールドのバリデーション: 必須、文字列、最大255文字
- 認証不要のため、`authorize()`メソッドは`true`を返す

**Dependencies**
- Inbound: HTTP Request — バリデーション対象のリクエスト (Criticality: P0)
- Outbound: - |
- External: Laravel Validation — バリデーションルールの実行 (Criticality: P0)

**Contracts**: Service [X] / API [ ] / Event [ ] / Batch [ ] / State [ ]

##### Service Interface
```php
interface StoreTodoRequestService {
  authorize(): bool;
  rules(): array<string, string|array>;
  validated(): array{title: string};
}
```
- Preconditions: HTTP POSTリクエストが送信される
- Postconditions: バリデーション済みデータが返される
- Invariants: `title`は必須で、文字列型で最大255文字

**Implementation Notes**
- Location: `app/Presentation/Todo/StoreTodoRequest.php`
- Integration: LaravelのForm Requestクラスとして実装
- Validation: `title`は`required|string|max:255`
- Risks: なし

#### CreateTodoService

| Field | Detail |
|-------|--------|
| Intent | Todo作成のユースケースを実装するアプリケーションサービス |
| Requirements | FR-1 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- Todoエンティティを作成し、リポジトリを通じて永続化
- nanoidを明示的に生成してエンティティにセット
- ドメインルールの適用（タイトルの必須チェックなど）
- トランザクション管理（必要に応じて）

**Dependencies**
- Inbound: `{ title: string }` — バリデーション済みデータ (Criticality: P0)
- Outbound: TodoRepository — データの永続化 (Criticality: P0) - **コンストラクタで注入（インターフェース）**
- Outbound: Todo Entity — ドメインエンティティの作成 (Criticality: P0)
- External: nanoid生成ライブラリ — nanoidの生成 (Criticality: P0)

**Contracts**: Service [X] / API [ ] / Event [ ] / Batch [ ] / State [ ]

##### Service Interface
```php
interface CreateTodoService {
  create(array{title: string}): Todo;
}

class CreateTodoService {
  public function __construct(
    private TodoRepository $repository,
    private \Hidehalo\Nanoid\Client $nanoidClient
  ) {}
  
  public function create(array{title: string}): Todo {
    // nanoidを明示的に生成してTodoIdバリューオブジェクトを作成
    $id = TodoId::fromString($this->nanoidClient->generateId());
    
    // バリューオブジェクトを作成
    $title = TodoTitle::fromString($data['title']);
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::now();
    $updatedAt = UpdatedAt::now();
    
    // 純粋なドメインエンティティを作成
    $todo = new Todo(
      id: $id,
      title: $title,
      completed: $completed,
      createdAt: $createdAt,
      updatedAt: $updatedAt
    );
    
    // リポジトリを通じて永続化
    return $this->repository->save($todo);
  }
}
```
- Preconditions: バリデーション済みの`title`が提供される
- Postconditions: Todoエンティティが作成され、データベースに保存される
- Invariants: `title`は必須で、文字列型で最大255文字

**Implementation Notes**
- Location: `app/Application/Todo/Services/CreateTodoService.php`
- Integration: アプリケーション層のサービスとして実装
- Validation: ドメインルールを適用
- Dependency Injection: TodoRepositoryインターフェースとnanoidクライアントをコンストラクタで注入（Laravelのサービスコンテナが自動解決）
- NanoID Generation: `Hidehalo\Nanoid\Client`を使用してnanoidを明示的に生成し、エンティティにセット
- Service Container Binding: `AppServiceProvider`で`TodoRepository`を`EloquentTodoRepository`にバインディング
- Risks: なし

#### TodoRepository

| Field | Detail |
|-------|--------|
| Intent | Todoデータの永続化を抽象化するリポジトリ |
| Requirements | FR-1, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- Todoエンティティの永続化と取得
- データベースアクセスの詳細を隠蔽
- インターフェースと実装を分離（依存性逆転の原則）
- 純粋なドメインエンティティとEloquentモデルの間の変換を担当

**Dependencies**
- Inbound: Todo Entity — 永続化対象のエンティティ（純粋なドメインエンティティ） (Criticality: P0)
- Outbound: Database — データの永続化 (Criticality: P0)
- External: Eloquent ORM — データベース操作 (Criticality: P0)

**Contracts**: Service [X] / API [ ] / Event [ ] / Batch [ ] / State [ ]

##### Service Interface
```php
interface TodoRepository {
  save(Todo $todo): Todo;
  findById(TodoId $id): ?Todo;
}

class EloquentTodoRepository implements TodoRepository {
  public function __construct(
    private \App\Models\Todo $model
  ) {}
  
  public function save(Todo $todo): Todo {
    // 純粋なドメインエンティティ（バリューオブジェクト含む）をEloquentモデルに変換して保存
    // 保存後、Eloquentモデルを純粋なドメインエンティティ（バリューオブジェクト含む）に変換して返す
  }
  
  public function findById(TodoId $id): ?Todo {
    // Eloquentモデルから取得し、純粋なドメインエンティティ（バリューオブジェクト含む）に変換して返す
  }
}
```
- Preconditions: 有効なTodoエンティティ（純粋なドメインエンティティ）が提供される
- Postconditions: Todoエンティティがデータベースに保存され、純粋なドメインエンティティとして返される
- Invariants: エンティティの整合性が保たれ、ドメイン層とインフラストラクチャ層が適切に分離される

**Implementation Notes**
- Location: `app/Infrastructure/Todo/Repositories/EloquentTodoRepository.php`
- Integration: インターフェースをドメイン層に定義し、実装をインフラストラクチャ層に配置
- Validation: エンティティの整合性を確保
- Dependency Injection: Eloquentモデル（`App\Models\Todo`）への依存は実装クラス内で解決
- Entity Mapping: 純粋なドメインエンティティ（`App\Domain\Todo\Entities\Todo`）とEloquentモデル（`App\Models\Todo`）の間の変換を実装
- Service Container Binding: `AppServiceProvider`で`TodoRepository`を`EloquentTodoRepository`にバインディング（依存性逆転の原則）
- Risks: なし

#### Todo Entity

| Field | Detail |
|-------|--------|
| Intent | Todoドメインエンティティ（純粋なドメインエンティティ） |
| Requirements | DR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- Todoドメインのビジネスルールを表現
- 属性はすべてイミュータブルなバリューオブジェクトとして実装
- 属性: `id` (TodoId), `title` (TodoTitle), `completed` (TodoCompleted), `createdAt` (CreatedAt), `updatedAt` (UpdatedAt)
- `completed`のデフォルト値は`false`
- ドメインルールの実装（例: タイトルは必須）
- Eloquentモデルへの依存を持たない純粋なドメインエンティティ

**Dependencies**
- Inbound: バリューオブジェクト（TodoId, TodoTitle, TodoCompleted, CreatedAt, UpdatedAt） (Criticality: P0)
- Outbound: - |
- External: - |

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Domain/Todo/Entities/Todo.php`
- Integration: ドメイン層の純粋なPHPクラスとして実装（Eloquentへの依存なし）
- Value Objects: 各属性はイミュータブルなバリューオブジェクトとして実装（`app/Domain/Todo/ValueObjects/`）
- Validation: ドメインルールをバリューオブジェクト内で実装
- Entity Mapping: EloquentTodoRepositoryがEloquentモデル（`App\Models\Todo`）との変換を担当
- Risks: なし

#### Value Objects

Todoエンティティの各属性はイミュータブルなバリューオブジェクトとして実装される。

##### TodoId

| Field | Detail |
|-------|--------|
| Intent | Todo IDのバリューオブジェクト（nanoid） |
| Requirements | DR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- nanoid（文字列型）をラップするイミュータブルなバリューオブジェクト
- 値による等価性比較
- 不変性を保証

**Dependencies**
- Inbound: nanoid文字列 (Criticality: P0)
- Outbound: - |
- External: - |

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Domain/Todo/ValueObjects/TodoId.php`
- Integration: イミュータブルなバリューオブジェクトとして実装
- Validation: nanoid形式の検証
- Risks: なし

##### TodoTitle

| Field | Detail |
|-------|--------|
| Intent | Todoタイトルのバリューオブジェクト |
| Requirements | DR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- タイトル文字列をラップするイミュータブルなバリューオブジェクト
- 必須チェック（空文字列不可）
- 最大255文字の制約
- 値による等価性比較
- 不変性を保証

**Dependencies**
- Inbound: タイトル文字列 (Criticality: P0)
- Outbound: - |
- External: - |

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Domain/Todo/ValueObjects/TodoTitle.php`
- Integration: イミュータブルなバリューオブジェクトとして実装
- Validation: 必須チェック、最大255文字の制約を実装
- Risks: なし

##### TodoCompleted

| Field | Detail |
|-------|--------|
| Intent | Todo完了状態のバリューオブジェクト |
| Requirements | DR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- 完了状態（boolean）をラップするイミュータブルなバリューオブジェクト
- デフォルト値は`false`
- 値による等価性比較
- 不変性を保証

**Dependencies**
- Inbound: boolean値 (Criticality: P0)
- Outbound: - |
- External: - |

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Domain/Todo/ValueObjects/TodoCompleted.php`
- Integration: イミュータブルなバリューオブジェクトとして実装
- Validation: boolean値の検証
- Risks: なし

##### CreatedAt / UpdatedAt

| Field | Detail |
|-------|--------|
| Intent | 作成日時・更新日時のバリューオブジェクト |
| Requirements | DR-2, NFR-3 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- 日時（timestamp）をラップするイミュータブルなバリューオブジェクト
- タイムゾーン情報を含む（ISO 8601形式で文字列変換）
- 値による等価性比較
- 不変性を保証

**Dependencies**
- Inbound: 日時値 (Criticality: P0)
- Outbound: - |
- External: - |

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Domain/Todo/ValueObjects/CreatedAt.php`, `app/Domain/Todo/ValueObjects/UpdatedAt.php`
- Integration: イミュータブルなバリューオブジェクトとして実装
- Validation: 日時形式の検証
- Timezone: タイムゾーン情報を含む（`toIso8601String()`で文字列変換）
- Risks: なし

### Frontend

#### TodoForm

| Field | Detail |
|-------|--------|
| Intent | Todo追加フォームのUIコンポーネント |
| Requirements | UI-1 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- タイトル入力欄と送信ボタンを表示
- バリデーションエラーを表示
- 追加成功時にフィードバックを表示
- 追加後、フォームをリセット

**Dependencies**
- Inbound: Inertia.js Form — フォーム送信の処理 (Criticality: P0)
- Outbound: Wayfinder — ルーティングの型安全性 (Criticality: P0)
- External: React 19 — UIコンポーネントのレンダリング (Criticality: P0)

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `resources/js/pages/todos/create.tsx`（または既存のダッシュボードページに統合）
- Integration: Inertia.js v2の`<Form>`コンポーネントを使用し、Wayfinderでルーティングを指定
- Validation: Inertia.jsが自動的にバリデーションエラーを表示
- Risks: なし

### Database

#### Eloquent Model

| Field | Detail |
|-------|--------|
| Intent | データベースアクセスのためのEloquentモデル |
| Requirements | DR-1, DR-2 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- データベーステーブル`todos`へのアクセスを提供
- Eloquent ORMの機能を使用
- 主キーはnanoid（文字列型）を使用
- nanoidはサービスレイヤーで生成されるため、Eloquentモデルでは自動生成しない
- マスアサインメント可能な属性: `id`, `title`, `completed`
- `completed`のデフォルト値は`false`
- 純粋なドメインエンティティとは分離されたインフラストラクチャ層のコンポーネント

**Dependencies**
- Inbound: - |
- Outbound: Database — データの永続化 (Criticality: P0)
- External: Eloquent ORM — データベース操作 (Criticality: P0)

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `app/Models/Todo.php`（既存の`app/Models/`構造に従う）
- Integration: Eloquentモデルとして実装（`HasNanoId`トレイトは使用しない - nanoidはサービスレイヤーで生成）
- Entity Mapping: EloquentTodoRepositoryがこのEloquentモデルと純粋なドメインエンティティ（`App\Domain\Todo\Entities\Todo`）の間の変換を担当
- Validation: データベース制約とマイグレーションで整合性を確保
- Risks: なし

#### Migration

| Field | Detail |
|-------|--------|
| Intent | Todoテーブルのデータベーススキーマ定義 |
| Requirements | DR-1 |
| Owner / Reviewers | - |

**Responsibilities & Constraints**
- `todos`テーブルを作成
- カラム: `id` (string, nanoid, primary key), `title` (string, max 255, not null), `completed` (boolean, default false), `created_at`, `updated_at` (timestamps with timezone)
- `primaryNanoId()`メソッド（`cbenjafield/laravel-nano-ids`パッケージから提供）を使用してnanoid主キーを定義
- `timestampsTz()`メソッドを使用してタイムゾーン情報を含むタイムスタンプカラムを定義
- 注: nanoidの生成はサービスレイヤーで行うため、マイグレーションではカラム定義のみ

**Dependencies**
- Inbound: - |
- Outbound: Database — テーブルの作成 (Criticality: P0)
- External: Laravel Migration — マイグレーションの実行 (Criticality: P0)

**Contracts**: Service [ ] / API [ ] / Event [ ] / Batch [ ] / State [ ]

**Implementation Notes**
- Location: `database/migrations/YYYY_MM_DD_HHMMSS_create_todos_table.php`
- Integration: Laravelのマイグレーションファイルとして実装し、`primaryNanoId()`メソッド（`cbenjafield/laravel-nano-ids`パッケージから提供）を使用
- Timestamps: `timestampsTz()`メソッドを使用してタイムゾーン情報を含むタイムスタンプカラム（PostgreSQLの`timestamptz`型）を定義
- NanoID Generation: nanoidの生成はサービスレイヤー（CreateTodoService）で行うため、マイグレーションではカラム定義のみ
- Validation: データベース制約で整合性を確保
- Risks: なし

## Data Models

### Domain Model

Todoエンティティは以下の属性を持つ（すべてイミュータブルなバリューオブジェクト）:
- `id`: TodoIdバリューオブジェクト（nanoid, string型）
- `title`: TodoTitleバリューオブジェクト（string, 最大255文字, 必須）
- `completed`: TodoCompletedバリューオブジェクト（boolean, デフォルトfalse）
- `createdAt`: CreatedAtバリューオブジェクト（timestamp with timezone）
- `updatedAt`: UpdatedAtバリューオブジェクト（timestamp with timezone）

**ビジネスルール**:
- タイトルは必須（TodoTitleバリューオブジェクト内で検証）
- タイトルは最大255文字（TodoTitleバリューオブジェクト内で検証）
- 作成時、`completed`は`false`がデフォルト（TodoCompletedバリューオブジェクト）

**バリューオブジェクト**:
- すべてのバリューオブジェクトはイミュータブル（不変）
- バリューオブジェクト内でドメインルールを実装
- 等価性は値による比較（値が同じなら等しい）

### Logical Data Model

**Structure Definition**:
- エンティティ: `Todo`
- 属性:
  - `id`: 主キー（nanoid, string型）
  - `title`: タイトル（string, max 255, not null）
  - `completed`: 完了状態（boolean, default false）
  - `created_at`: 作成日時（timestamp with timezone）
  - `updated_at`: 更新日時（timestamp with timezone）

**Consistency & Integrity**:
- トランザクション境界: 単一のTodo作成操作は1トランザクション内で実行
- カスケードルール: なし（他のテーブルへの外部キーなし）
- 時間的側面: `created_at`と`updated_at`は自動的に管理

### Physical Data Model

**テーブル定義**:
```sql
CREATE TABLE todos (
    id VARCHAR(21) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP WITH TIME ZONE,
    updated_at TIMESTAMP WITH TIME ZONE
);
```

**インデックス**:
- 主キー: `id` (nanoid, デフォルト長21文字)
- 将来的な拡張: `completed`カラムにインデックスを追加する可能性（一覧表示機能追加時）

**注記**: nanoidはURL-safeで、セキュアなランダムIDを生成する。デフォルトで21文字の長さを使用。

### Data Contracts & Integration

**API Data Transfer**
- リクエストスキーマ:
  ```json
  {
    "title": "string (required, max 255)"
  }
  ```
- バリデーションルール: `title`は必須、文字列型、最大255文字
- シリアライゼーション形式: JSON

**Cross-Service Data Management**
- 単一データベース内の操作のため、分散トランザクションは不要

## Error Handling

### Error Strategy

- **ユーザーエラー（4xx）**: バリデーションエラー（422） → フィールドレベルのエラーメッセージを表示
- **システムエラー（5xx）**: サーバーエラー → Inertia.jsが自動的にエラーハンドリング

### Error Categories and Responses

**User Errors** (4xx):
- **422 Unprocessable Entity**: バリデーションエラー → フィールドレベルのエラーメッセージを表示（Inertia.jsが自動処理）

**System Errors** (5xx):
- **500 Internal Server Error**: サーバーエラー → Inertia.jsが自動的にエラーハンドリング

### Monitoring

- Laravelのログにエラーを記録
- 将来的にエラートラッキングサービス（Sentry等）を統合する可能性

## Testing Strategy

### Unit Tests
- StoreTodoRequestのバリデーションルールのテスト
- Todo Entityのドメインルールのテスト
- CreateTodoServiceのユースケースのテスト
- TodoRepositoryのインターフェースのテスト（モックを使用）

### Integration Tests
- TodoControllerの`store`メソッドのテスト（バリデーション成功/失敗）
- CreateTodoServiceとTodoRepositoryの統合テスト
- データベースへの保存のテスト

### E2E/UI Tests
- Todo追加フォームの表示テスト
- タイトル入力と送信のテスト
- バリデーションエラーの表示テスト
- 追加成功時のフィードバック表示テスト

## Security Considerations

- **CSRF保護**: Laravelのデフォルトで有効（Inertia.jsが自動処理）
- **入力サニタイゼーション**: Laravelのバリデーションで実施
- **認証**: 認証不要のエンドポイント（要件通り）
- **将来的な拡張**: スパム対策としてレート制限を検討

## Performance & Scalability

- **目標メトリクス**: Todo追加操作は1秒以内に完了（要件NFR-1）
- **測定戦略**: 通常のネットワーク環境下でテスト
- **スケーリングアプローチ**: シンプルなCRUD操作のため、現時点では特別な最適化は不要
- **キャッシュ戦略**: 現時点では不要
