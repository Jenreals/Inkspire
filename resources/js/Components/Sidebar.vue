<template>
    <aside class="w-72 shrink-0 sticky top-8">

        <!-- Close button (mobile only) -->
        <div class="flex justify-end mb-2 lg:hidden">
            <button @click="$emit('close')" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-sm">
                ✕ Close
            </button>
        </div>

        <!-- Welcome Box -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Welcome to Inkspire</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                A place where stories come to life. Read, write, and connect with writers around the world.
            </p>
            <a href="/register" class="block w-full text-center bg-indigo-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-indigo-700 mb-2">
                Create account
            </a>
            <a href="/login" class="block w-full text-center border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                Log in
            </a>
        </div>

        <!-- Categories -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-3">Categories</h3>
            <ul class="space-y-2">
                <li v-for="category in categories" :key="category.name">
                    <a href="#" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 py-1">
                        <span>{{ category.icon }}</span>
                        <span>{{ category.name }}</span>
                    </a>
                </li>
            </ul>
        </div>

    </aside>
</template>

<script setup>
defineEmits(['close'])

const categories = [
    { icon: '🌍', name: 'Technology' },
    { icon: '💡', name: 'Lifestyle' },
    { icon: '🎨', name: 'Arts & Culture' },
    { icon: '📚', name: 'Education' },
    { icon: '🌱', name: 'Health & Wellness' },
    { icon: '💼', name: 'Business' },
    { icon: '✈️', name: 'Travel' },
    { icon: '🍕', name: 'Food' },
]
</script>