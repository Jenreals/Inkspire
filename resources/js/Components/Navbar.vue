<template>
    <nav
        class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700"
    >
        <div
            class="max-w-7xl mx-auto w-full px-4 py-3 flex items-center justify-between gap-4"
        >
            <div class="flex items-center gap-3">
                <!-- Burger icon (mobile only) -->
                <button
                    class="lg:hidden text-gray-600 dark:text-gray-300 hover:text-gray-900"
                    @click="$emit('toggle-sidebar')"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                </button>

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
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-xl">
                <input
                    type="text"
                    placeholder="Search posts..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                />
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3 shrink-0">
                <!-- Dark Mode Toggle -->
                <button
                    @click="toggle"
                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                    <svg
                        v-if="isDark"
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"
                        />
                    </svg>
                    <svg
                        v-else
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"
                        />
                    </svg>
                </button>

                <!-- Guest links -->
                <template v-if="!$page.props.auth.user">
                    <a
                        href="/login"
                        class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 font-medium hidden sm:block"
                    >
                        Log in
                    </a>
                    <a
                        href="/register"
                        class="text-sm bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 font-medium"
                    >
                        Create account
                    </a>
                </template>

                <!-- Logged in -->
                <template v-else>
                    <span
                        class="text-sm text-gray-700 dark:text-gray-300 hidden sm:block"
                    >
                        {{ $page.props.auth.user.name }}
                    </span>
                    <button
                        @click="logout"
                        class="text-sm text-red-500 font-medium hidden sm:block"
                    >
                        Logout
                    </button>
                </template>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { router, usePage } from "@inertiajs/vue3";
import { useDarkMode } from "@/Composables/useDarkMode";

defineEmits(["toggle-sidebar"]);

const { isDark, toggle } = useDarkMode();

const logout = () => {
    router.post("/logout");
};
</script>
