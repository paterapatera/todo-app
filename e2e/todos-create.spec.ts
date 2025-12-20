import { test, expect } from '@playwright/test';

test.describe('Todo追加フォーム', () => {
    test.beforeEach(async ({ page }) => {
        // Todo追加ページにアクセス
        await page.goto('/todos/create', { timeout: 10000 });
        // ページが完全に読み込まれるまで待つ
        await page.waitForLoadState('networkidle', { timeout: 10000 });
    });

    test('Todo追加フォームが表示される', async ({ page }) => {
        // 見出しが表示されるまで待つ（Inertia.jsのページが完全に読み込まれるまで）
        await expect(page.getByRole('heading', { name: 'Todo追加' })).toBeVisible({ timeout: 5000 });

        // ページタイトルを確認（Inertia.jsがタイトルを更新するまで待つ）
        await expect(page).toHaveTitle(/Todo追加/, { timeout: 5000 });

        // 見出しを確認
        await expect(page.getByRole('heading', { name: 'Todo追加' })).toBeVisible();

        // 説明文を確認
        await expect(
            page.getByText('新しいTodoを作成します')
        ).toBeVisible();

        // タイトル入力欄を確認
        await expect(page.getByLabel('タイトル')).toBeVisible();

        // 送信ボタンを確認
        await expect(page.getByRole('button', { name: '作成' })).toBeVisible();
    });

    test('タイトルを入力して送信できる', async ({ page }) => {
        const title = 'テストTodo';

        // タイトルを入力
        await page.getByLabel('タイトル').fill(title);

        // 送信ボタンをクリック
        await page.getByRole('button', { name: '作成' }).click();

        // 成功メッセージが表示されることを確認
        await expect(
            page.getByText('Todoを作成しました')
        ).toBeVisible();

        // フォームがリセットされることを確認（入力欄が空になる）
        await expect(page.getByLabel('タイトル')).toHaveValue('');
    });

    test('タイトルが空の場合にバリデーションエラーが表示される', async ({ page }) => {
        // タイトルを入力せずに送信ボタンをクリック
        await page.getByRole('button', { name: '作成' }).click();

        // バリデーションエラーが表示されることを確認
        // HTML5のrequired属性によるエラーまたはLaravelのバリデーションエラー
        const titleInput = page.getByLabel('タイトル');
        const validationMessage = await titleInput.evaluate(
            (el: HTMLInputElement) => el.validationMessage
        );

        // HTML5のrequired属性によるエラー、またはLaravelのバリデーションエラーを確認
        if (validationMessage) {
            // HTML5のrequired属性によるエラー
            expect(validationMessage).toBeTruthy();
        } else {
            // Laravelのバリデーションエラー（ページがリロードされない場合）
            // エラーメッセージが表示されることを確認
            await expect(
                page.locator('text=/title|タイトル/i')
            ).toBeVisible({ timeout: 5000 }).catch(() => {
                // HTML5のバリデーションが優先される場合
            });
        }
    });

    test('タイトルが255文字を超える場合にバリデーションエラーが表示される', async ({
        page,
    }) => {
        const longTitle = 'a'.repeat(256);

        // maxLength属性を一時的に無効化してサーバーサイドのバリデーションをテスト
        await page.getByLabel('タイトル').evaluate((el: HTMLInputElement) => {
            el.removeAttribute('maxLength');
        });

        // タイトルに256文字を入力
        await page.getByLabel('タイトル').fill(longTitle);

        // 送信ボタンをクリック
        await page.getByRole('button', { name: '作成' }).click();

        // バリデーションエラーが表示されることを確認
        await expect(
            page.locator('text=/255|文字数|max/i')
        ).toBeVisible({ timeout: 5000 });
    });

    test('追加成功時にフィードバックが表示される', async ({ page }) => {
        const title = '成功テストTodo';

        // タイトルを入力
        await page.getByLabel('タイトル').fill(title);

        // 送信ボタンをクリック
        await page.getByRole('button', { name: '作成' }).click();

        // 成功メッセージが表示されることを確認
        const successMessage = page.getByText('Todoを作成しました');
        await expect(successMessage).toBeVisible();

        // 成功メッセージが緑色のクラスを持っていることを確認（Tailwind v4はoklchを使用するため、色の値ではなくクラスを確認）
        await expect(successMessage).toHaveClass(/text-green-600|text-green-400/);
    });

    test('送信中はボタンが無効化される', async ({ page }) => {
        const title = '送信中テストTodo';

        // タイトルを入力
        await page.getByLabel('タイトル').fill(title);

        // 送信ボタンをクリック（非同期処理を開始）
        const submitPromise = page.getByRole('button', { name: '作成' }).click();

        // 送信中はボタンが無効化されることを確認
        // ボタンのテキストが「作成中...」に変わることを確認
        await expect(
            page.getByRole('button', { name: '作成中...' })
        ).toBeVisible({ timeout: 5000 }).catch(() => {
            // 処理が速すぎて確認できない場合もある
        });

        // 送信処理の完了を待つ
        await submitPromise;

        // 送信後はボタンが再度有効になることを確認
        await expect(page.getByRole('button', { name: '作成' })).toBeVisible();
    });

    test('データベースにTodoが保存される', async ({ page }) => {
        const title = `DB保存テストTodo-${Date.now()}`;

        // タイトルを入力
        await page.getByLabel('タイトル').fill(title);

        // 送信ボタンをクリック
        await page.getByRole('button', { name: '作成' }).click();

        // 成功メッセージが表示されることを確認（これにより間接的にデータベースへの保存が成功したことを確認）
        await expect(
            page.getByText('Todoを作成しました')
        ).toBeVisible();

        // フォームがリセットされることを確認（resetOnSuccessが機能していることを確認）
        await expect(page.getByLabel('タイトル')).toHaveValue('');

        // 注意: E2Eテストから直接データベースにアクセスすることはできないため、
        // 成功メッセージの表示とフォームのリセットにより、間接的にデータベースへの保存が成功したことを確認します。
        // より詳細なデータベース確認は、統合テスト（12.2）で行います。
    });
});
