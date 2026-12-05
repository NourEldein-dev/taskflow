<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';

interface Task {
    id: number;
    title: string;
    description: string | null;
    status: 'pending' | 'in_progress' | 'completed';
    priority: 'low' | 'medium' | 'high';
    due_date: string | null;
}

const props = defineProps<{
    task?: Task;
}>();

const form = useForm({
    title: props.task?.title ?? '',
    description: props.task?.description ?? '',
    status: props.task?.status ?? 'pending',
    priority: props.task?.priority ?? 'medium',
    due_date: props.task?.due_date ?? '',
});

function submit() {
    if (props.task) {
        form.put(`/tasks/${props.task.id}`);
        return;
    }

    form.post('/tasks');
}
</script>

<template>
    <form @submit.prevent="submit" class="space-y-6">
        <div>
            <label
                for="title"
                class="block text-sm font-medium text-gray-700 dark:text-gray-300"
            >
                Title
            </label>

            <input
                id="title"
                v-model="form.title"
                type="text"
                maxlength="255"
                required
                class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
            />

            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                {{ form.errors.title }}
            </p>
        </div>

        <div>
            <label
                for="description"
                class="block text-sm font-medium text-gray-700 dark:text-gray-300"
            >
                Description
            </label>

            <textarea
                id="description"
                v-model="form.description"
                rows="4"
                class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
            />

            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                {{ form.errors.description }}
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label
                    for="status"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    Status
                </label>

                <select
                    id="status"
                    v-model="form.status"
                    class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
                >
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>

                <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">
                    {{ form.errors.status }}
                </p>
            </div>

            <div>
                <label
                    for="priority"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    Priority
                </label>

                <select
                    id="priority"
                    v-model="form.priority"
                    class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
                >
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>

                <p
                    v-if="form.errors.priority"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.priority }}
                </p>
            </div>
        </div>

        <div>
            <label
                for="due_date"
                class="block text-sm font-medium text-gray-700 dark:text-gray-300"
            >
                Due Date
            </label>

            <input
                id="due_date"
                v-model="form.due_date"
                type="date"
                class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
            />

            <p v-if="form.errors.due_date" class="mt-1 text-sm text-red-600">
                {{ form.errors.due_date }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
            >
                {{
                    form.processing
                        ? 'Saving...'
                        : props.task
                          ? 'Update Task'
                          : 'Create Task'
                }}
            </button>

            <Link
                href="/tasks"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
            >
                Cancel
            </Link>
        </div>
    </form>
</template>
