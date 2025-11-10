<script setup lang="ts">
import { Form, Link } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";

defineProps({ categories: Object, tags: Object });
</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between">
                <h1 class="text-3xl font-semibold text-gray-800 mb-4">
                    Редактирование товара
                </h1>
            </div>
            <div class="w-full">
                <Form class="bg-white p-6 rounded shadow-md w-full" method="post" #default="{ errors }"
                    :action="`/admin/product`">
                    <input type="hidden" name="_method" value="POST" />
                    <div class="grid lg:grid-cols-2">
                        <div class="w-full max-w-lg">
                            <p class="text-2xl font-bold">
                                Основная информация
                            </p>
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 font-semibold mb-2">Название товара</label>
                                <input type="text" id="name" name="name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите название товара" />
                                <p class="text-red-600" v-if="errors.name">
                                    {{ errors.name }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="block text-gray-700 font-semibold mb-2">Описание</label>
                                <textarea id="description" name="description" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите описание товара"></textarea>
                                <p class="text-red-600" v-if="errors.description">
                                    {{ errors.description }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <label for="price" class="block text-gray-700 font-semibold mb-2">Цена (₽)</label>
                                <input type="number" id="price" name="price" min="0" step="0.01"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите цену" />
                                <p class="text-red-600" v-if="errors.price">
                                    {{ errors.price }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <label for="image" class="block text-gray-700 font-semibold mb-2">Изображение
                                    товара</label>
                                <input type="file" id="image" name="image" accept="image/*"
                                    class="w-full text-gray-700 border border-gray-300 rounded" />
                                <p class="text-red-600" v-if="errors.image">
                                    {{ errors.image }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <label for="quantity" class="block text-gray-700 font-semibold mb-2">Количество</label>
                                <input type="number" id="quantity" name="quantity" min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите количество" />
                                <p class="text-red-600" v-if="errors.quantity">
                                    {{ errors.quantity }}
                                </p>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Статус публикации</label>
                                <select id="status" name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    <template v-for="status in [
                                        { code: 1, name: 'Включен' },
                                        { code: 0, name: 'Выключен' },
                                    ]">
                                        <option :value="status.code">
                                            {{ status.name }}
                                        </option>
                                    </template>
                                </select>
                                <p class="text-red-600" v-if="errors.status">
                                    {{ errors.status }}
                                </p>
                            </div>
                        </div>
                        <div class="w-full max-w-lg">
                            <p class="text-2xl font-bold">Связи</p>
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Категория</label>
                                <select id="category" name="category_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    <option value="null">
                                        -- Без категории
                                    </option>
                                    <template v-for="category in categories" :key="category.id">
                                        <option :value="category.id">
                                            {{ category.name }}
                                        </option>
                                    </template>
                                </select>
                                <p class="text-red-600" v-if="errors.category_id">
                                    {{ errors.category_id }}
                                </p>
                            </div>
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Теги</label>
                                <select id="tags" name="tags[]"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    multiple>
                                    <template v-for="tag in tags" :key="tag.id">
                                        <option :value="tag.id">
                                            {{ tag.name }}
                                        </option>
                                    </template>
                                </select>
                                <p class="text-red-600" v-if="errors.tags">
                                    {{ errors.tags }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 transition cursor-pointer">
                        Сохранить
                    </button>
                </Form>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped></style>
