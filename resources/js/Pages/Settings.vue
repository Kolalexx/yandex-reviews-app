<template>
    <Layout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-semibold text-gray-900">Настройки интеграции с Яндекс Картами</h1>

                <div class="mt-8">
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Подключение Яндекс Карт
                            </h3>

                            <div class="mt-2 max-w-xl text-sm text-gray-500">
                                <p>Вставьте ссылку на вашу организацию в Яндекс Картах</p>
                            </div>

                            <form class="mt-5 sm:flex sm:items-center" @submit.prevent="saveSettings">
                                <div class="w-full sm:max-w-xs">
                                    <label for="yandex-link" class="sr-only">Ссылка на Яндекс Карты</label>
                                    <input
                                        id="yandex-link"
                                        v-model="yandexLink"
                                        type="url"
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-yandex focus:border-yandex sm:text-sm"
                                        placeholder="https://yandex.ru/maps/org/..."
                                        required
                                    />
                                </div>
                                <button
                                    type="submit"
                                    class="mt-3 w-full inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm font-medium rounded-md text-white bg-yandex hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yandex sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                                    :disabled="loading"
                                >
                                    {{ loading ? 'Сохранение...' : 'Сохранить' }}
                                </button>
                            </form>

                            <div v-if="success" class="mt-3 text-sm text-green-600">
                                {{ success }}
                            </div>

                            <div v-if="error" class="mt-3 text-sm text-red-600">
                                {{ error }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Информация о формате ссылки -->
                <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Формат ссылки:</strong> https://yandex.ru/maps/org/название/1234567890 или https://yandex.ru/maps/213/organization/1234567890
                            </p>
                            <p class="text-sm text-blue-700 mt-1">
                                ID организации будет автоматически извлечен из ссылки
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Текущие настройки -->
                <div v-if="currentLink" class="mt-6 bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Текущая ссылка
                        </h3>
                        <div class="mt-2 max-w-xl text-sm text-gray-500">
                            <p class="truncate">{{ currentLink }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Layout from '../layouts/Main.vue';
import axios from 'axios';

const yandexLink = ref('');
const currentLink = ref('');
const loading = ref(false);
const success = ref('');
const error = ref('');

onMounted(async () => {
    try {
        const response = await axios.get('/settings/yandex-link');
        if (response.data.link) {
            currentLink.value = response.data.link;
            yandexLink.value = response.data.link;
        }
    } catch (err) {
        console.error('Error loading settings:', err);
    }
});

const saveSettings = async () => {
    loading.value = true;
    success.value = '';
    error.value = '';

    try {
        const response = await axios.post('/settings/yandex-link', {
            link: yandexLink.value
        });

        currentLink.value = yandexLink.value;
        success.value = 'Настройки успешно сохранены!';

        setTimeout(() => {
            success.value = '';
        }, 3000);
    } catch (err) {
        error.value = err.response?.data?.message || 'Ошибка при сохранении';
    } finally {
        loading.value = false;
    }
};
</script>
