<script setup lang="ts">
import { useForm, Form } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Tag } from "@/types";
import { ref } from "vue";

defineProps<{ tag: Tag }>();


</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between">
                <h1 class="text-3xl font-semibold text-gray-800 mb-4">Редактирования тега</h1>
            </div>
            <div class="w-full">
                <Form class="bg-white p-6 rounded shadow-md w-full" method="post" #default="{ errors }" :action="'/admin/tag/' + tag.id">
                    <input type="hidden" name="_method" value="PATCH">
                    <div class="grid lg:grid-cols-2">
                        <div class="w-full max-w-lg">
                            <p class=" text-2xl font-bold">Основная информация</p>
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 font-semibold mb-2">Название тега</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                                    placeholder="Введите название товара"
                                    :value="tag.name"
                                />
                                <p v-if="errors" class="text-red-600">{{ errors.name }}</p>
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
