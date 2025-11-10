<script setup lang="ts">
import { getRangeForDiapason } from '@/src/services';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';

const url = URL.parse(window.location.href);

interface PaginationProps {
    lastPage: number,
    currentPage: number,
    diapason?: number,
    class?: string
}

const props = withDefaults(defineProps<PaginationProps>(), {
    diapason: 5,
    class: ''
});


url?.searchParams.set('page', '1');
const firstPage = reactive({
    href: url?.href ?? '#',
    active: props.currentPage != 1
});

url?.searchParams.set('page', (props.currentPage == 1 ? 1 : props.currentPage - 1).toString());
const prevPage = reactive({
    href: url?.href ?? '#',
    active: props.currentPage != 1
});

url?.searchParams.set('page', (props.currentPage == props.lastPage ? props.lastPage : props.currentPage + 1)?.toString());
const nextPage = reactive({
    href: url?.href ?? '#',
    active: props.currentPage != props.lastPage
});

url?.searchParams.set('page', props.lastPage.toString());
const lastPage = reactive({
    href: url?.href ?? '#',
    active: props.currentPage != props.lastPage
});

const numberPages = reactive<{
    text: number,
    href: string,
    isCurrent: boolean
}[]>([]);

[...getRangeForDiapason(props.diapason, props.currentPage, 1, props.lastPage)].forEach((page: number) => {
    url?.searchParams.set('page', page.toString());

    numberPages.push({
        text: page,
        href: url?.href ?? '#',
        isCurrent: page == props.currentPage
    });
})


</script>

<template>
    <div v-if="props.lastPage != 1" :class="`flex items-center justify-center space-x-2 ${props.class}`">
        <Link v-show="firstPage.active" :href="firstPage.href"
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
        <i class="pi pi-angle-double-left"></i>
        </Link>
        <Link v-show="prevPage.active" :href="prevPage.href"
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
        <i class="pi pi-angle-left"></i>
        </Link>
        <template v-for="link in numberPages">
            <a :class="`px-3 py-2 text-sm font-medium bg-white border rounded-md ${link.isCurrent ? 'border-gray-100 text-gray-300' : 'text-gray-500 border-gray-300 hover:bg-gray-50 hover:text-gray-700'}`"
                :href="link.href">
                <span>{{ link.text }}</span>
            </a>
        </template>
        <Link v-show="nextPage.active" :href="nextPage.href"
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
        <i class="pi pi-angle-right"></i>
        </Link>
        <Link v-show="lastPage.active" :href="lastPage.href"
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700">
        <i class="pi pi-angle-double-right"></i>
        </Link>
    </div>
</template>