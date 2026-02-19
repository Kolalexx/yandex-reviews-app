<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Навигация -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Логотип -->
                        <div class="flex-shrink-0 flex items-center">
                            <h1 class="text-xl font-bold text-yandex">Яндекс Отзывы</h1>
                        </div>

                        <!-- Навигационные ссылки -->
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <router-link
                                to="/"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900"
                                :class="{ 'border-b-2 border-yandex': $route.path === '/' }"
                            >
                                Дашборд
                            </router-link>
                            <router-link
                                to="/settings"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900"
                                :class="{ 'border-b-2 border-yandex': $route.path === '/settings' }"
                            >
                                Настройки
                            </router-link>
                            <router-link
                                to="/reviews"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900"
                                :class="{ 'border-b-2 border-yandex': $route.path === '/reviews' }"
                            >
                                Отзывы
                            </router-link>
                        </div>
                    </div>

                    <!-- Профиль пользователя -->
                    <div class="flex items-center">
                        <span class="text-sm text-gray-700 mr-4">{{ user?.email }}</span>
                        <button
                            @click="logout"
                            class="text-sm text-gray-500 hover:text-gray-700"
                        >
                            Выйти
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Основной контент -->
        <main>
            <slot></slot>
        </main>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const user = computed(() => authStore.user);

const logout = async () => {
    await authStore.logout();
    router.push('/login');
};
</script>
