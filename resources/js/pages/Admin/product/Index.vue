<script setup lang="ts">
import { Form, Link, usePage } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { ref } from "vue";
import Pagination from "@/components/Pagination.vue";

const props = defineProps({ products: Object, filters: Object });
const RUB = ref(new Intl.NumberFormat("ru-RU", { style: "currency", currency: "RUB" }));

const page = usePage();

console.log(props.products);
</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between mb-3">
                <h1 class="text-3xl font-semibold text-gray-800">
                    Список товаров
                </h1>
                <nav class="flex gap-0.5">
                    <Link href="/admin/product/create"
                        class="block bg-emerald-500 w-[30px] content-center aspect-square cursor-pointer hover:bg-emerald-600 rounded">
                    <div class="m-auto w-fit h-fit">+</div>
                    </Link>
                </nav>
            </div>
            <Form :action="page.url" method="GET" class="flex justify-center my-6">
                <input type="text" placeholder="Поиск..." name="search" :value="filters?.search"
                    class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button
                    class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    type="submit">
                    Поиск
                </button>
            </Form>
            <div class="flex flex-col">
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    ID
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Название
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Изображение
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Цена (₽)
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Количество
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Статус
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-center text-gray-600">
                                    Действия
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="products?.data" v-for="product in products.data" class="hover:bg-gray-50"
                                :key="product.id">
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ product.id }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ product.name }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <img :src="product.image" :alt="product.name" class="w-16 h-auto rounded"
                                        lodaing="lazy" />
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ RUB.format(product.price) }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ product.quantity }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <span v-if="product.status"
                                        class="px-2 py-1 rounded text-white bg-green-600 text-sm font-medium">Включен</span>
                                    <span v-else
                                        class="px-2 py-1 rounded text-white bg-red-600 text-sm font-medium">Выключен</span>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-center space-x-2">
                                    <Link class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm"
                                        :href="`/admin/product/${product.id}/edit`">Редактировать</Link>
                                    <Form class="inline-block" method="post" :action="`/admin/product/${product.id}`">
                                        <input type="hidden" name="_method" value="DELETE" />
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm cursor-pointer">
                                            Удалить
                                        </button>
                                    </Form>
                                </td>
                            </tr>
                            <p v-else class="text-center">
                                Видимо на вашем складе пустовато :(
                            </p>
                        </tbody>
                    </table>

                    <Pagination :lastPage="products?.last_page" :current-page="products?.current_page" class="my-4" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped></style>
