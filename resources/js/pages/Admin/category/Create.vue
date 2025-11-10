<script setup lang="ts">
import { Form } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Category } from "@/types";

defineProps<{ category: Category, categories: Category[] }>();


</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between">
                <h1 class="text-3xl font-semibold text-gray-800 mb-4">Редактирования товара</h1>
            </div>
            <div class="w-full">
                <Form class="bg-white p-6 rounded shadow-md w-full" method="POST" #default="{ errors }" action="/admin/category">
                    <input type="hidden" name="_method" value="POST">
                    <div class="grid lg:grid-cols-2">
                        <div class="w-full max-w-lg">
                            <p class=" text-2xl font-bold">Основная информация</p>
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 font-semibold mb-2">Название товара</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите название товара"
                                />
                                <p v-if="errors.name" class="text-red-600">{{ errors.name }}</p>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="block text-gray-700 font-semibold mb-2">Описание</label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите описание товара"
                                ></textarea>
                                <p v-if="errors.description" class="text-red-600">{{ errors.description }}</p>
                            </div>

                            <div class="mb-4">
                                <label for="image" class="block text-gray-700 font-semibold mb-2">Изображение категории</label>
                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept="image/*"
                                    class="w-full text-gray-700 border border-gray-300 rounded"
                                />
                                <p v-if="errors.image" class="text-red-600">{{ errors.image }}</p>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Статус публикации</label>
                                <select
                                    id="status"
                                    name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >
                                    <template v-for="status in [{code: 1, name: 'Включен'},{code: 0, name: 'Выключен'}]">
                                        <option :value="status.code">{{ status.name }}</option>
                                    </template>
                                </select>
                                <p v-if="errors.image" class="text-red-600">{{ errors.image }}</p>
                            </div>
                        </div>

                        <!-- Cвязи -->
                        <div class="w-full max-w-lg" >
                            <p class=" text-2xl font-bold">Связи</p>
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-2">Родительская категория</label>
                                <select
                                    id="parent"
                                    name="parent_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >
                                    <option value="">---</option>
                                    <option v-for="cat in categories" :value="cat.id" :key="cat.id">{{ cat.name }}</option>
                                </select>
                                <p v-if="errors.image" class="text-red-600">{{ errors.image }}</p>
                            </div>
                        </div>
                    </div>


                    <button
                        type="submit"
                        class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 transition cursor-pointer"
                    >
                        Сохранить
                    </button>
                </Form>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>

</style>
