# Todo追加機能 - 実装ギャップ分析

## 分析サマリー

- **スコープ**: 認証不要のTodo追加機能を実装するため、新規モデル・コントローラー・UIコンポーネントが必要
- **主なギャップ**: Todoモデル、マイグレーション、コントローラー、ルート、UIページ/コンポーネントが全て未実装
- **既存パターン活用**: Inertia.jsのFormコンポーネント、Wayfinderルートヘルパー、FormRequestバリデーション、既存UIコンポーネントをそのまま利用可能
- **実装アプローチ**: ✅ **Option B（新規コンポーネント作成）を採用**。既存のSettingsコントローラー構造を参考に、Todo専用のコントローラーとページを作成
- **複雑度**: 低（S: 1-3日）。既存パターンに従うだけで実装可能

## ドキュメントステータス

この分析は`.kiro/settings/rules/gap-analysis.md`のフレームワークに基づいて実施されました。

## 現状調査

### 既存のアセットとパターン

#### バックエンド構造
- **コントローラー**: `app/Http/Controllers/`に配置、`Controller`基底クラスを継承
  - 例: `Settings/ProfileController.php`, `Settings/PasswordController.php`
  - Inertia.jsを使用してページをレンダリング（`Inertia::render()`）
- **フォームリクエスト**: `app/Http/Requests/`に配置、`FormRequest`を継承
  - 例: `Settings/ProfileUpdateRequest.php`
  - `rules()`メソッドでバリデーションルールを定義
- **モデル**: `app/Models/`に配置、Eloquentモデル
  - 例: `User.php` - `HasFactory`, `Notifiable`トレイトを使用
- **マイグレーション**: `database/migrations/`に配置
  - 命名規則: `YYYY_MM_DD_HHMMSS_description.php`
- **ルート**: `routes/web.php`, `routes/settings.php`に分割
  - ルート名は`->name()`で定義（例: `profile.edit`, `profile.update`）

#### フロントエンド構造
- **ページコンポーネント**: `resources/js/pages/`に配置
  - ファイル名がルート名に対応（例: `dashboard.tsx` → `/dashboard`）
  - `default export`でページコンポーネントをエクスポート
- **UIコンポーネント**: `resources/js/components/ui/`にプリミティブコンポーネント
  - `Input`, `Button`, `Label`, `InputError`などが利用可能
- **レイアウト**: `resources/js/layouts/`に配置
  - `AppLayout`がアプリケーション用レイアウト（サイドバー、ヘッダー含む）
- **ルーティング**: Wayfinderを使用
  - `@/routes`からルートヘルパーをインポート
  - `store.form()`, `ProfileController.update.form()`などのフォームヘルパーが利用可能

#### フォーム処理パターン
```typescript
// 典型的なフォーム実装パターン
<Form
    {...store.form()}  // Wayfinderのフォームヘルパー
    resetOnSuccess={['field1', 'field2']}
    className="space-y-6"
>
    {({ processing, errors, recentlySuccessful }) => (
        <>
            <Input name="field" />
            <InputError message={errors.field} />
            <Button disabled={processing}>Submit</Button>
        </>
    )}
</Form>
```

#### コントローラーパターン
```php
// 典型的なコントローラー実装
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([...]);
    // モデル作成
    return back(); // または to_route()
}
```

### 命名規則と規約

- **PHPファイル**: PascalCase（例: `ProfileController.php`）
- **TypeScriptファイル**: kebab-case（例: `app-header.tsx`）
- **Reactコンポーネント**: PascalCase（例: `AppHeader`）
- **ルート名**: kebab-case（例: `profile.edit`）
- **インポート**: 絶対パス（`@/`エイリアス）を優先

## 要件とのギャップ分析

### 要件から技術的ニーズへのマッピング

| 要件ID | 技術的ニーズ | 現状 | ギャップ |
|--------|------------|------|---------|
| FR-1 | Todoモデル | ❌ 存在しない | **Missing** |
| FR-1 | todosテーブルマイグレーション | ❌ 存在しない | **Missing** |
| FR-1 | Todo作成コントローラー | ❌ 存在しない | **Missing** |
| FR-1 | Todo作成ルート | ❌ 存在しない | **Missing** |
| FR-1 | Todo作成FormRequest | ❌ 存在しない | **Missing** |
| UI-1 | Todo追加ページ/コンポーネント | ❌ 存在しない | **Missing** |
| API-1 | POST `/todos` エンドポイント | ❌ 存在しない | **Missing** |
| NFR-2 | CSRF対策 | ✅ Laravel標準で自動対応 | **Available** |
| NFR-2 | 入力値サニタイゼーション | ✅ Eloquent/FormRequestで自動対応 | **Available** |

### 詳細ギャップ分析

#### 1. データモデル層

**Missing**: Todoモデルとマイグレーション

- **必要なもの**:
  - `app/Models/Todo.php` - Eloquentモデル
  - `database/migrations/YYYY_MM_DD_HHMMSS_create_todos_table.php` - テーブル作成マイグレーション
- **既存パターン**: `User`モデルとマイグレーションを参考に実装可能
- **制約**: なし。標準的なLaravelパターンに従う

#### 2. コントローラー層

**Missing**: Todoコントローラー

- **必要なもの**:
  - `app/Http/Controllers/TodoController.php` または `app/Http/Controllers/TodosController.php`
  - `store()`メソッドでTodo作成を処理
- **既存パターン**: `Settings/ProfileController.php`の`update()`メソッドを参考
- **制約**: 認証不要のため、`auth`ミドルウェアは使用しない

#### 3. フォームリクエスト層

**Missing**: Todo作成用FormRequest

- **必要なもの**:
  - `app/Http/Requests/TodoStoreRequest.php` または類似名
  - `title`フィールドのバリデーション（required, string, max:255）
- **既存パターン**: `Settings/ProfileUpdateRequest.php`を参考
- **制約**: なし

#### 4. ルーティング層

**Missing**: Todo作成ルート

- **必要なもの**:
  - `routes/web.php`または新規`routes/todos.php`にPOSTルートを追加
  - ルート名: `todos.store`（RESTful規約に従う）
- **既存パターン**: `routes/settings.php`の構造を参考
- **制約**: 認証不要のため、`auth`ミドルウェアは使用しない

#### 5. フロントエンドUI層

**Missing**: Todo追加ページ/コンポーネント

- **必要なもの**:
  - `resources/js/pages/todos/create.tsx` または `resources/js/pages/todos/index.tsx`
  - または既存ページ（`dashboard.tsx`）にフォームを追加
- **既存パターン**: `resources/js/pages/settings/profile.tsx`のフォーム実装を参考
- **利用可能なコンポーネント**: `Input`, `Button`, `Label`, `InputError`, `Form`（Inertia.js）
- **制約**: 要件では「ダッシュボードページまたは専用のTodoページに配置」とあるため、どちらでも可

#### 6. 型定義

**Missing**: Todo型定義

- **必要なもの**:
  - `resources/js/types/index.d.ts`に`Todo`インターフェースを追加
- **既存パターン**: `User`インターフェースを参考
- **制約**: なし

## 実装アプローチの評価

### Option A: 既存コンポーネントの拡張

**検討内容**: 既存の`dashboard.tsx`にTodo追加フォームを追加

**評価**:
- ✅ 最小限の変更で実装可能
- ✅ 既存のダッシュボードページを活用
- ❌ ダッシュボードページが複雑になる可能性
- ❌ 将来的にTodo機能が拡張される場合、分離が必要になる

**結論**: 要件では「ダッシュボードページまたは専用のTodoページに配置」とあるため、短期的には有効。ただし、将来的な拡張を考慮すると推奨しない。

### Option B: 新規コンポーネントの作成（✅ 採用決定）

**検討内容**: Todo専用のコントローラー、ルート、ページを作成

**統合ポイント**:
- `routes/web.php`にTodoルートを追加
- `app/Http/Controllers/TodoController.php`を新規作成
- `resources/js/pages/todos/create.tsx`を新規作成（または`index.tsx`）
- 既存のUIコンポーネント（`Input`, `Button`, `Label`, `InputError`）を再利用

**責任範囲**:
- Todoコントローラー: Todo作成のみを担当（単一責任の原則）
- Todoページ: Todo追加フォームのみを担当
- 既存コンポーネントへの影響: なし

**結論**: **✅ 採用決定**。既存パターンに従い、クリーンな分離を実現。将来的な拡張（一覧表示、編集、削除など）にも対応しやすい。

### Option C: ハイブリッドアプローチ

**検討内容**: 初期はダッシュボードに追加、後で専用ページに移行

**評価**:
- ✅ 段階的な実装が可能
- ❌ リファクタリングコストが発生
- ❌ 要件では「ダッシュボードページまたは専用のTodoページ」とあるため、最初から専用ページを作成する方が効率的

**結論**: このケースでは不要。Option Bを最初から採用する方が効率的。

## 実装複雑度とリスク評価

### 工数: S (1-3日)

**根拠**:
- 既存パターンに完全に従う実装
- 新規ファイルは5-7個程度（モデル、マイグレーション、コントローラー、FormRequest、ルート、ページコンポーネント、型定義）
- 依存関係は既存のもののみ（Laravel、Inertia.js、React）
- 統合は既存パターンのコピー&ペーストで対応可能

### リスク: Low

**根拠**:
- 既存の確立されたパターンを使用
- 既知の技術スタック（Laravel、Inertia.js、React）
- 明確なスコープ（Todo追加のみ）
- 既存機能への影響なし（新規追加のみ）
- 認証不要のため、認証関連の複雑さなし

**潜在的なリスク**:
- Wayfinderのフォームヘルパーの動作確認が必要（軽微）
- 型定義の追加が必要（軽微）

## 設計フェーズへの推奨事項

### 採用アプローチ

**Option B: 新規コンポーネントの作成**を採用します。

**主な決定事項**:
1. **コントローラー配置**: `app/Http/Controllers/TodoController.php`（単数形）
2. **ルート配置**: `routes/web.php`に追加（認証不要のため）
3. **ページ配置**: `resources/js/pages/todos/create.tsx`（または`index.tsx`）
4. **ルート名**: RESTful規約に従い`todos.store`
5. **FormRequest名**: `TodoStoreRequest`

### 設計フェーズで検討すべき項目

1. **ページ配置の最終決定**:
   - 専用ページ（`/todos/create`）を作成するか
   - ダッシュボードページ（`/dashboard`）にフォームを追加するか
   - 要件では「ダッシュボードページまたは専用のTodoページ」とあるため、設計フェーズで決定

2. **成功時のリダイレクト先**:
   - 同じページに留まる（`back()`）
   - ダッシュボードにリダイレクト
   - 将来的なTodo一覧ページにリダイレクト（現時点では未実装）

3. **成功フィードバックの実装方法**:
   - Inertia.jsの`recentlySuccessful`を使用（既存パターン）
   - セッションフラッシュメッセージを使用

4. **型定義の詳細**:
   - `Todo`インターフェースの完全な定義
   - `SharedData`への追加が必要かどうか（現時点では不要）

### 研究が必要な項目

**なし**。既存パターンに完全に従うため、追加の研究は不要です。

## 既存パターンとの整合性

### 準拠するパターン

- ✅ Laravel標準のMVC構造
- ✅ Inertia.jsのページベースアーキテクチャ
- ✅ Wayfinderのルートヘルパーパターン
- ✅ FormRequestによるバリデーション
- ✅ Eloquentモデルの標準的な実装
- ✅ Reactコンポーネントの命名規則と構造

### 既存コードへの影響

**影響なし**。新規ファイルの追加のみで、既存コードへの変更は不要です。

## 次のステップ

1. **要件の承認**: このギャップ分析をレビューし、要件定義を承認
2. **設計フェーズ**: `/kiro/spec-design todo-add`を実行して技術設計ドキュメントを作成
3. **実装フェーズ**: 設計承認後、`/kiro/spec-impl todo-add`で実装を開始

---

_分析実施日: 2025-01-27_  
_分析フレームワーク: `.kiro/settings/rules/gap-analysis.md`_
