<script setup lang="ts">
import { Link, Form } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Tag } from "@/types";

defineProps<{ tags: Tag[] }>()
</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between mb-3">
                <h1 class="text-3xl font-semibold text-gray-800">Список тегов</h1>
                <nav class="flex gap-0.5">
                    <Link href="/admin/tag/create"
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
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">ID</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-gray-600">Название</th>
                                <th class="border border-gray-300 px-4 py-2 text-center text-gray-600">Действия</th>
                            </tr>
                        </thead>
                        <tbody v-for="tag in tags" v-if="tags.length">
                            <tr class="hover:bg-gray-50" :key="tag.id">
                                <td class="border border-gray-300 px-4 py-2">{{ tag.id }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ tag.name }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-center space-x-2">
                                    <Link class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm"
                                       :href="`/admin/tag/${ tag.id }/edit`">Редактировать</Link>
                                    <Form class="inline-block" method="post" :action="`/admin/tag/${ tag.id }`" >
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm cursor-pointer">Удалить</button>
                                    </Form>
                                </td>
                            </tr>
                        </tbody>
                        <p v-else class="text-center">Видимо на вашем складе пустовато :(</p>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>

</style>
