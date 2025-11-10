<script setup lang="ts">
import { Form, Link, useForm } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Tag } from "@/types";
import { reactive, ref } from "vue";

const props = defineProps<{
    policies: any;
    errors: any;
}>();

const valid = ref<boolean>(false);
const formRef = ref();

const data: any = {
    name: '',
    rules: {}
};
props.policies.forEach((policy: any) => {
    data.rules[policy.model] = [];
});

const formData = useForm(data);

const rules = {
    name: [
        (value: string) => {
            if (value) return true;
            return 'Имя обязательно к заполнению';
        }
    ]
}

const submit = async () => {
    const validate = await formRef.value.validate();

    console.log(formData);
    if (!validate.valid) return;

    formData.post(`/admin/role/`);
}

</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between">
                <h1 class="text-3xl font-semibold text-gray-800 mb-4">
                    Добавить роль
                </h1>
            </div>
            <div class="w-full">
                <v-form ref="formRef" v-model="valid">
                    <v-row>
                        <v-col cols="12">
                            <v-text-field v-model="formData.name" :rules="rules.name" :counter="100"
                                label="Наименование роли" required />
                        </v-col>
                    </v-row>
                    <v-row>
                        <v-col>Модель</v-col>
                        <v-col>Просмотр всего</v-col>
                        <v-col>Просмотр</v-col>
                        <v-col>Создать</v-col>
                        <v-col>Изменить</v-col>
                        <v-col>Удалить</v-col>
                        <v-col>Восстановить</v-col>
                        <v-col>Удалить навсегда</v-col>
                    </v-row>
                    <v-row v-for="policy in policies">
                        <v-col>
                            {{ policy.model }}
                        </v-col>
                        <v-col v-for="method in policy.methods">
                            <v-checkbox v-model="formData.rules[policy.model]" :value="method">
                            </v-checkbox>
                        </v-col>
                    </v-row>
                </v-form>
                <v-btn text="Сохранить" class="cursor-pointer" @click="submit"></v-btn>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped></style>
