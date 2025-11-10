<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const isActiveCatalog = ref(false);
const isActiveUsers = ref(false);


</script>

<template>
    <aside class="w-64 bg-gray-800 text-white flex flex-col">
        <div class="p-6 text-2xl font-semibold border-b border-gray-700">Админка</div>
        <nav class="flex-1 overflow-y-auto">
            <ul class="sticky top-0">
                <li class="hover:bg-gray-700 cursor-pointer">
                    <Link href="/admin" class="block px-6 py-3 w-full">Панель управления</Link>
                </li>
                <li class="hover:bg-gray-700 cursor-pointer" @click="isActiveCatalog = !isActiveCatalog">
                    <span class="block px-6 py-3 w-full">Каталог</span>
                </li>
                <ul v-if="isActiveCatalog" class=" flex flex-col">
                    <li class="hover:bg-gray-600 cursor-pointer">
                        <Link href="/admin/product/list" class="block px-12 py-2 w-full">Товары</Link>
                    </li>
                    <li class="hover:bg-gray-600 cursor-pointer">
                        <Link href="/admin/category/list" class="block px-12 py-2 w-full">Категории</Link>
                    </li>
                    <li class="hover:bg-gray-600 cursor-pointer">
                        <Link href="/admin/tag/list" class="block px-12 py-2 w-full">Теги товаров</Link>
                    </li>
                </ul>
                <li class="px-6 py-3 hover:bg-gray-700 cursor-pointer" @click="isActiveUsers = !isActiveUsers">
                    Пользователи</li>
                <ul v-if="isActiveUsers" class=" flex flex-col">
                    <Link href="/admin/user/list" class="block px-12 py-2 w-full">Пользователи</Link>
                    <!-- <Link href="/admin/users/groups" class="block px-12 py-2 w-full">Группы пользователей</Link> -->
                    <Link href="/admin/role/list" class="block px-12 py-2 w-full">Роли и права</Link>
                </ul>
                <!--<li class="px-6 py-3 hover:bg-gray-700 cursor-pointer" onclick="toggleMenu('settings')">Настройки</li>-->
                <!--<ul id="submenu-settings" class="bg-gray-700 hidden flex flex-col">-->
                <!--    <li class="px-12 py-2 hover:bg-gray-600 cursor-pointer">Общие</li>-->
                <!--    <li class="px-12 py-2 hover:bg-gray-600 cursor-pointer">Безопасность</li>-->
                <!--    <li class="px-12 py-2 hover:bg-gray-600 cursor-pointer">Уведомления</li>-->
                <!--</ul>&#45;&#45;}}-->
                <!--<li class="px-6 py-3 hover:bg-gray-700 cursor-pointer">Отчёты</li>-->
                <li class="px-6 py-3 hover:bg-gray-700 cursor-pointer">Выход</li>
            </ul>
        </nav>
    </aside>
</template>

<style scoped></style>
