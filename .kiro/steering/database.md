# Database Standards

## Philosophy

- **ドメイン駆動設計（DDD）**: ドメイン層を純粋なPHPクラスとして実装し、Eloquentへの依存を排除
- **明示的な制約**: データベースレベルで整合性を保証（NOT NULL、UNIQUE、外部キー制約）
- **タイムゾーン対応**: タイムスタンプは常にタイムゾーン情報を含む

## Primary Keys

### Standard Auto-Increment IDs

標準的なLaravelテーブルでは、`$table->id()`を使用（bigint, auto increment）。

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    // ...
});
```

### Nanoid Primary Keys

一部のテーブルでは、nanoid（21文字のURL-safe文字列）を主キーとして使用。

**使用ケース**:
- 公開されるリソース（URLに含まれる可能性がある）
- 推測困難なIDが必要な場合

**実装**:
```php
Schema::create('todos', function (Blueprint $table) {
    $table->primaryNanoId('id');  // string型、21文字
    // ...
});
```

**パッケージ**: `cbenjafield/laravel-nano-ids`（マイグレーション用）、`hidehalo/nanoid-php`（生成用）

## Naming & Types

- **テーブル名**: `snake_case`、複数形（`users`, `todos`, `order_items`）
- **カラム名**: `snake_case`（`created_at`, `user_id`, `email_verified_at`）
- **外部キー**: `{table}_id`形式で`{table}.id`を参照
- **タイムスタンプ**: `timestampsTz()`を使用（タイムゾーン対応）

## Timestamps

**推奨**: `timestampsTz()`を使用してタイムゾーン情報を含める。

```php
$table->timestampsTz();  // created_at, updated_at (timestamp with timezone)
```

**従来の方法**: `timestamps()`も使用可能だが、タイムゾーン情報が含まれない。

## Migrations

### Naming Convention

Laravel標準の命名規則: `YYYY_MM_DD_HHMMSS_description.php`

例:
- `2025_12_20_033317_create_todos_table.php`
- `2025_08_26_100418_add_two_factor_columns_to_users_table.php`

### Structure

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_name', function (Blueprint $table) {
            // テーブル定義
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_name');
    }
};
```

### Best Practices

- **不変性**: 一度実行されたマイグレーションは変更しない
- **ロールバック**: `down()`メソッドで必ずロールバックを実装
- **小規模な変更**: 大きな変更は複数のマイグレーションに分割

## DDD Architecture Patterns

### Repository Pattern

ドメイン層とインフラストラクチャ層を分離するため、リポジトリパターンを使用。

**ドメイン層** (`app/Domain/{Feature}/Repositories/`):
- インターフェースのみを定義
- Eloquentへの依存なし

**インフラストラクチャ層** (`app/Infrastructure/{Feature}/Repositories/`):
- Eloquentモデルを使用して実装
- ドメインエンティティとEloquentモデルの変換を担当

**例**:
```php
// Domain層: インターフェース
interface TodoRepository
{
    public function save(Todo $todo): Todo;
    public function findById(TodoId $id): ?Todo;
}

// Infrastructure層: 実装
class EloquentTodoRepository implements TodoRepository
{
    public function save(Todo $todo): Todo
    {
        // Eloquentモデルへの変換と保存
        // ドメインエンティティへの変換
    }
}
```

### Entity-Model Conversion

リポジトリは、ドメインエンティティとEloquentモデルの間の変換を担当。

**パターン**:
- `toEntity()`: Eloquentモデル → ドメインエンティティ
- `toModel()`: ドメインエンティティ → Eloquentモデル（必要に応じて）

## Data Integrity

### Constraints

- **NOT NULL**: 必須カラムには明示的に指定
- **UNIQUE**: 一意性が必要なカラム（例: `email`）
- **外部キー制約**: リレーションシップの整合性を保証
- **デフォルト値**: 適切なデフォルト値を設定（例: `completed` → `false`）

### Validation Layers

- **データベース層**: 制約による最終的な防御
- **アプリケーション層**: FormRequestによるバリデーション
- **ドメイン層**: バリューオブジェクトによる値の検証

## Query Patterns

### Eloquent ORM

標準的なCRUD操作にはEloquent ORMを使用。

```php
$todo = Todo::find($id);
$todos = Todo::where('completed', false)->get();
```

### DDD Context

DDDアーキテクチャを使用する場合、Eloquentモデルへの直接アクセスは避け、リポジトリ経由でアクセス。

```php
// ❌ 避ける
$todo = Todo::find($id);

// ✅ 推奨
$todo = $repository->findById(TodoId::fromString($id));
```

### Performance

- **N+1問題**: `with()`や`load()`で関連データを事前読み込み
- **ページネーション**: 大量データには`paginate()`を使用
- **インデックス**: 頻繁に検索・ソートされるカラムにインデックスを設定

## Connection & Transactions

- **接続プール**: Laravelが自動的に管理
- **トランザクション**: 複数ステップの変更は`DB::transaction()`でラップ

```php
DB::transaction(function () {
    // 複数のデータベース操作
});
```

---
_updated_at: 2025-01-27_
_Focus on patterns and decisions, not exhaustive schema documentation_
