import TodoController from '@/actions/App/Presentation/Todo/TodoController';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Form, Head } from '@inertiajs/react';
import { Transition } from '@headlessui/react';
import { store } from '@/routes/todos';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Todo追加',
        href: store().url,
    },
];

export default function CreateTodo() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Todo追加" />

            <div className="p-8 space-y-6">
                <div>
                    <h1 className="text-2xl font-semibold">Todo追加</h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        新しいTodoを作成します
                    </p>
                </div>

                <Form
                    {...TodoController.store.form()}
                    resetOnSuccess
                    className="space-y-6"
                >
                    {({ processing, recentlySuccessful, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="title">タイトル</Label>

                                <Input
                                    id="title"
                                    className="mt-1 block w-full"
                                    name="title"
                                    required
                                    placeholder="Todoのタイトルを入力"
                                    maxLength={255}
                                />

                                <InputError
                                    className="mt-2"
                                    message={errors.title}
                                />
                            </div>

                            <div className="flex items-center gap-4">
                                <Button disabled={processing}>
                                    {processing ? '作成中...' : '作成'}
                                </Button>

                                <Transition
                                    show={recentlySuccessful}
                                    enter="transition ease-in-out"
                                    enterFrom="opacity-0"
                                    leave="transition ease-in-out"
                                    leaveTo="opacity-0"
                                >
                                    <p className="text-sm text-green-600 dark:text-green-400">
                                        Todoを作成しました
                                    </p>
                                </Transition>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </AppLayout>
    );
}
