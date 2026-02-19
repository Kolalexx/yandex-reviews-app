<template>
    <Layout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-semibold text-gray-900">Дашборд</h1>

                <!-- Приветствие -->
                <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h2 class="text-lg leading-6 font-medium text-gray-900">
                            Добро пожаловать, {{ user?.name || 'Пользователь' }}!
                        </h2>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Управляйте отзывами из Яндекс Карт
                        </p>
                    </div>
                </div>

                <!-- Статистика -->
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Карточка с настройками -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            Настройки Яндекс
                                        </dt>
                                        <dd class="text-lg font-medium text-gray-900">
                                            <span :class="yandekLink ? 'text-green-600' : 'text-red-600'">
                                                {{ yandexLink ? 'Подключено' : 'Не подключено' }}
                                            </span>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-5 py-3">
                            <div class="text-sm">
                                <router-link to="/settings" class="font-medium text-yandex hover:text-opacity-80">
                                    {{ yandexLink ? 'Изменить настройки' : 'Настроить интеграцию' }}
                                </router-link>
                            </div>
                        </div>
                    </div>

                    <!-- Карточка с отзывами -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            Всего отзывов
                                        </dt>
                                        <dd class="text-lg font-medium text-gray-900">
                                            {{ loading ? '...' : (reviewsCount || 0) }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-5 py-3">
                            <div class="text-sm">
                                <router-link to="/reviews" class="font-medium text-yandex hover:text-opacity-80">
                                    Просмотреть все
                                </router-link>
                            </div>
                        </div>
                    </div>

                    <!-- Карточка с рейтингом -->
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            Рейтинг компании
                                        </dt>
                                        <dd class="text-lg font-medium text-gray-900">
                                            <div v-if="loading">...</div>
                                            <div v-else-if="rating" class="flex items-center">
                                                <span class="mr-2">{{ rating.average }}</span>
                                                <div class="flex items-center">
                                                    <span v-for="star in 5" :key="star" class="text-sm">
                                                        <svg class="h-4 w-4" :class="star <= Math.round(rating.average) ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                            <div v-else>Нет данных</div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-5 py-3">
                            <div class="text-sm">
                                <router-link to="/reviews" class="font-medium text-yandex hover:text-opacity-80">
                                    Детали
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Последние отзывы -->
                <div v-if="recentReviews.length > 0" class="mt-8">
                    <h2 class="text-lg font-medium text-gray-900">Последние отзывы</h2>
                    <div class="mt-4 bg-white shadow overflow-hidden sm:rounded-md">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="review in recentReviews" :key="review.id" class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-yandex truncate">
                                            {{ review.author }}
                                        </p>
                                        <div class="ml-2 flex items-center">
                                            <span v-for="star in 5" :key="star" class="text-xs">
                                                <svg class="h-4 w-4" :class="star <= review.rating ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-2 flex-shrink-0 flex">
                                        <p class="text-sm text-gray-500">{{ review.date }}</p>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ review.text }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import Layout from '../layouts/Main.vue';
import { useAuthStore } from '../stores/auth';
import axios from 'axios';

const authStore = useAuthStore();
const user = computed(() => authStore.user);

const yandexLink = ref(null);
const reviewsCount = ref(0);
const rating = ref(null);
const loading = ref(true);
const recentReviews = ref([]);

onMounted(async () => {
    try {
        const [settings, ratingData, reviewsData] = await Promise.all([
            axios.get('/settings/yandex-link').catch(() => ({data: {link: null}})),
            axios.get('/rating').catch(() => ({data: null})),
            axios.get('/reviews?per_page=5').catch(() => ({data: {data: []}}))
        ]);

        yandexLink.value = settings.data.link;
        rating.value = ratingData.data;
        reviewsCount.value = ratingData.data?.total || 0;
        recentReviews.value = reviewsData.data?.data || [];
    } catch (error) {
        console.error('Error loading dashboard data:', error);
    } finally {
        loading.value = false;
    }
});
</script>
