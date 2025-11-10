<script setup lang="ts">
import LeftMenu from "../components/LeftMenu.vue";

</script>

<template>
    <div class="flex min-h-screen h-full">
        <LeftMenu/>

        <!-- Основной контент -->
        <main class="flex-1 p-6">
            <slot/>
        </main>
    </div>
</template>

<style scoped>

</style>
