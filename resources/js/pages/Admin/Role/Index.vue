<script setup lang="ts">
import { Form, Link, usePage } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { ref } from "vue";
import Pagination from "@/components/Pagination.vue";

const props = defineProps({ roles: Object });

const page = usePage();

</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between mb-3">
                <h1 class="text-3xl font-semibold text-gray-800">
                    Список товаров
                </h1>
                <nav class="flex gap-0.5">
                    <Link href="/admin/role/create"
                        class="block bg-emerald-500 w-[30px] content-center aspect-square cursor-pointer hover:bg-emerald-600 rounded">
                    <div class="m-auto w-fit h-fit">+</div>
                    </Link>
                </nav>
            </div>
            <div class="flex flex-col">
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    ID
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">
                                    Наименование роли
                                </th>
                                <th class="border border-gray-300 px-4 py-2 text-center text-gray-600">
                                    Действия
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="roles?.data" v-for="role in roles.data" class="hover:bg-gray-50" :key="role.id">
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ role.id }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ role.name }}
                                </td>

                                <td class="border border-gray-300 px-4 py-2 text-center space-x-2">
                                    <Link class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm"
                                        :href="`/admin/role/${role.id}/edit`">Редактировать</Link>
                                    <Form class="inline-block" method="post" :action="`/admin/role/${role.id}`">
                                        <input type="hidden" name="_method" value="DELETE" />
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm cursor-pointer">
                                            Удалить
                                        </button>
                                    </Form>
                                </td>
                            </tr>
                            <p v-else class="text-center">
                                Пу-пу-пуууу
                            </p>
                        </tbody>
                    </table>

                    <Pagination :lastPage="roles?.last_page" :current-page="roles?.current_page" class="my-4" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped></style>
