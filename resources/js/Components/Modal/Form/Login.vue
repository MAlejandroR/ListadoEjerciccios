<script setup>
import Checkbox from '@/Components/Utilities/Checkbox.vue';
import InputError from '@/Components/Utilities/InputError.vue';
import InputLabel from '@/Components/Utilities/InputLabel.vue';
import PrimaryButton from '@/Components/Utilities/PrimaryButton.vue';
import TextInput from '@/Components/Utilities/TextInput.vue';
import {Head, Link, useForm} from '@inertiajs/vue3';
import {onMounted, ref, defineExpose} from "vue";
import {loginButtonRef, loginEmailRef, loginPasswordRef} from "@/Composable/UseModal.js";




const emailInput = ref(null);
const passwordInput = ref(null);
const loginButton = ref(null);

onMounted(() => {
    if (emailInput.value?.$el) {
        loginEmailRef.value = emailInput.value.$el;
    }
    if (passwordInput.value?.$el) {
        loginPasswordRef.value = passwordInput.value.$el;
    }
    if (loginButton.value?.$el) {
        loginButtonRef.value = loginButton.value.$el;
    }
});

const clearForm = ()=>{
    form.email="";
    form.password="";
    form.remember=false;
}

defineExpose({
    clearForm,
});


defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
const emit = defineEmits(['login-success']);


const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        preserveScroll: true,
        onSuccess: () => {
            emit('login-success')
            form.reset('password')
        },
        onError: () => {
            sessionStorage.removeItem("pendingStudentTour");
        }

    });
};
</script>

<template>
    <Head title="Log in"/>

    <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
        {{ status }}
    </div>

    <form @submit.prevent="submit">
        <div>
            <InputLabel for="login-email" value="Email"/>

            <TextInput
                id="login-email"
                ref="emailInput"
                type="email"
                class="mt-1 block w-full"
                v-model="form.email"
                required
                autofocus
                autocomplete="username"
            />

            <InputError class="mt-2" :message="form.errors.email"/>
        </div>

        <div class="mt-4">
            <InputLabel for="login-password" value="Password"/>

            <TextInput
                id="login-password"
                ref="passwordInput"
                type="password"
                class="mt-1 block w-full"
                v-model="form.password"
                required
                autocomplete="current-password"
            />

            <InputError class="mt-2" :message="form.errors.password"/>
        </div>

        <div class="mt-4 block">
            <label class="flex items-center">
                <Checkbox name="remember" v-model:checked="form.remember"/>
                <span class="ms-2 text-sm text-gray-600"
                >Remember me</span
                >
            </label>
        </div>

        <div class="mt-4 flex items-center justify-end">
            <Link
                v-if="canResetPassword"
                :href="route('password.request')"
                class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                Forgot your password?
            </Link>

            <PrimaryButton
                ref="loginButton"
                class="ms-4"
                :class="{ 'opacity-25': form.processing }"
                :disabled="form.processing"
            >
                Log in
            </PrimaryButton>
        </div>
    </form>
</template>
