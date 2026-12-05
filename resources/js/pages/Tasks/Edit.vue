<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import TaskForm from '@/components/TaskForm.vue';

interface Task {
    id: number;
    title: string;
    description: string | null;
    status: 'pending' | 'in_progress' | 'completed';
    priority: 'low' | 'medium' | 'high';
    due_date: string | null;
}

defineProps<{
    task: Task;
}>();
</script>

<template>
    <Head title="Edit Task" />

    <AppLayout>
        <div class="mx-auto max-w-3xl space-y-6 p-4 sm:p-6">
            <div>
                <h1
                    class="text-2xl font-semibold text-gray-900 dark:text-white"
                >
                    Edit Task
                </h1>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Update the details of your task.
                </p>
            </div>

            <div
                class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <TaskForm :task="task" />
            </div>
        </div>
    </AppLayout>
</template>
