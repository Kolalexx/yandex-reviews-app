<template>
    <Layout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-semibold text-gray-900">Отзывы из Яндекс Карт</h1>

                <!-- Рейтинг и статистика -->
                <div v-if="rating" class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <div class="bg-gray-50 overflow-hidden shadow rounded-lg">
                                <div class="px-4 py-5 sm:p-6">
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Общий рейтинг
                                    </dt>
                                    <dd class="mt-1 text-3xl font-semibold text-gray-900">
                                        {{ rating.average || '0.0' }}
                                    </dd>
                                </div>
                            </div>

                            <div class="bg-gray-50 overflow-hidden shadow rounded-lg">
                                <div class="px-4 py-5 sm:p-6">
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Всего отзывов
                                    </dt>
                                    <dd class="mt-1 text-3xl font-semibold text-gray-900">
                                        {{ rating.total || '0' }}
                                    </dd>
                                </div>
                            </div>

                            <div class="bg-gray-50 overflow-hidden shadow rounded-lg">
                                <div class="px-4 py-5 sm:p-6">
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Последний отзыв
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ lastReviewDate || 'Нет отзывов' }}
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Фильтры -->
                <div class="mt-6 bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex flex-wrap gap-4">
                            <div>
                                <label for="rating-filter" class="block text-sm font-medium text-gray-700">Рейтинг</label>
                                <select
                                    id="rating-filter"
                                    v-model="filters.rating"
                                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-yandex focus:border-yandex sm:text-sm rounded-md"
                                >
                                    <option value="all">Все</option>
                                    <option value="5">5 звезд</option>
                                    <option value="4">4 звезды</option>
                                    <option value="3">3 звезды</option>
                                    <option value="2">2 звезды</option>
                                    <option value="1">1 звезда</option>
                                </select>
                            </div>

                            <div>
                                <label for="sort-by" class="block text-sm font-medium text-gray-700">Сортировка</label>
                                <select
                                    id="sort-by"
                                    v-model="filters.sortBy"
                                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-yandex focus:border-yandex sm:text-sm rounded-md"
                                >
                                    <option value="newest">Сначала новые</option>
                                    <option value="oldest">Сначала старые</option>
                                    <option value="highest">Высокий рейтинг</option>
                                    <option value="lowest">Низкий рейтинг</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Список отзывов -->
                <div class="mt-6 space-y-4">
                    <div v-if="loading" class="text-center py-12">
                        <svg class="animate-spin h-8 w-8 text-yandex mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="mt-2 text-gray-500">Загрузка отзывов...</p>
                    </div>

                    <div v-else-if="reviews.length === 0" class="bg-white shadow sm:rounded-lg">
                        <div class="px-4 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Нет отзывов</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ noReviewsMessage }}
                            </p>
                        </div>
                    </div>

                    <div v-else v-for="review in filteredReviews" :key="review.id" class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-500 font-medium">
                                                {{ review.author?.charAt(0) || '?' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">
                                            {{ review.author || 'Аноним' }}
                                        </h3>
                                        <div class="flex items-center mt-1">
                                            <div class="flex items-center">
                                                <span v-for="star in 5" :key="star" class="text-sm">
                                                    <svg class="h-5 w-5" :class="star <= review.rating ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                </span>
                                            </div>
                                            <span class="ml-2 text-sm text-gray-600">
                                                {{ review.date }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="text-gray-700">{{ review.text }}</p>
                            </div>

                            <div v-if="review.reply" class="mt-4 ml-6 pl-4 border-l-4 border-gray-200">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Ответ компании:</span> {{ review.reply }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Пагинация -->
                <div v-if="pagination.total > pagination.perPage" class="mt-6 bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <button
                            @click="changePage(pagination.currentPage - 1)"
                            :disabled="pagination.currentPage === 1"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
                        >
                            Назад
                        </button>
                        <button
                            @click="changePage(pagination.currentPage + 1)"
                            :disabled="pagination.currentPage === pagination.lastPage"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
                        >
                            Вперед
                        </button>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Показаны <span class="font-medium">{{ pagination.from }}</span> - <span class="font-medium">{{ pagination.to }}</span> из <span class="font-medium">{{ pagination.total }}</span> отзывов
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <button
                                    v-for="page in pagination.lastPage"
                                    :key="page"
                                    @click="changePage(page)"
                                    class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                                    :class="[
                                        page === pagination.currentPage
                                            ? 'z-10 bg-yandex border-yandex text-white'
                                            : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                                    ]"
                                >
                                    {{ page }}
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue';
import Layout from '../layouts/Main.vue';
import axios from 'axios';

const loading = ref(true);
const reviews = ref([]);
const rating = ref(null);
const noReviewsMessage = ref('Нет отзывов для отображения');

const filters = reactive({
    rating: 'all',
    sortBy: 'newest'
});

const pagination = reactive({
    currentPage: 1,
    perPage: 10,
    total: 0,
    lastPage: 1,
    from: 0,
    to: 0
});

const lastReviewDate = computed(() => {
    if (reviews.value.length === 0) return null;
    return reviews.value[0].date;
});

const filteredReviews = computed(() => {
    let filtered = [...reviews.value];

    if (filters.rating !== 'all') {
        filtered = filtered.filter(r => r.rating === parseInt(filters.rating));
    }

    switch (filters.sortBy) {
        case 'newest':
            filtered.sort((a, b) => new Date(b.date) - new Date(a.date));
            break;
        case 'oldest':
            filtered.sort((a, b) => new Date(a.date) - new Date(b.date));
            break;
        case 'highest':
            filtered.sort((a, b) => b.rating - a.rating);
            break;
        case 'lowest':
            filtered.sort((a, b) => a.rating - b.rating);
            break;
    }

    return filtered;
});

const loadReviews = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get('/reviews', {
            params: {
                page,
                per_page: pagination.perPage,
                rating: filters.rating !== 'all' ? filters.rating : undefined,
                sort: filters.sortBy
            }
        });

        reviews.value = response.data.data;
        pagination.currentPage = response.data.current_page;
        pagination.total = response.data.total;
        pagination.lastPage = response.data.last_page;
        pagination.from = response.data.from;
        pagination.to = response.data.to;

        // Загружаем рейтинг
        const ratingResponse = await axios.get('/rating');
        rating.value = ratingResponse.data;
    } catch (err) {
        console.error('Error loading reviews:', err);
        noReviewsMessage.value = 'Ошибка загрузки отзывов. Проверьте настройки интеграции.';
    } finally {
        loading.value = false;
    }
};

const changePage = (page) => {
    if (page >= 1 && page <= pagination.lastPage) {
        loadReviews(page);
    }
};

watch([() => filters.rating, () => filters.sortBy], () => {
    loadReviews(1);
});

onMounted(() => {
    loadReviews();
});
</script>
