# Testing Standards

## Philosophy

**テスト駆動開発（TDD）と動作検証重視**

- 動作をテストし、実装ではなく振る舞いを検証
- 高速で信頼性の高いテストを優先、脆いモックは最小化
- クリティカルパスを深くカバー、100%カバレッジの追求よりも幅広いカバレッジ

## Test Framework

**Pest（PHP） + Playwright（E2E）**

- **Backend**: Pest 4（PHPテストフレームワーク）
- **E2E**: Playwright（ブラウザ自動化テスト）
- **テスト実行**: `php artisan test`（Pest）、`npx playwright test`（Playwright）

## Organization

### Directory Structure

```
tests/
├── Feature/          # 機能テスト（HTTPリクエスト、データベース操作）
│   ├── Auth/        # 認証機能のテスト
│   └── Settings/    # 設定機能のテスト
├── Unit/            # ユニットテスト（単一クラス、モック依存）
│   └── Domain/      # ドメイン層のテスト（バリューオブジェクト等）
└── TestCase.php     # ベーステストケース

e2e/                 # E2Eテスト（Playwright）
└── *.spec.ts        # E2Eテストファイル
```

### Naming Conventions

- **テストファイル**: `*Test.php`（Pest）、`*.spec.ts`（Playwright）
- **テスト関数**: `test('説明', function () { ... })` または `it('説明', function () { ... })`
- **テストメッセージ**: 日本語で記述（ドメイン層のテスト）、英語も可（機能テスト）

## Test Types

### Unit Tests (`tests/Unit/`)

**目的**: 単一のクラスや関数をテスト、依存関係はモック

**特徴**:
- データベースアクセスなし
- 外部依存をモック
- 高速実行
- 例: バリューオブジェクト、ユーティリティ関数

**例**:
```php
test('有効なnanoid文字列からTodoIdを作成できる', function () {
    $nanoid = 'V1StGXR8_Z5jdHi6B-myT';
    $todoId = TodoId::fromString($nanoid);

    expect($todoId->value())->toBe($nanoid);
});
```

### Feature Tests (`tests/Feature/`)

**目的**: HTTPリクエストからレスポンスまでのフローをテスト

**特徴**:
- `RefreshDatabase`トレイトを使用（データベースをリセット）
- ファクトリーを使用してテストデータを作成
- `actingAs()`でユーザー認証をシミュレート
- LaravelのHTTPアサーションを使用（`assertStatus`, `assertRedirect`等）

**例**:
```php
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('users can authenticate using the login screen', function () {
    $user = User::factory()->withoutTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});
```

### E2E Tests (`e2e/`)

**目的**: ブラウザを通じた完全なユーザーフローのテスト

**特徴**:
- Playwrightを使用
- 実際のブラウザで実行（Chromium, Firefox, WebKit）
- 最小限のモック、実際の環境に近い状態でテスト

## Test Structure

### Pest Test Pattern

```php
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class); // Featureテストのみ

test('説明', function () {
    // Arrange: テストデータの準備
    $user = User::factory()->create();
    
    // Act: テスト対象の実行
    $response = $this->actingAs($user)->get(route('dashboard'));
    
    // Assert: 結果の検証
    $response->assertStatus(200);
    expect($user->name)->toBe('Test User');
});
```

### Assertions

**Pest Expectations**:
- `expect($value)->toBe($expected)`: 厳密な等価性
- `expect($value)->toEqual($expected)`: 値による等価性（オブジェクト）
- `expect($value)->toBeTrue()` / `toBeFalse()`: 真偽値
- `expect(fn () => ...)->toThrow(Exception::class)`: 例外の検証

**Laravel HTTP Assertions**:
- `assertStatus(200)`: HTTPステータスコード
- `assertRedirect($route)`: リダイレクト
- `assertSessionHasNoErrors()`: セッションエラーなし
- `assertAuthenticated()` / `assertGuest()`: 認証状態

## Mocking & Data

### Factories

**Eloquentファクトリーを使用**:
- `User::factory()->create()`: ユーザーを作成
- `User::factory()->withoutTwoFactor()->create()`: カスタム状態
- `User::factory()->unverified()->create()`: 未検証ユーザー

**パターン**: ファクトリーのカスタム状態を活用し、テストデータを意図的に作成

### Database

**RefreshDatabaseトレイト**:
- Featureテストで使用（`uses(\Illuminate\Foundation\Testing\RefreshDatabase::class)`)
- 各テスト前にデータベースをリセット
- テスト間のデータ汚染を防止

### Authentication

**actingAs()メソッド**:
- `$this->actingAs($user)`: ユーザーとして認証
- 認証が必要なエンドポイントのテストで使用

## DDD Testing Patterns

### Value Objects

**イミュータブルなバリューオブジェクトのテスト**:
- 値による等価性比較をテスト
- 不正な値での例外発生をテスト
- 文字列変換をテスト

**例**:
```php
test('同じ値を持つ2つのTodoIdインスタンスは等しい', function () {
    $nanoid = 'V1StGXR8_Z5jdHi6B-myT';
    $todoId1 = TodoId::fromString($nanoid);
    $todoId2 = TodoId::fromString($nanoid);

    expect($todoId1)->toEqual($todoId2);
    expect($todoId1->equals($todoId2))->toBeTrue();
});
```

## Running Tests

### Commands

```bash
# すべてのテストを実行
php artisan test

# 特定のテストファイルを実行
php artisan test tests/Feature/Auth/AuthenticationTest.php

# フィルターでテストを実行
php artisan test --filter=TodoIdTest

# E2Eテストを実行
npx playwright test
```

## Best Practices

1. **テストメッセージ**: 日本語で記述（ドメイン層）、英語も可（機能テスト）
2. **AAAパターン**: Arrange（準備）→ Act（実行）→ Assert（検証）
3. **ファクトリー優先**: 手動でのデータ作成ではなく、ファクトリーを使用
4. **RefreshDatabase**: Featureテストでは必ず使用
5. **モック最小化**: 外部依存のみをモック、システム内部はモックしない
6. **テストの独立性**: 各テストは独立して実行可能であること

---
_updated_at: 2025-12-20_
_Focus on patterns and decisions. Tool-specific config lives elsewhere._
