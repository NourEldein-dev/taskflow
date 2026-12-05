<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

interface Task {
    id: number;
    title: string;
    description: string | null;
    status: 'pending' | 'in_progress' | 'completed';
    priority: 'low' | 'medium' | 'high';
    due_date: string | null;
    created_at: string;
}

const props = defineProps<{
    task: Task;
}>();

function deleteTask() {
    if (!window.confirm('Are you sure you want to delete this task?')) {
        return;
    }

    router.delete(`/tasks/${props.task.id}`);
}

function formatDate(date: string): string {
    return new Intl.DateTimeFormat('en', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(new Date(date));
}
</script>

<template>
    <Head :title="task.title" />

    <AppLayout>
        <div class="mx-auto max-w-3xl space-y-6 p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1
                        class="text-2xl font-semibold text-gray-900 dark:text-white"
                    >
                        Task Details
                    </h1>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        View your task information.
                    </p>
                </div>

                <div class="flex gap-2">
                    <Link
                        :href="`/tasks/${task.id}/edit`"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Edit
                    </Link>

                    <button
                        type="button"
                        @click="deleteTask"
                        class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-900/20"
                    >
                        Delete
                    </button>
                </div>
            </div>

            <div
                class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Title
                    </p>

                    <h2
                        class="mt-1 text-xl font-semibold text-gray-900 dark:text-white"
                    >
                        {{ task.title }}
                    </h2>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Description
                    </p>

                    <p
                        class="mt-1 whitespace-pre-wrap text-gray-800 dark:text-gray-200"
                    >
                        {{ task.description || 'No description provided.' }}
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Status
                        </p>

                        <p
                            class="mt-1 font-medium text-gray-900 capitalize dark:text-white"
                        >
                            {{ task.status.replace('_', ' ') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Priority
                        </p>

                        <p
                            class="mt-1 font-medium text-gray-900 capitalize dark:text-white"
                        >
                            {{ task.priority }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Due Date
                        </p>

                        <p
                            class="mt-1 font-medium text-gray-900 dark:text-white"
                        >
                            {{ task.due_date ?? 'No due date' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Created At
                        </p>

                        <p
                            class="mt-1 font-medium text-gray-900 dark:text-white"
                        >
                            {{ formatDate(task.created_at) }}
                        </p>
                    </div>
                </div>
            </div>

            <Link
                href="/tasks"
                class="inline-block text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400"
            >
                ← Back to Tasks
            </Link>
        </div>
    </AppLayout>
</template>
