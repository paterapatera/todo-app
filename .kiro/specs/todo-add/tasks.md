# Todo追加機能 - 実装タスク

## 1. 依存関係のインストールとセットアップ

- [x] 1.1 nanoidパッケージのインストール
  - `hidehalo/nanoid-php`パッケージをComposerでインストール
  - `cbenjafield/laravel-nano-ids`パッケージをComposerでインストール（マイグレーション用）
  - _Requirements: DR-1_

## 2. データベーススキーマの実装

- [x] 2.1 Todoテーブルのマイグレーション作成
  - `create_todos_table`マイグレーションファイルを作成
  - `primaryNanoId()`メソッドを使用してnanoid主キーを定義
  - `title`カラム（string, max 255, not null）を定義
  - `completed`カラム（boolean, default false）を定義
  - `created_at`と`updated_at`タイムスタンプを定義
  - マイグレーションを実行してテーブルを作成
  - _Requirements: DR-1_

## 3. ドメイン層：バリューオブジェクトの実装

- [x] 3.1 (P) TodoIdバリューオブジェクトの実装
  - TodoIdバリューオブジェクトクラスを作成（イミュータブル）
  - nanoid文字列を受け取り、検証する`fromString()`メソッドを実装
  - 値による等価性比較を実装
  - 値取得用の`value()`メソッドを実装
  - TodoIdバリューオブジェクトのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3_

- [x] 3.2 (P) TodoTitleバリューオブジェクトの実装
  - TodoTitleバリューオブジェクトクラスを作成（イミュータブル）
  - タイトル文字列を受け取り、必須チェックと最大255文字の制約を実装
  - 値による等価性比較を実装
  - 値取得用の`value()`メソッドを実装
  - TodoTitleバリューオブジェクトのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3, FR-1_

- [x] 3.3 (P) TodoCompletedバリューオブジェクトの実装
  - TodoCompletedバリューオブジェクトクラスを作成（イミュータブル）
  - boolean値を受け取り、検証する`fromBool()`メソッドを実装
  - 値による等価性比較を実装
  - 値取得用の`value()`メソッドを実装
  - TodoCompletedバリューオブジェクトのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3_

- [x] 3.4 (P) CreatedAtバリューオブジェクトの実装
  - CreatedAtバリューオブジェクトクラスを作成（イミュータブル）
  - 日時を受け取り、検証するメソッドを実装
  - `now()`静的メソッドを実装
  - 値による等価性比較を実装
  - 値取得用のメソッドを実装
  - CreatedAtバリューオブジェクトのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3_

- [x] 3.5 (P) UpdatedAtバリューオブジェクトの実装
  - UpdatedAtバリューオブジェクトクラスを作成（イミュータブル）
  - 日時を受け取り、検証するメソッドを実装
  - `now()`静的メソッドを実装
  - 値による等価性比較を実装
  - 値取得用のメソッドを実装
  - UpdatedAtバリューオブジェクトのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3_

## 4. ドメイン層：Todoエンティティの実装

- [x] 4.1 Todoエンティティの実装
  - Todoエンティティクラスを作成（純粋なドメインエンティティ）
  - コンストラクタでバリューオブジェクト（TodoId, TodoTitle, TodoCompleted, CreatedAt, UpdatedAt）を受け取る
  - 各属性のゲッターメソッドを実装
  - ドメインルールを実装
  - Todoエンティティのユニットテストを作成（TDD）
  - _Requirements: DR-2, NFR-3, FR-1_

## 5. インフラストラクチャ層：Eloquentモデルの実装

- [x] 5.1 Eloquentモデルの実装
  - Todo Eloquentモデルクラスを作成
  - `$incrementing = false`と`$keyType = 'string'`を設定
  - `$fillable`に`id`, `title`, `completed`を設定
  - `completed`のデフォルト値を`false`に設定
  - Eloquentモデルのユニットテストを作成（TDD）
  - _Requirements: DR-1, DR-2_

## 6. インフラストラクチャ層：リポジトリの実装

- [x] 6.1 TodoRepositoryインターフェースの実装
  - TodoRepositoryインターフェースを定義
  - `save(Todo $todo): Todo`メソッドを定義
  - `findById(TodoId $id): ?Todo`メソッドを定義
  - _Requirements: FR-1, NFR-3_

- [x] 6.2 EloquentTodoRepositoryの実装
  - EloquentTodoRepositoryクラスを作成し、TodoRepositoryインターフェースを実装
  - コンストラクタでEloquentモデル（`App\Models\Todo`）を注入
  - `save()`メソッドで純粋なドメインエンティティをEloquentモデルに変換して保存
  - `save()`メソッドで保存後、Eloquentモデルを純粋なドメインエンティティに変換して返す
  - `findById()`メソッドでEloquentモデルから取得し、純粋なドメインエンティティに変換して返す
  - EloquentTodoRepositoryの統合テストを作成（TDD）
  - _Requirements: FR-1, NFR-3_

## 7. アプリケーション層：サービスの実装

- [x] 7.1 CreateTodoServiceの実装
  - CreateTodoServiceクラスを作成
  - コンストラクタでTodoRepositoryインターフェースと`Hidehalo\Nanoid\Client`を注入
  - `create()`メソッドでnanoidを明示的に生成し、TodoIdバリューオブジェクトを作成
  - `create()`メソッドでバリューオブジェクト（TodoTitle, TodoCompleted, CreatedAt, UpdatedAt）を作成
  - `create()`メソッドでTodoエンティティを作成し、リポジトリを通じて永続化
  - CreateTodoServiceのユニットテストを作成（TDD）
  - _Requirements: FR-1_

## 8. プレゼンテーション層：バリデーションの実装

- [x] 8.1 StoreTodoRequestの実装
  - StoreTodoRequestクラスを作成
  - `authorize()`メソッドで`true`を返す（認証不要）
  - `rules()`メソッドで`title`のバリデーションルール（`required|string|max:255`）を定義
  - StoreTodoRequestのユニットテストを作成（TDD）
  - _Requirements: FR-1, NFR-2, NFR-3_

## 9. プレゼンテーション層：コントローラーの実装

- [x] 9.1 TodoControllerの実装
  - TodoControllerクラスを作成
  - コンストラクタでCreateTodoServiceを注入
  - `store()`メソッドでStoreTodoRequestを使用してバリデーション
  - `store()`メソッドでCreateTodoServiceを呼び出してTodoを作成
  - `store()`メソッドで成功時は`back()`でリダイレクト
  - TodoControllerの統合テストを作成（TDD）
  - _Requirements: FR-1, API-1_

## 10. サービスコンテナバインディングとルーティング

- [x] 10.1 サービスコンテナバインディングの設定
  - `AppServiceProvider`で`TodoRepository`インターフェースを`EloquentTodoRepository`にバインディング
  - _Requirements: FR-1_

- [x] 10.2 ルーティングの設定
  - `routes/web.php`にPOST `/todos`ルートを追加
  - TodoControllerの`store`メソッドにルーティング
  - 認証ミドルウェアを適用しない（認証不要）
  - _Requirements: FR-1, API-1_

- [x] 10.3 Wayfinderの型定義生成
  - `vendor/bin/sail artisan wayfinder:generate`を実行
  - 型定義が正しく生成されることを確認
  - _Requirements: API-1_

## 11. フロントエンド：Todo追加フォームの実装

- [x] 11.1 Todo追加ページの作成
  - `resources/js/pages/todos/create.tsx`を作成（または既存ページに統合）
  - Inertia.jsの`<Form>`コンポーネントを使用
  - タイトル入力欄を実装
  - 送信ボタンを実装
  - Wayfinderを使用してルーティングを指定
  - `resetOnSuccess`プロパティを設定してフォームをリセット
  - バリデーションエラーの表示を実装
  - 追加成功時のフィードバック表示を実装
  - _Requirements: UI-1, FR-1_

## 12. 統合テストとE2Eテスト

- [x] 12.1 エンドツーエンドテストの実装
  - Todo追加フォームの表示テスト
  - タイトル入力と送信のテスト
  - バリデーションエラーの表示テスト（タイトルが空の場合）
  - バリデーションエラーの表示テスト（タイトルが255文字を超える場合）
  - 追加成功時のフィードバック表示テスト
  - データベースへの保存確認テスト
  - _Requirements: FR-1, UI-1, API-1, NFR-3_

- [x] 12.2 統合テストの実装
  - TodoControllerの`store`メソッドの統合テスト（バリデーション成功/失敗）
  - CreateTodoServiceとTodoRepositoryの統合テスト
  - データベースへの保存の統合テスト
  - _Requirements: FR-1, API-1, NFR-3_

## 13. コード品質と最終確認

- [x] 13.1 コードフォーマットと静的解析
  - Laravel Pintを実行してコードフォーマットを適用
  - PHPStan（Larastan）を実行して静的解析を確認
  - TypeScriptの型チェックを実行
  - ESLintを実行してコード品質を確認
  - _Requirements: NFR-2_

- [x] 13.2 動作確認
  - ブラウザでTodo追加フォームが表示されることを確認
  - タイトルを入力してTodoを追加できることを確認
  - バリデーションエラーが適切に表示されることを確認
  - 追加成功時にフィードバックが表示されることを確認
  - データベースにTodoが保存されることを確認
  - _Requirements: FR-1, UI-1, API-1, NFR-3_
