<template>
    <div
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:shadow-lg cursor-pointer"
    >
        <div v-if="post.thumbnail">
            <img
                :src="post.thumbnail"
                :alt="post.title"
                class="w-full h-36 object-cover"
            />
        </div>
        <div
            v-else
            class="w-full h-36 bg-gray-100 dark:bg-gray-700 flex items-center justify-center"
        >
            <span class="text-gray-400 dark:text-gray-500 text-xs"
                >No thumbnail</span
            >
        </div>

        <div class="p-4 flex flex-col flex-1">
            <span
                class="bg-indigo-50 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-medium px-2 py-1 rounded-full border border-indigo-100 dark:border-indigo-800 w-fit"
            >
                {{ post.category }}
            </span>
            <h3
                class="text-sm font-bold text-gray-900 dark:text-white mt-2 mb-1"
            >
                {{ post.title }}
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                {{ post.excerpt }}
            </p>

            <div class="flex items-center gap-2 mt-auto">
                <div
                    class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-xs"
                >
                    {{ post.author.name.charAt(0) }}
                </div>
                <div>
                    <p
                        class="text-xs font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ post.author.name }}
                    </p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">
                        {{ new Date(post.created_at).toDateString() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    post: Object,
});
</script>
