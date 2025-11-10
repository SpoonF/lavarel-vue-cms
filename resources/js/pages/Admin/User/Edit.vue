<script setup lang="ts">
import { Form, Link, useForm } from "@inertiajs/vue3";
import AdminLayout from "@/layouts/AdminLayout.vue";
import { Tag } from "@/types";
import { reactive, ref } from "vue";

const props = defineProps<{
    user: any;
    roles: any;
    errors: any;
}>();
const valid = ref<boolean>(false);
const formRef = ref();

const formData = useForm({
    name: props.user.name,
    email: props.user.email,
    role_id: props.user.role_id,
    password: ''
});

console.log(props.roles);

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
    role_id: [
        (value: string) => {
            if (value) return true;
            return 'E-mail обязателен к заполнению';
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

    formData.patch(`/admin/user/${props.user.id}`);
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
                        <v-col cols="12">
                            <v-select v-model="formData.role_id" :rules="rules.role_id" label="Выберете роль" :items="roles.map((role: any) => ({
                                value: role.id,
                                title: role.name,
                            }))"></v-select>
                        </v-col>
                    </v-row>
                    <v-row>
                        <p>Пароль</p>
                        <v-col cols="12">
                            <v-text-field v-model="formData.password" label="Пароль" required />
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
