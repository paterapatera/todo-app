# E2Eテスト実行ガイド

## 前提条件

1. **Laravelアプリケーションが起動している必要があります**
   ```bash
   # Sailを使用している場合
   vendor/bin/sail up -d
   
   # または通常のPHPサーバーを使用している場合
   php artisan serve
   ```

2. **Vite開発サーバーが起動している必要があります（重要）**
   ```bash
   # Vite開発サーバーを起動（別のターミナルで実行）
   vendor/bin/sail npm run dev
   
   # または、本番用にビルド
   vendor/bin/sail npm run build
   ```
   
   **注意**: Inertia.jsを使用している場合、Vite開発サーバーが起動していないと、Reactコンポーネントが正しく読み込まれません。

3. **Playwrightのブラウザがインストールされている必要があります（初回のみ）**
   ```bash
   npx playwright install
   ```

## E2Eテストの実行方法

### すべてのE2Eテストを実行

```bash
npx playwright test
```

### 特定のテストファイルを実行

```bash
# Todo追加フォームのテストのみ実行
npx playwright test e2e/todos-create.spec.ts
```

### 特定のテストケースを実行

```bash
# テスト名でフィルタリング
npx playwright test -g "Todo追加フォームが表示される"
```

### UIモードで実行（推奨）

```bash
# ブラウザを開いてテストを実行（デバッグに便利）
npx playwright test --ui
```

### ヘッドレスモードで実行（デフォルト）

```bash
# ブラウザを表示せずに実行（デフォルトの動作）
npx playwright test

# 明示的にヘッドレスモードを指定
npx playwright test --headed=false
```

**注意**: Playwrightはデフォルトでヘッドレスモードで実行されます。`playwright.config.ts`で`headless: true`が設定されています。

### ヘッドモードで実行（ブラウザを表示）

```bash
# ブラウザを表示して実行（デバッグに便利）
npx playwright test --headed
```

**注意**: `--headed`オプションを使用すると、`playwright.config.ts`の`headless: true`設定を上書きしてブラウザを表示します。

### 特定のブラウザで実行

```bash
# Chromiumのみ
npx playwright test --project=chromium

# Firefoxのみ
npx playwright test --project=firefox

# WebKit（Safari）のみ
npx playwright test --project=webkit
```

### デバッグモードで実行

```bash
# デバッグモードで実行（ステップ実行可能）
npx playwright test --debug
```

## テストレポートの確認

### HTMLレポートを表示

```bash
# テスト実行後、HTMLレポートを表示
npx playwright show-report
```

### トレースビューアーで確認

```bash
# 失敗したテストのトレースを表示
npx playwright show-trace trace.zip
```

## よくある問題と解決方法

### 1. アプリケーションに接続できない

**エラー**: `page.goto: net::ERR_CONNECTION_REFUSED`

**解決方法**:
- Laravelアプリケーションが起動していることを確認
- `playwright.config.ts`の`baseURL`が正しく設定されていることを確認
- ポート番号が正しいことを確認（デフォルトは80番ポート）

### 2. ページが表示されない

**エラー**: `Timeout waiting for page`

**解決方法**:
- フロントエンドアセットがビルドされていることを確認
- ブラウザのコンソールエラーを確認
- `--headed`オプションでブラウザを表示して確認

### 3. 要素が見つからない

**エラー**: `Locator not found`

**解決方法**:
- ページが完全に読み込まれるまで待つ
- `await page.waitForLoadState('networkidle')`を追加
- 要素のセレクターが正しいことを確認

## テストの構成

- **テストファイル**: `e2e/todos-create.spec.ts`
- **テストディレクトリ**: `e2e/`
- **設定ファイル**: `playwright.config.ts`
- **ベースURL**: `http://localhost`（`playwright.config.ts`で設定）

## 実行例

```bash
# 1. Laravelアプリケーションを起動
vendor/bin/sail up -d

# 2. フロントエンドアセットをビルド
vendor/bin/sail npm run build

# 3. E2Eテストを実行
npx playwright test e2e/todos-create.spec.ts

# 4. 結果を確認
npx playwright show-report
```

## 注意事項

- E2Eテストは実際のブラウザを使用するため、統合テストよりも時間がかかります
- テスト実行中は、Laravelアプリケーションが起動している必要があります
- データベースの状態は、テスト間で共有される可能性があります（必要に応じてテストデータをクリーンアップ）
