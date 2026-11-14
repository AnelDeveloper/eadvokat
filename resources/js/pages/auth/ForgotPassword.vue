<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '@/components/ui/Button.vue';
import TextField from '@/components/ui/TextField.vue';
import { bs } from '@/i18n/bs';

defineProps<{ status?: string }>();

const t = bs.forgot;
const form = useForm({ email: '' });
</script>

<template>
    <Head :title="t.title" />
    <div
        class="rounded-card border border-line bg-white px-4.5 py-5 shadow-card"
    >
        <h1 class="m-0 text-title font-semibold">{{ t.title }}</h1>
        <p class="mt-1.5 mb-0 text-[14px] text-muted">{{ t.text }}</p>

        <p
            v-if="status"
            class="mt-3 mb-0 text-[14px] font-medium text-confirmed-text"
            role="status"
        >
            ✓ {{ status }}
        </p>

        <form
            class="mt-4 grid gap-3"
            @submit.prevent="form.post('/zaboravljena-lozinka')"
        >
            <TextField
                v-model="form.email"
                :label="bs.auth.email"
                type="email"
                name="email"
                autocomplete="email"
                :error="form.errors.email"
            />
            <Button type="submit" block :disabled="form.processing">{{
                t.submit
            }}</Button>
        </form>
    </div>
    <p class="mt-3.5 text-[14px] text-muted">
        <Link
            href="/login"
            class="inline-flex min-h-11 items-center font-semibold text-ink underline"
            >{{ t.back }}</Link
        >
    </p>
</template>
