<template>
    <footer
        class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700"
    >
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div
                class="flex flex-col md:flex-row md:items-start md:justify-between gap-8"
            >
                <!-- Brand -->
                <div class="max-w-xs">
                    <!-- Logo -->
                    <a href="/" class="flex items-center gap-2 shrink-0">
                        <div
                            class="w-10 h-10 rounded-xl overflow-hidden bg-indigo-50 dark:bg-gray-700 border border-indigo-100 dark:border-gray-600 shadow-md flex items-center justify-center"
                        >
                            <img
                                :src="
                                    isDark
                                        ? '/images/inkspire-logo-dark.png'
                                        : '/images/inkspire-logo-light.png'
                                "
                                alt="Inkspire Logo"
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <span
                            class="text-xl font-bold text-gray-900 dark:text-white"
                            >Inkspire</span
                        >
                    </a>
                    <p
                        class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"
                    >
                        A place where stories come to life. Read, write, and
                        connect with writers around the world.
                    </p>
                </div>

                <!-- Links -->
                <div class="flex gap-16">
                    <div>
                        <h4
                            class="text-sm font-semibold text-gray-900 dark:text-white mb-3"
                        >
                            Explore
                        </h4>
                        <ul class="space-y-2">
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >Home</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >Latest Posts</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >Categories</a
                                >
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h4
                            class="text-sm font-semibold text-gray-900 dark:text-white mb-3"
                        >
                            Company
                        </h4>
                        <ul class="space-y-2">
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >About</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >Privacy Policy</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400"
                                    >Contact</a
                                >
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div
                class="border-t border-gray-100 dark:border-gray-700 mt-8 pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2"
            >
                <span class="text-sm text-gray-400 dark:text-gray-500"
                    >© 2026 Inkspire. All Rights Reserved.</span
                >
                <span class="text-sm text-gray-400 dark:text-gray-500"
                    >Made with ❤️ for writers everywhere</span
                >
            </div>
        </div>
    </footer>
</template>

<script setup>
import { useDarkMode } from "@/Composables/useDarkMode";
const { isDark, toggle } = useDarkMode();
</script>
