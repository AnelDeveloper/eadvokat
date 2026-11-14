<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from '@/components/ui/Button.vue';
import TextField from '@/components/ui/TextField.vue';
import { bs } from '@/i18n/bs';

const props = defineProps<{ token: string; email: string }>();

const t = bs.reset;
const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit(): void {
    form.post('/nova-lozinka', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head :title="t.title" />
    <div
        class="rounded-card border border-line bg-white px-4.5 py-5 shadow-card"
    >
        <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
        <p class="mt-1.5 mb-0 text-[14px] text-muted">{{ t.text }}</p>

        <form class="mt-4 grid gap-3" @submit.prevent="submit">
            <TextField
                v-model="form.email"
                :label="bs.auth.email"
                type="email"
                name="email"
                autocomplete="username"
                :error="form.errors.email"
            />
            <TextField
                v-model="form.password"
                :label="t.password"
                type="password"
                name="password"
                autocomplete="new-password"
                :error="form.errors.password"
            />
            <TextField
                v-model="form.password_confirmation"
                :label="t.confirm"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
            />
            <Button type="submit" block :disabled="form.processing">{{
                t.submit
            }}</Button>
        </form>
    </div>
</template>
