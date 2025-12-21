# API Standards

## Philosophy

- **Inertia.jsベース**: 従来のREST APIではなく、Inertia.jsを使用したページベースのルーティング
- **予測可能な設計**: RESTfulなルート命名とHTTP動詞の使用
- **型安全性**: FormRequestによるバリデーション、TypeScriptによる型定義

## Routing Pattern

### Inertia.js Page-Based Routing

Inertia.jsを使用するため、APIエンドポイントではなく、ページコンポーネントを返すルートを定義。

**パターン**:
```php
// GET: ページ表示
Route::get('todos/create', [TodoController::class, 'create'])
    ->name('todos.create');

// POST: データ作成・更新
Route::post('todos', [TodoController::class, 'store'])
    ->name('todos.store');
```

### RESTful Naming

ルート名はRESTful規約に従う:
- `{resource}.create` - 作成フォーム表示
- `{resource}.store` - データ作成
- `{resource}.edit` - 編集フォーム表示
- `{resource}.update` - データ更新
- `{resource}.destroy` - データ削除

### Route Organization

ルートファイルは機能ごとに分割:
- `routes/web.php` - 公開ルート
- `routes/settings.php` - 設定関連ルート（認証必須）

## Controller Pattern

### Structure

```php
class TodoController extends Controller
{
    public function __construct(
        private CreateTodoService $createTodoService
    ) {}

    // ページ表示
    public function create(): Response
    {
        return Inertia::render('todos/create');
    }

    // データ処理
    public function store(StoreTodoRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->createTodoService->create($validated);
        
        return back();  // または to_route()
    }
}
```

### Response Types

- **ページ表示**: `Inertia\Response`（`Inertia::render()`）
- **リダイレクト**: `RedirectResponse`（`back()`, `to_route()`, `redirect()`）

### Dependency Injection

サービス層への依存はコンストラクタインジェクションで注入。

## Form Request Validation

### Pattern

```php
class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // または認証チェック
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
        ];
    }
}
```

### Usage

コントローラーで型安全にバリデーション済みデータを取得:

```php
public function store(StoreTodoRequest $request): RedirectResponse
{
    /** @var array{title: string} $validated */
    $validated = $request->validated();
    // $validatedは型安全
}
```

## Frontend Integration

### Wayfinder Route Helpers

Laravel Wayfinderを使用してルートヘルパーを生成。

**インポート**:
```typescript
import { store } from '@/routes/todos';
import TodoController from '@/actions/App/Http/Controllers/TodoController';
```

**使用**:
```typescript
// URL生成
<Link href={store().url}>Create Todo</Link>

// フォーム送信
<Form {...TodoController.store.form()}>
  {/* フォームフィールド */}
</Form>
```

### Form Pattern

```typescript
<Form
    {...TodoController.store.form()}  // Wayfinderのフォームヘルパー
    resetOnSuccess                    // 成功時にフォームをリセット
    className="space-y-6"
>
    {({ processing, recentlySuccessful, errors }) => (
        <>
            <Input name="title" />
            <InputError message={errors.title} />
            <Button disabled={processing}>Submit</Button>
            
            {recentlySuccessful && (
                <p>Success message</p>
            )}
        </>
    )}
</Form>
```

### Form Options

- **resetOnSuccess**: 成功時に指定フィールドをリセット（`resetOnSuccess={['password']}`）
- **disableWhileProcessing**: 処理中はフォームを無効化
- **preserveScroll**: スクロール位置を保持

## Status Codes & Redirects

### Success Responses

- **200 OK**: ページ表示（`Inertia::render()`）
- **302 Redirect**: リダイレクト（`back()`, `to_route()`, `redirect()`）

### Error Responses

- **422 Unprocessable Entity**: バリデーションエラー（FormRequestが自動処理）
- **401 Unauthorized**: 認証エラー（ミドルウェアが処理）
- **403 Forbidden**: 権限エラー

### Redirect Patterns

```php
// 前のページに戻る
return back();

// 名前付きルートにリダイレクト
return to_route('todos.create');

// URLにリダイレクト
return redirect('/dashboard');
```

## Authentication

### Middleware

ルートグループで認証ミドルウェアを適用:

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', ...)->name('dashboard');
});
```

### Public Routes

認証不要のルートはミドルウェアグループの外に定義:

```php
Route::get('todos/create', [TodoController::class, 'create'])
    ->name('todos.create');
```

## Error Handling

### Validation Errors

FormRequestのバリデーションエラーは自動的にInertia.jsに渡され、フロントエンドで表示:

```typescript
<InputError message={errors.title} />
```

### Session Flash Messages

セッションフラッシュメッセージを使用:

```php
return back()->with('status', 'Todo created successfully');
```

```typescript
const { status } = usePage().props;
{status && <p>{status}</p>}
```

## Type Safety

### Backend

- **FormRequest**: バリデーションルールによる型安全性
- **PHPStan Level 10**: 最高レベルの静的解析

### Frontend

- **TypeScript strict mode**: 型安全性を最大化
- **Wayfinder**: ルートヘルパーの型定義を自動生成

---
_updated_at: 2025-01-27_
_Focus on Inertia.js patterns, not traditional REST API conventions_
