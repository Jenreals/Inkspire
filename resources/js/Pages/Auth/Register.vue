<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow p-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                Create an account
            </h1>

            <p class="text-gray-500 dark:text-gray-400 mb-6">
                Join us today
            </p>

            <!-- Google Register -->
            <a
                href="/auth/google"
                class="flex items-center justify-center gap-3 w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2.5 mb-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition text-gray-700 dark:text-gray-200 font-medium"
            >
                <img
                    src="https://www.svgrepo.com/show/475656/google-color.svg"
                    class="w-5 h-5"
                />

                Continue with Google
            </a>

            <div class="flex items-center gap-3 mb-6">
                <hr class="flex-1 border-gray-200 dark:border-gray-700" />

                <span class="text-gray-400 text-sm">or</span>

                <hr class="flex-1 border-gray-200 dark:border-gray-700" />
            </div>

            <!-- Register Form -->
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Name
                    </label>

                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="John Doe"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />

                    <p
                        v-if="errors.name"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ errors.name }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="you@example.com"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />

                    <p
                        v-if="errors.email"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ errors.email }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Password
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="••••••••"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />

                    <p
                        v-if="errors.password"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ errors.password }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Confirm Password
                    </label>

                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        placeholder="••••••••"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg py-2.5 transition"
                >
                    Create account
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
                Already have an account?

                <Link
                    href="/login"
                    class="text-blue-600 hover:underline font-medium"
                >
                    Sign in
                </Link>
            </p>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm, usePage } from "@inertiajs/vue3";

const { errors } = usePage().props;

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post("/register");
};
</script>