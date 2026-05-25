<template>
    <Layout>
        <main class="flex-1 min-w-0">
            <!-- Featured Post -->
            <div
                v-if="featured"
                class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6"
            >
                <img
                    v-if="featured.thumbnail"
                    :src="featured.thumbnail"
                    :alt="featured.title"
                    class="w-full h-56 object-cover"
                />
                <div
                    v-else
                    class="w-full h-56 bg-gray-100 dark:bg-gray-700 flex items-center justify-center"
                >
                    <span class="text-gray-400 dark:text-gray-500 text-sm"
                        >No thumbnail</span
                    >
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span
                            class="bg-indigo-600 text-white text-xs font-medium px-3 py-1 rounded-full"
                            >Latest</span
                        >
                        <span
                            class="bg-indigo-50 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-medium px-3 py-1 rounded-full border border-indigo-100 dark:border-indigo-800"
                            >{{ featured.category }}</span
                        >
                    </div>
                    <h2
                        class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
                    >
                        {{ featured.title }}
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">
                        {{ featured.excerpt }}
                    </p>
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-sm"
                        >
                            {{ featured.author.name.charAt(0) }}
                        </div>
                        <div>
                            <p
                                class="text-sm font-medium text-gray-700 dark:text-gray-300"
                            >
                                {{ featured.author.name }}
                            </p>
                            <p class="text-xs text-gray-400 dark:text-gray-500">
                                {{
                                    new Date(featured.created_at).toDateString()
                                }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3 Cards Grid -->
            <TransitionGroup
                name="cards"
                tag="div"
                class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6"
            >
                <PostCard v-for="post in posts" :key="post.id" :post="post" />
            </TransitionGroup>

            <!-- Load More -->
            <div class="text-center mb-6">
                <button
                    class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-700"
                >
                    Load more posts
                </button>
            </div>
        </main>
    </Layout>
</template>

<script setup>
import Layout from "@/Components/Layout.vue";
import PostCard from "@/Components/PostCard.vue";

defineProps({
    featured: Object,
    posts: Array,
});
</script>
