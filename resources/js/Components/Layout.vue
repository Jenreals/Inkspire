<template>
    <div class="min-h-screen flex flex-col bg-gray-100 dark:bg-gray-900">
        <Navbar @toggle-sidebar="toggleSidebar" />

        <!-- Mobile Overlay -->
        <Transition name="fade">
            <div
                v-show="sidebarOpen"
                class="fixed inset-0 bg-black/40 z-20 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Mobile Sidebar -->
        <div
            class="fixed top-0 left-0 h-full z-30 p-4 overflow-y-auto lg:hidden bg-gray-100 dark:bg-gray-900 transition-transform duration-300 ease-in-out"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <Sidebar @close="sidebarOpen = false" />
        </div>

        <!-- Page Body -->
        <div class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">
            <div class="flex gap-8 items-start">
                <!-- Desktop Sidebar -->
                <div class="hidden lg:block w-72 shrink-0">
                    <Sidebar />
                </div>

                <!-- Main content -->
                <main class="flex-1 min-w-0">
                    <slot />
                </main>
            </div>
        </div>

        <Footer />
    </div>
</template>

<script setup>
import { ref } from "vue";
import Navbar from "@/Components/Navbar.vue";
import Footer from "@/Components/Footer.vue";
import Sidebar from "@/Components/Sidebar.vue";

const sidebarOpen = ref(false);
const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
