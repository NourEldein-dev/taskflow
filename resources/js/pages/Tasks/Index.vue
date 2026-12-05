<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

type Status = 'pending' | 'in_progress' | 'completed';
type Priority = 'low' | 'medium' | 'high';

interface Task {
    id: number;
    title: string;
    description: string | null;
    status: Status;
    priority: Priority;
    due_date: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedTasks {
    data: Task[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

defineProps<{
    tasks: PaginatedTasks;
}>();

const statusLabels: Record<Status, string> = {
    pending: 'Pending',
    in_progress: 'In Progress',
    completed: 'Completed',
};

const statusClasses: Record<Status, string> = {
    pending:
        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
    in_progress:
        'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
    completed:
        'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
};

const priorityClasses: Record<Priority, string> = {
    low: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
    medium: 'bg-orange-100 text-orange-800 dark:bg-orange-900/40 dark:text-orange-300',
    high: 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
};

function deleteTask(id: number) {
    if (!window.confirm('Are you sure you want to delete this task?')) {
        return;
    }

    router.delete(`/tasks/${id}`, {
        preserveScroll: true,
    });
}

function paginationLabel(label: string): string {
    return label.replace('&laquo;', '«').replace('&raquo;', '»');
}
</script>

<template>
    <Head title="Tasks" />

    <AppLayout>
        <div class="space-y-6 p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1
                        class="text-2xl font-semibold text-gray-900 dark:text-white"
                    >
                        Tasks
                    </h1>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Manage your tasks and track your progress.
                    </p>
                </div>

                <Link
                    href="/tasks/create"
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Create Task
                </Link>
            </div>

            <div
                class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900"
            >
                <div v-if="tasks.data.length === 0" class="p-10 text-center">
                    <h2
                        class="text-lg font-medium text-gray-900 dark:text-white"
                    >
                        No tasks yet
                    </h2>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Create your first task to get started.
                    </p>

                    <Link
                        href="/tasks/create"
                        class="mt-4 inline-block text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                    >
                        Create your first task
                    </Link>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-gray-50 text-xs text-gray-500 uppercase dark:bg-gray-800 dark:text-gray-400"
                        >
                            <tr>
                                <th class="px-5 py-4">Title</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Priority</th>
                                <th class="px-5 py-4">Due Date</th>
                                <th class="px-5 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-200 dark:divide-gray-800"
                        >
                            <tr
                                v-for="task in tasks.data"
                                :key="task.id"
                                class="hover:bg-gray-50 dark:hover:bg-gray-800/50"
                            >
                                <td class="px-5 py-4">
                                    <p
                                        class="font-medium text-gray-900 dark:text-white"
                                    >
                                        {{ task.title }}
                                    </p>

                                    <p
                                        v-if="task.description"
                                        class="mt-1 max-w-xs truncate text-gray-500 dark:text-gray-400"
                                    >
                                        {{ task.description }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="statusClasses[task.status]"
                                    >
                                        {{ statusLabels[task.status] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-medium capitalize"
                                        :class="priorityClasses[task.priority]"
                                    >
                                        {{ task.priority }}
                                    </span>
                                </td>

                                <td
                                    class="px-5 py-4 text-gray-600 dark:text-gray-300"
                                >
                                    {{ task.due_date ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-3">
                                        <Link
                                            :href="`/tasks/${task.id}`"
                                            class="text-indigo-600 hover:underline dark:text-indigo-400"
                                        >
                                            View
                                        </Link>

                                        <Link
                                            :href="`/tasks/${task.id}/edit`"
                                            class="text-blue-600 hover:underline dark:text-blue-400"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            type="button"
                                            @click="deleteTask(task.id)"
                                            class="text-red-600 hover:underline dark:text-red-400"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    v-if="tasks.last_page > 1"
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-5 py-4 dark:border-gray-800"
                >
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Page {{ tasks.current_page }} of {{ tasks.last_page }}
                    </p>

                    <div class="flex flex-wrap gap-1">
                        <template
                            v-for="(link, index) in tasks.links"
                            :key="index"
                        >
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                class="rounded-md border px-3 py-1.5 text-sm"
                                :class="
                                    link.active
                                        ? 'border-indigo-600 bg-indigo-600 text-white'
                                        : 'border-gray-200 text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800'
                                "
                            >
                                {{ paginationLabel(link.label) }}
                            </Link>

                            <span
                                v-else
                                class="rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-400 dark:border-gray-700"
                            >
                                {{ paginationLabel(link.label) }}
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
