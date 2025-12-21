# Project Structure

## Organization Philosophy

**Laravel標準構造 + Inertia.jsページベースアーキテクチャ + DDD（ドメイン駆動設計）**

バックエンドはLaravelの標準的なMVC構造に従い、フロントエンドはInertia.jsのページベースアプローチを採用。機能ごとにページを分割し、コンポーネントは再利用可能なUI要素として分離。

複雑なドメインロジックを持つ機能では、ドメイン駆動設計（DDD）アーキテクチャを採用し、ドメイン層、アプリケーション層、インフラストラクチャ層、プレゼンテーション層に分離して実装する。

## Directory Patterns

### Backend (`app/`)

**Location**: `/app/`  
**Purpose**: Laravelアプリケーションロジック  
**Pattern**: PSR-4オートローディング

#### 標準Laravel構造

- `Http/Controllers/`: コントローラー（Inertia::render()でページを返す）
- `Http/Middleware/`: ミドルウェア（HandleInertiaRequestsで共有データを設定）
- `Http/Requests/`: フォームリクエストバリデーション
- `Actions/`: 単一責任のアクションクラス（例: Fortifyアクション）
- `Models/`: Eloquentモデル
- `Providers/`: サービスプロバイダー

#### DDDアーキテクチャ（複雑なドメインロジック用）

機能によっては、ドメイン駆動設計（DDD）パターンを採用：

- `Domain/{Feature}/`: ドメイン層
  - `Entities/`: 純粋なドメインエンティティ（Eloquentへの依存なし）
  - `ValueObjects/`: イミュータブルなバリューオブジェクト（`readonly class`）
- `Application/{Feature}/Services/`: アプリケーション層（ユースケース実装）
- `Infrastructure/{Feature}/Repositories/`: インフラストラクチャ層（リポジトリ実装）
- `Presentation/{Feature}/`: プレゼンテーション層（コントローラー、フォームリクエスト）

**パターン**: ドメイン層は純粋なPHPクラス（Eloquentへの依存なし）。インフラストラクチャ層のリポジトリがドメインエンティティとEloquentモデルの間の変換を担当。

### Frontend Pages (`resources/js/pages/`)

**Location**: `/resources/js/pages/`  
**Purpose**: Inertia.jsページコンポーネント（ルートに対応）  
**Pattern**: ファイル名がルート名に対応（例: `dashboard.tsx` → `/dashboard`）

- ページコンポーネントは`default export`
- レイアウトをインポートして使用
- 型定義は`resources/js/types/`からインポート

### Frontend Components (`resources/js/components/`)

**Location**: `/resources/js/components/`  
**Purpose**: 再利用可能なUIコンポーネント  
**Pattern**: 機能ごとにファイル分割、`ui/`サブディレクトリにプリミティブ

- `ui/`: Radix UIベースのプリミティブコンポーネント
- アプリ固有コンポーネント: ルート直下（例: `app-header.tsx`, `app-sidebar.tsx`）
- 命名: kebab-case（例: `app-logo.tsx`）

### Layouts (`resources/js/layouts/`)

**Location**: `/resources/js/layouts/`  
**Purpose**: ページレイアウトテンプレート  
**Pattern**: 認証用とアプリ用で分離

- `auth/`: 認証ページ用レイアウト（`auth-simple-layout.tsx`, `auth-split-layout.tsx`）
- `app-layout.tsx`: アプリケーション用レイアウト（サイドバー、ヘッダー含む）

### Hooks (`resources/js/hooks/`)

**Location**: `/resources/js/hooks/`  
**Purpose**: カスタムReactフック  
**Pattern**: `use-`プレフィックス

### Types (`resources/js/types/`)

**Location**: `/resources/js/types/`  
**Purpose**: TypeScript型定義  
**Pattern**: プロジェクト全体で共有される型

### Routes (`resources/js/routes/`)

**Location**: `/resources/js/routes/`  
**Purpose**: Laravel Wayfinderルートヘルパー  
**Pattern**: ルート名を関数としてエクスポート

### E2E Tests (`e2e/`)

**Location**: `/e2e/`  
**Purpose**: Playwright E2Eテスト  
**Pattern**: `.spec.ts`拡張子、`playwright.config.ts`で設定

## Naming Conventions

- **PHPファイル**: PascalCase（例: `ProfileController.php`）
- **TypeScriptファイル**: kebab-case（例: `app-header.tsx`）
- **Reactコンポーネント**: PascalCase（例: `AppHeader`）
- **関数/変数**: camelCase
- **定数**: UPPER_SNAKE_CASE

## Import Organization

```typescript
// 1. 外部ライブラリ
import { Link } from '@inertiajs/react';
import { LayoutGrid } from 'lucide-react';

// 2. 絶対パス（@/エイリアス）
import { AppShell } from '@/components/app-shell';
import { dashboard } from '@/routes';
import { type NavItem } from '@/types';

// 3. 相対パス
import AppLogo from './app-logo';
```

**Path Aliases**:
- `@/`: `resources/js/`にマッピング（`tsconfig.json`で設定）

## Code Organization Principles

1. **ページベースルーティング**: Inertia.jsのページコンポーネントがルートに対応
2. **コンポーネント分離**: UIプリミティブ（`ui/`）とアプリ固有コンポーネントを分離
3. **型安全性**: 共有型は`types/`に集約
4. **レイアウト再利用**: 認証とアプリで異なるレイアウトを使用
5. **絶対パス優先**: `@/`エイリアスでインポート（相対パスは同一ディレクトリ内のみ）
6. **アーキテクチャ選択**: シンプルな機能は標準Laravel構造、複雑なドメインロジックはDDDパターン

## Kiro Structure

- `.kiro/steering/`: プロジェクト知識（このファイルを含む）
- `.kiro/specs/`: 機能仕様（Spec-Driven Development）
- `.kiro/settings/`: テンプレートとルール（メタデータ、ドキュメント化しない）

---
_updated_at: 2025-12-20_
_Document patterns, not file trees. New files following patterns shouldn't require updates_

