<script setup lang="ts">
import { Form, Link, useForm } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Tag } from "@/types";
import { reactive, ref } from "vue";

const props = defineProps<{
    user: any;
    errors: any;
}>();
const valid = ref<boolean>(false);
const formRef = ref();

const formData = useForm({
    name: '',
    email: '',
    password: ''
})

const passwordConfirm = ref<string>('');

const rules = {
    name: [
        (value: string) => {
            if (value) return true;
            return 'Имя обязательно к заполнению';
        },
        (value: string) => {
            if (value?.length <= 100) return true;
            return 'Имя должно быть до 100 символов';
        },
    ],
    email: [
        (value: string) => {
            if (value) return true;
            return 'E-mail обязателен к заполнению';
        },
        (value: string) => {
            if (/.+@.+\..+/.test(value)) return true
            return 'E-mail введён не корректно';
        },
    ],
    password: [
        (value: string) => {
            if (value.length != 0) return true;
            return 'Пароль обязателен к заполнению';
        },
        (value: string) => {
            if (value.length >= 16) return true;
            return 'Длина пароля должна быть не менее 16 символов';
        },
    ],
    passwordConfirm: [
        (value: string) => {
            if (value == formData.password) return true;
            return 'Пароль не совпадает';
        },
    ]
}

const submit = async () => {
    const validate = await formRef.value.validate();

    if (!validate.valid) return;

    formData.post(`/admin/user/`);
}

</script>

<template>
    <AdminLayout>
        <div class="wrapper">
            <div class="flex justify-between">
                <h1 class="text-3xl font-semibold text-gray-800 mb-4">
                    Редактирование пользователя
                </h1>
            </div>
            <div class="w-full">
                <v-form ref="formRef" v-model="valid">
                    <v-row>
                        <v-col cols="12">
                            <v-text-field v-model="formData.name" :rules="rules.name" :counter="100"
                                label="Имя пользователя" required />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field v-model="formData.email" :rules="rules.name" label="Email" required />
                        </v-col>
                    </v-row>
                    <v-row>
                        <p>Пароль</p>
                        <v-col cols="12">
                            <v-text-field v-model="formData.password" :rules="rules.password" label="Пароль" required />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field v-model="passwordConfirm" :rules="rules.passwordConfirm"
                                label="Подтверждение пароля" required />
                        </v-col>
                    </v-row>
                </v-form>
                <v-btn text="Сохранить" class="cursor-pointer" @click="submit"></v-btn>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped></style>
