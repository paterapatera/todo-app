# E2Eテスト実行手順

## 重要な前提条件

E2Eテストを実行するには、**2つのサーバーを起動する必要があります**：

1. **Laravelアプリケーションサーバー**
2. **Vite開発サーバー**（Inertia.jsを使用しているため必須）

## 実行手順

### 1. ターミナル1: Laravelアプリケーションを起動

```bash
# Sailを使用している場合
vendor/bin/sail up -d

# アプリケーションが起動していることを確認
curl http://localhost/todos/create
```

### 2. ターミナル2: Vite開発サーバーを起動

```bash
# Vite開発サーバーを起動（このターミナルは開いたままにしておく）
vendor/bin/sail npm run dev
```

**重要**: Vite開発サーバーが起動している間、このターミナルは開いたままにしておく必要があります。

### 3. ターミナル3: E2Eテストを実行

```bash
# Playwrightのブラウザをインストール（初回のみ）
npx playwright install chromium

# E2Eテストを実行
npx playwright test e2e/todos-create.spec.ts --project=chromium

# または、すべてのE2Eテストを実行
npx playwright test
```

## トラブルシューティング

### Vite開発サーバーが起動していない場合

**症状**: ページが「Laravel」というタイトルのまま、Reactコンポーネントが読み込まれない

**解決方法**:
1. Vite開発サーバーが起動していることを確認
2. `http://localhost:5173`にアクセスして、Viteが応答することを確認
3. ブラウザの開発者ツールでJavaScriptエラーを確認

### アプリケーションに接続できない場合

**症状**: `net::ERR_CONNECTION_REFUSED`エラー

**解決方法**:
1. Laravelアプリケーションが起動していることを確認
2. `playwright.config.ts`の`baseURL`が正しいことを確認（デフォルト: `http://localhost`）

### タイムアウトエラーが発生する場合

**症状**: テストがタイムアウトして失敗する

**解決方法**:
1. Vite開発サーバーが起動していることを確認
2. ネットワークが正常に動作していることを確認
3. タイムアウト時間を増やす（`playwright.config.ts`で設定）

## 実行例（完全な手順）

```bash
# ターミナル1: Laravelアプリケーションを起動
vendor/bin/sail up -d

# ターミナル2: Vite開発サーバーを起動（バックグラウンドで実行）
vendor/bin/sail npm run dev &

# ターミナル3: E2Eテストを実行
npx playwright test e2e/todos-create.spec.ts --project=chromium
```

## 注意事項

- E2Eテストは実際のブラウザを使用するため、統合テストよりも時間がかかります
- Vite開発サーバーが起動していないと、Inertia.jsのページが正しく読み込まれません
- テスト実行中は、両方のサーバーが起動している必要があります
